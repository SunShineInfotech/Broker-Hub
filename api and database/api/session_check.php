<?php
// v1_api/session_check.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('session_check', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('session_check', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;

if ($company_id <= 0)  { sendResponse('session_check', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('session_check', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$result = dbQ($sql, "SELECT e.id, e.company_id, e.full_name, e.mobile, e.email, e.designation, e.photo,
                            e.status AS employee_status, e.is_deleted AS employee_is_deleted,
                            c.status AS company_status, c.is_deleted AS company_is_deleted
                     FROM tbl_employee e
                     JOIN tbl_company c ON c.id = e.company_id
                     WHERE e.id = $employee_id
                       AND e.company_id = $company_id
                       AND e.status = 1
                       AND e.is_deleted = 1
                       AND c.status = 1
                       AND c.is_deleted = 1
                     LIMIT 1");
$row = $result ? mysqli_fetch_assoc($result) : null;

if (!$row) {
    sendResponse('session_check', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

// Pages which are allowed for employee and company both
$row['page_permissions'] = [];
$result = dbQ($sql, "SELECT ep.module
                     FROM tbl_employee_permission ep
                     JOIN tbl_company_page_permission cp ON cp.company_id = $company_id AND cp.page_key = ep.module AND cp.is_deleted = 1
                     WHERE ep.employee_id = $employee_id AND ep.can_view = 1
                     ORDER BY ep.module");
if ($result) {
    while ($page = mysqli_fetch_assoc($result)) {
        $row['page_permissions'][] = $page['module'];
    }
}

sendResponse('session_check', ['status' => 'success', 'data' => $row]);
?>
