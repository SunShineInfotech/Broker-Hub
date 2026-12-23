<?php
// v1_api/organization.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('organization', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('organization', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;

if ($company_id <= 0)  { sendResponse('organization', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('organization', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
    sendResponse('organization', ['status' => 'error', 'message' => 'Employee or company is inactive'], 401);
}

$result = dbQ($sql, "SELECT e.id, e.full_name, e.designation, e.reporting_to, e.mobile, e.photo, r.name AS role_name
                     FROM tbl_employee e
                     LEFT JOIN tbl_role r ON r.id = e.role_id
                     WHERE e.company_id = $company_id AND e.status = 1 AND e.is_deleted = 1
                     ORDER BY e.full_name");
if (!$result) {
    sendResponse('organization', ['status' => 'error', 'message' => 'Unable to load reporting tree'], 500);
}

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

sendResponse('organization', ['status' => 'success', 'data' => $rows, 'total' => count($rows)]);
?>
