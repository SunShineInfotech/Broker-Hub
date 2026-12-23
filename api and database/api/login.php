<?php
// v1_api/login.php
require_once 'dbconnection.php';

// Find employee with company details by mobile number
function loginFindEmployee($sql, $mobile) {
    $result = dbQ($sql, "SELECT e.*,
                                c.id AS linked_company_id, c.type AS company_type, c.firm_name,
                                c.number_1 AS company_number_1, c.number_2 AS company_number_2, c.whatsapp_number AS company_whatsapp_number,
                                c.email AS company_email, c.address AS company_address, c.state_id AS company_state_id,
                                c.city_id AS company_city_id, c.area_id AS company_area_id, c.pincode AS company_pincode, c.logo AS company_logo,
                                c.office_lat, c.office_lng, c.full_day_hours, c.half_day_hours, c.shift_start_time, c.late_grace_minutes,
                                c.attendance_radius_m, c.gst_no, c.pan_no AS company_pan_no, c.rera_no, c.established_year,
                                c.verification_status, c.verified_by, c.verified_at, c.reject_reason, c.plan_name, c.plan_expires_on,
                                c.status AS company_status, c.created_at AS company_created_at, c.updated_at AS company_updated_at,
                                c.is_deleted AS company_is_deleted
                         FROM tbl_employee e
                         JOIN tbl_company c ON c.id = e.company_id
                         WHERE e.mobile = '$mobile' AND e.is_deleted = 1 AND c.is_deleted = 1
                         LIMIT 1");
    return $result ? mysqli_fetch_assoc($result) : null;
}

// Update last login and prepare employee + company data
function loginComplete($sql, $row) {
    $employee_id = (int)$row['id'];
    $company_id  = (int)$row['company_id'];
    $ip          = mysqli_real_escape_string($sql, $_SERVER['REMOTE_ADDR'] ?? '');

    dbQ($sql, "UPDATE tbl_employee SET last_login_at = NOW(), last_login_ip = '$ip' WHERE id = $employee_id");

    // These fields are of company, other fields are of employee
    $company_fields = [
        'linked_company_id', 'firm_name', 'office_lat', 'office_lng', 'full_day_hours', 'half_day_hours', 'shift_start_time',
        'late_grace_minutes', 'attendance_radius_m', 'gst_no', 'rera_no', 'established_year', 'verification_status',
        'verified_by', 'verified_at', 'reject_reason', 'plan_name', 'plan_expires_on',
    ];

    $employee = [];
    $company  = [];
    foreach ($row as $key => $value) {
        if (in_array($key, $company_fields) || strpos($key, 'company_') === 0) {
            $company[$key] = $value;
        } elseif ($key !== 'password_hash') {
            $employee[$key] = $value;
        }
    }

    $employee['company_id']       = $company_id;
    $employee['last_login_at']    = date('Y-m-d H:i:s');
    $employee['page_permissions'] = [];
    $company['id']                = (int)$row['linked_company_id'];

    // Pages which are allowed for employee and company both
    $result = dbQ($sql, "SELECT ep.module
                         FROM tbl_employee_permission ep
                         JOIN tbl_company_page_permission cp ON cp.company_id = $company_id AND cp.page_key = ep.module AND cp.is_deleted = 1
                         WHERE ep.employee_id = $employee_id AND ep.can_view = 1
                         ORDER BY ep.module");
    if ($result) {
        while ($page = mysqli_fetch_assoc($result)) {
            $employee['page_permissions'][] = $page['module'];
        }
    }

    return ['employee' => $employee, 'company' => $company];
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('login', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('login', ['status' => 'error', 'message' => 'No data received'], 400);
}

$action   = isset($postData['action'])   ? trim($postData['action'])      : 'password';
$mobile   = isset($postData['mobile'])   ? trim($postData['mobile'])      : '';
$password = isset($postData['password']) ? (string)$postData['password']  : '';
$otp      = isset($postData['otp'])      ? trim($postData['otp'])         : '';

if ($mobile === '') {
    sendResponse('login', ['status' => 'error', 'message' => 'Mobile number is required'], 400);
}
if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    sendResponse('login', ['status' => 'error', 'message' => 'Mobile number must be 10 digits'], 400);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($action) {
    // ── SEND OTP ──────────────────────────────────────────────────────────────
    case 'send_otp':
        $row = loginFindEmployee($sql, $mobile);
        if (!$row || $row['status'] != 1 || $row['company_status'] != 1) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'No active employee account is registered with this mobile number'];
            break;
        }

        // Only 1 OTP in 1 minute
        $recentResult = dbQ($sql, "SELECT id FROM tbl_otp WHERE mobile = '$mobile' AND purpose = 1 AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND) ORDER BY id DESC LIMIT 1");
        if ($recentResult && mysqli_num_rows($recentResult) > 0) {
            $code     = 429;
            $response = ['status' => 'error', 'message' => 'Please wait one minute before requesting another OTP'];
            break;
        }

        $new_otp  = (string)random_int(100000, 999999);
        $otp_hash = mysqli_real_escape_string($sql, password_hash($new_otp, PASSWORD_DEFAULT));
        $ip       = mysqli_real_escape_string($sql, $_SERVER['REMOTE_ADDR'] ?? '');
        logHide($otp_hash);

        $query = "INSERT INTO tbl_otp
                    (mobile, purpose, otp_hash, attempts, is_used, expires_at, ip_address)
                  VALUES
                    ('$mobile', 1, '$otp_hash', 0, 0, DATE_ADD(NOW(), INTERVAL 5 MINUTE), '$ip')";

        if (!dbQ($sql, $query)) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to create the verification code'];
            break;
        }
        $otp_id = mysqli_insert_id($sql);

        $sms = sendsms($sql, $mobile, $new_otp, '', '', '', 1);
        if ($sms['success']) {
            $response = ['status' => 'success', 'message' => 'Verification code sent. It expires in 5 minutes.'];
        } else {
            dbQ($sql, "UPDATE tbl_otp SET is_used = 1 WHERE id = $otp_id");
            $code     = 502;
            $response = ['status' => 'error', 'message' => $sms['message']];
        }
        break;

    // ── VERIFY OTP ────────────────────────────────────────────────────────────
    case 'verify_otp':
        if ($otp === '')                       { $code = 400; $response = ['status' => 'error', 'message' => 'OTP is required'];                    break; }
        if (!preg_match('/^[0-9]{6}$/', $otp)) { $code = 400; $response = ['status' => 'error', 'message' => 'Enter the 6-digit verification code']; break; }

        $result = dbQ($sql, "SELECT id, otp_hash, attempts
                             FROM tbl_otp
                             WHERE mobile = '$mobile' AND purpose = 1 AND is_used = 0 AND expires_at > NOW() AND attempts < 5
                             ORDER BY id DESC
                             LIMIT 1");
        $otpData = $result ? mysqli_fetch_assoc($result) : null;
        if (!$otpData) {
            $code     = 401;
            $response = ['status' => 'error', 'message' => 'The verification code expired or was not found. Request a new code.'];
            break;
        }
        $otp_id = (int)$otpData['id'];

        if (!password_verify($otp, $otpData['otp_hash'])) {
            dbQ($sql, "UPDATE tbl_otp SET is_used = IF(attempts >= 4, 1, is_used), attempts = attempts + 1 WHERE id = $otp_id AND is_used = 0");
            $code     = 401;
            $response = ['status' => 'error', 'message' => 'Incorrect verification code'];
            break;
        }

        $result = dbQ($sql, "UPDATE tbl_otp SET is_used = 1 WHERE id = $otp_id AND is_used = 0");
        if (!$result || mysqli_affected_rows($sql) == 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'This verification code has already been used'];
            break;
        }

        $row = loginFindEmployee($sql, $mobile);
        if (!$row || $row['status'] != 1 || $row['company_status'] != 1) {
            $code     = 401;
            $response = ['status' => 'error', 'message' => 'Employee account is inactive'];
            break;
        }

        $response = ['status' => 'success', 'message' => 'Login successful', 'data' => loginComplete($sql, $row)];
        break;

    // ── LOGIN WITH PASSWORD ───────────────────────────────────────────────────
    case 'password':
        if ($password === '')      { $code = 400; $response = ['status' => 'error', 'message' => 'Password is required'];                   break; }
        if (strlen($password) < 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Password must be at least 4 characters']; break; }

        $row = loginFindEmployee($sql, $mobile);
        if (!$row || $row['status'] != 1 || $row['company_status'] != 1 || !hash_equals((string)$row['password_hash'], md5($password))) {
            $code     = 401;
            $response = ['status' => 'error', 'message' => 'Invalid mobile or password'];
            break;
        }

        $response = ['status' => 'success', 'message' => 'Login successful', 'data' => loginComplete($sql, $row)];
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Unsupported login action'];
        logError('login', 'Unsupported login action');
}

sendResponse('login', $response, $code);
?>
