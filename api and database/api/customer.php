<?php
// v1_api/customer.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('customer', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('customer', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('customer', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type        = isset($postData['type'])        ? intval($postData['type'])        : 0;
$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;
$mobile      = isset($postData['mobile'])      ? preg_replace('/\D/', '', $postData['mobile']) : '';

if ($company_id <= 0) {
    sendResponse('customer', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
    sendResponse('customer', ['status' => 'error', 'message' => 'Company not found or inactive'], 403);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        if ($employee_id <= 0) { $code = 401; $response = ['status' => 'error', 'message' => 'Please sign in again']; break; }

        $employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
        if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
            $code     = 401;
            $response = ['status' => 'error', 'message' => 'Your session has expired. Please sign in again'];
            break;
        }

        $result = dbQ($sql, "SELECT c.id, c.company_id, c.name, c.mobile, c.alt_mobile, c.email, c.customer_type,
                                    c.state_id, c.city_id, c.area_id, c.address, c.looking_for, c.budget_min, c.budget_max,
                                    c.preferred_location, c.aadhaar_no, c.pan_no, c.photo, c.source_id, c.assigned_to, c.notes,
                                    c.status, c.created_by, c.updated_by, c.created_at, c.updated_at, c.is_deleted,
                                    s.name AS state_name, ci.name AS city_name, a.name AS area_name,
                                    (SELECT GROUP_CONCAT(CONCAT(h.wing_name, '-', h.flat_no) ORDER BY h.site_id, h.wing_name, h.floor_no, h.flat_no SEPARATOR ', ')
                                       FROM tbl_house_detail h
                                      WHERE h.booked_by_customer_id = c.id AND h.company_id = c.company_id AND h.is_deleted = 1) AS booked_units
                             FROM tbl_customer c
                             LEFT JOIN tbl_state s ON s.id = c.state_id AND s.is_deleted IN (0, 1)
                             LEFT JOIN tbl_city ci ON ci.id = c.city_id AND ci.is_deleted IN (0, 1)
                             LEFT JOIN tbl_area a ON a.id = c.area_id AND a.is_deleted IN (0, 1)
                             WHERE c.company_id = $company_id AND c.status = 1 AND c.is_deleted = 1
                             ORDER BY c.name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }

            logMessage('customer', 'Fetched ' . count($rows) . ' customers', 'INFO');
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load customers. Please try again'];
        }
        break;

    // ── FIND BY MOBILE ────────────────────────────────────────────────────────
    case 5:
        if ($mobile === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number is required'];       break; }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number must be 10 digits']; break; }

        $result = dbQ($sql, "SELECT id, company_id, name, mobile, alt_mobile, email, customer_type, state_id, city_id, area_id, address,
                                    looking_for, budget_min, budget_max, preferred_location, aadhaar_no, pan_no, photo, source_id,
                                    assigned_to, notes, status, created_by, updated_by, created_at, updated_at, is_deleted
                             FROM tbl_customer
                             WHERE company_id = $company_id AND status = 1 AND is_deleted = 1
                               AND (mobile = '$mobile' OR alt_mobile = '$mobile')
                             ORDER BY (mobile = '$mobile') DESC, id DESC
                             LIMIT 1");

        if ($result) {
            $row      = mysqli_fetch_assoc($result);
            $response = [
                'status'  => 'success',
                'data'    => $row ? $row : null,
                'message' => $row ? 'Customer found' : 'No customer found',
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to look up customer. Please try again'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('customer', "Invalid request type: $type");
}

sendResponse('customer', $response, $code);
?>
