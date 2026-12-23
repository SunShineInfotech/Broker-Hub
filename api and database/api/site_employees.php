<?php
// v1_api/site_employees.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('site_employees', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('site_employees', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id = isset($postData['company_id']) ? intval($postData['company_id']) : 0;

if ($company_id <= 0) {
    sendResponse('site_employees', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
    sendResponse('site_employees', ['status' => 'error', 'message' => 'Active company not found'], 403);
}

$result = dbQ($sql, "SELECT id, full_name, designation
                     FROM tbl_employee
                     WHERE company_id = $company_id AND status = 1 AND is_deleted = 1
                     ORDER BY full_name");
if (!$result) {
    sendResponse('site_employees', ['status' => 'error', 'message' => 'Unable to fetch company employees'], 500);
}

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

sendResponse('site_employees', ['status' => 'success', 'data' => $rows, 'total' => count($rows)]);
?>
