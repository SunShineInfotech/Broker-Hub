<?php
// v1_api/profile.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('profile', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('profile', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;

if ($company_id <= 0)  { sendResponse('profile', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('profile', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$result = dbQ($sql, "SELECT e.id, e.company_id, e.full_name, e.mobile, e.email, e.photo, e.gender, e.dob, e.address,
                            e.designation, e.joining_date, e.leaving_date, e.last_login_at, e.status AS employee_status,
                            r.name AS role_name, m.full_name AS reporting_manager_name,
                            c.firm_name AS company_name, c.type AS company_type, c.number_1 AS company_mobile,
                            c.email AS company_email, c.address AS company_address,
                            st.name AS state_name, ci.name AS city_name, ar.name AS area_name
                     FROM tbl_employee e
                     JOIN tbl_company c ON c.id = e.company_id
                     LEFT JOIN tbl_role r ON r.id = e.role_id
                     LEFT JOIN tbl_employee m ON m.id = e.reporting_to AND m.company_id = e.company_id
                     LEFT JOIN tbl_state st ON st.id = c.state_id
                     LEFT JOIN tbl_city ci ON ci.id = c.city_id
                     LEFT JOIN tbl_area ar ON ar.id = c.area_id
                     WHERE e.id = $employee_id
                       AND e.company_id = $company_id
                       AND e.status = 1
                       AND e.is_deleted = 1
                       AND c.status = 1
                       AND c.is_deleted = 1
                     LIMIT 1");
if (!$result) {
    sendResponse('profile', ['status' => 'error', 'message' => 'Unable to load profile'], 500);
}

$row = mysqli_fetch_assoc($result);
if (!$row) {
    sendResponse('profile', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

sendResponse('profile', ['status' => 'success', 'data' => $row]);
?>
