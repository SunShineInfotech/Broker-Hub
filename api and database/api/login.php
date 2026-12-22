<?php
require_once __DIR__ . '/dbconnection.php';
require_once __DIR__ . '/function.php';

function loginRespond($data, $code=200) {
    http_response_code($code);
    logResponse('login', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}

function loginFindEmployee(mysqli $db, string $mobile) {
    $m = mysqli_real_escape_string($db, $mobile);
    $query = mysqli_query($db, "SELECT e.*,c.id AS linked_company_id,c.type AS company_type,c.firm_name,c.number_1 AS company_number_1,c.number_2 AS company_number_2,c.whatsapp_number AS company_whatsapp_number,c.email AS company_email,c.address AS company_address,c.state_id AS company_state_id,c.city_id AS company_city_id,c.area_id AS company_area_id,c.pincode AS company_pincode,c.logo AS company_logo,c.office_lat,c.office_lng,c.full_day_hours,c.half_day_hours,c.shift_start_time,c.late_grace_minutes,c.attendance_radius_m,c.gst_no,c.pan_no AS company_pan_no,c.rera_no,c.established_year,c.verification_status,c.verified_by,c.verified_at,c.reject_reason,c.plan_name,c.plan_expires_on,c.status AS company_status,c.created_at AS company_created_at,c.updated_at AS company_updated_at,c.is_deleted AS company_is_deleted FROM tbl_employee e JOIN tbl_company c ON c.id=e.company_id WHERE e.mobile='$m' AND e.is_deleted=1 AND c.is_deleted=1 LIMIT 1");
    return $query ? mysqli_fetch_assoc($query) : null;
}

function loginComplete(mysqli $db, array $row) {
    $eid = (int)$row['id'];
    $ip = mysqli_real_escape_string($db, $_SERVER['REMOTE_ADDR'] ?? '');
    mysqli_query($db, "UPDATE tbl_employee SET last_login_at=NOW(),last_login_ip='$ip' WHERE id=$eid");
    $company = [];
    foreach ($row as $key => $value) if ($key === 'linked_company_id' || str_starts_with($key, 'company_') || in_array($key, ['firm_name','office_lat','office_lng','full_day_hours','half_day_hours','shift_start_time','late_grace_minutes','attendance_radius_m','gst_no','rera_no','established_year','verification_status','verified_by','verified_at','reject_reason','plan_name','plan_expires_on'], true)) $company[$key] = $value;
    $employee = [];
    foreach ($row as $key => $value) if ($key !== 'linked_company_id' && !str_starts_with($key, 'company_') && !in_array($key, ['firm_name','office_lat','office_lng','full_day_hours','half_day_hours','shift_start_time','late_grace_minutes','attendance_radius_m','gst_no','rera_no','established_year','verification_status','verified_by','verified_at','reject_reason','plan_name','plan_expires_on','password_hash'], true)) $employee[$key] = $value;
    $employee['company_id'] = (int)$row['company_id'];
    $employee['last_login_at'] = date('Y-m-d H:i:s');
    $company['id'] = (int)$row['linked_company_id'];
    $companyId = (int)$row['company_id'];
    $permissions = mysqli_query($db, "SELECT ep.module FROM tbl_employee_permission ep JOIN tbl_company_page_permission cp ON cp.company_id=$companyId AND cp.page_key=ep.module AND cp.is_deleted=1 WHERE ep.employee_id=$eid AND ep.can_view=1 ORDER BY ep.module");
    $employee['page_permissions'] = [];
    if ($permissions) while ($permission = mysqli_fetch_assoc($permissions)) $employee['page_permissions'][] = $permission['module'];
    return ['employee' => $employee, 'company' => $company];
}

$post = json_decode(file_get_contents('php://input'), true);
if (!is_array($post)) loginRespond(['status'=>'error','message'=>'JSON object required'], 400);
$action = (string)($post['action'] ?? 'password');
$mobile = trim((string)($post['mobile'] ?? ''));
logRequest('login', ['action'=>$action, 'mobile'=>$mobile, 'password'=>'[REDACTED]', 'otp'=>'[REDACTED]']);
if (!preg_match('/^[0-9]{10}$/', $mobile)) loginRespond(['status'=>'error','message'=>'Enter a valid 10-digit mobile number'], 400);

if ($action === 'send_otp') {
    $row = loginFindEmployee($sql, $mobile);
    if (!$row || (int)$row['status'] !== 1 || (int)$row['company_status'] !== 1) loginRespond(['status'=>'error','message'=>'No active employee account is registered with this mobile number'], 404);
    $escaped = mysqli_real_escape_string($sql, $mobile);
    $recent = mysqli_query($sql, "SELECT id FROM tbl_otp WHERE mobile='$escaped' AND purpose=1 AND created_at>DATE_SUB(NOW(),INTERVAL 60 SECOND) ORDER BY id DESC LIMIT 1");
    if ($recent && mysqli_num_rows($recent)) loginRespond(['status'=>'error','message'=>'Please wait one minute before requesting another OTP'], 429);
    $otp = (string)random_int(100000, 999999);
    $hash = mysqli_real_escape_string($sql, password_hash($otp, PASSWORD_DEFAULT));
    if (!mysqli_query($sql, "INSERT INTO tbl_otp(mobile,purpose,otp_hash,attempts,is_used,expires_at,ip_address) VALUES('$escaped',1,'$hash',0,0,DATE_ADD(NOW(),INTERVAL 5 MINUTE),'".mysqli_real_escape_string($sql, $_SERVER['REMOTE_ADDR'] ?? '')."')")) {
        logError('login', mysqli_error($sql));
        loginRespond(['status'=>'error','message'=>'Unable to create the verification code'], 500);
    }
    $otpId = (int)mysqli_insert_id($sql);

    // ---- Send OTP SMS via sendsms (type 1 = Brokerhub login) ----
    $sent = sendsms($sql, $mobile, $otp, '', '', '', 1);
    if (!$sent['success']) {
        mysqli_query($sql, "UPDATE tbl_otp SET is_used=1 WHERE id=$otpId");
        loginRespond(['status'=>'error','message'=>$sent['message']], 502);
    }

    loginRespond(['status'=>'success','message'=>'Verification code sent. It expires in 5 minutes.']);
}

if ($action === 'verify_otp') {
    $code = trim((string)($post['otp'] ?? ''));
    if (!preg_match('/^[0-9]{6}$/', $code)) loginRespond(['status'=>'error','message'=>'Enter the 6-digit verification code'], 400);
    $escaped = mysqli_real_escape_string($sql, $mobile);
    $query = mysqli_query($sql, "SELECT id,otp_hash,attempts FROM tbl_otp WHERE mobile='$escaped' AND purpose=1 AND is_used=0 AND expires_at>NOW() AND attempts<5 ORDER BY id DESC LIMIT 1");
    $otpRow = $query ? mysqli_fetch_assoc($query) : null;
    if (!$otpRow) loginRespond(['status'=>'error','message'=>'The verification code expired or was not found. Request a new code.'], 401);
    $otpId = (int)$otpRow['id'];
    if (!password_verify($code, (string)$otpRow['otp_hash'])) {
        mysqli_query($sql, "UPDATE tbl_otp SET is_used=IF(attempts>=4,1,is_used),attempts=attempts+1 WHERE id=$otpId AND is_used=0");
        loginRespond(['status'=>'error','message'=>'Incorrect verification code'], 401);
    }
    if (!mysqli_query($sql, "UPDATE tbl_otp SET is_used=1 WHERE id=$otpId AND is_used=0") || !mysqli_affected_rows($sql)) loginRespond(['status'=>'error','message'=>'This verification code has already been used'], 409);
    $row = loginFindEmployee($sql, $mobile);
    if (!$row || (int)$row['status'] !== 1 || (int)$row['company_status'] !== 1) loginRespond(['status'=>'error','message'=>'Employee account is inactive'], 401);
    loginRespond(['status'=>'success','message'=>'Login successful','data'=>loginComplete($sql, $row)]);
}

if ($action !== 'password') loginRespond(['status'=>'error','message'=>'Unsupported login action'], 400);
$password = (string)($post['password'] ?? '');
if (strlen($password) < 4) loginRespond(['status'=>'error','message'=>'Password is required'], 400);
$row = loginFindEmployee($sql, $mobile);
if (!$row || (int)$row['status'] !== 1 || (int)$row['company_status'] !== 1 || !hash_equals((string)$row['password_hash'], md5($password))) loginRespond(['status'=>'error','message'=>'Invalid mobile or password'], 401);
loginRespond(['status'=>'success','message'=>'Login successful','data'=>loginComplete($sql, $row)]);
?>