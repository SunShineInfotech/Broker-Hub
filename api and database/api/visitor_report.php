<?php
// v1_api/visitor_report.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('visitor_report', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('visitor_report', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id         = isset($postData['company_id'])         ? intval($postData['company_id'])         : 0;
$employee_id        = isset($postData['employee_id'])        ? intval($postData['employee_id'])        : 0;
$filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : 0;
$site_id            = isset($postData['site_id'])            ? intval($postData['site_id'])            : 0;
$start_date         = isset($postData['start_date'])         ? trim($postData['start_date'])           : '';
$end_date           = isset($postData['end_date'])           ? trim($postData['end_date'])             : '';

if ($company_id <= 0)          { sendResponse('visitor_report', ['status' => 'error', 'message' => 'Company ID is required'], 400); }
if ($employee_id <= 0)         { sendResponse('visitor_report', ['status' => 'error', 'message' => 'Employee ID is required'], 400); }
if ($start_date === '')        { sendResponse('visitor_report', ['status' => 'error', 'message' => 'Start date is required'], 400); }
if ($end_date === '')          { sendResponse('visitor_report', ['status' => 'error', 'message' => 'End date is required'], 400); }
if (!isValidDate($start_date)) { sendResponse('visitor_report', ['status' => 'error', 'message' => 'Start date is not valid'], 400); }
if (!isValidDate($end_date))   { sendResponse('visitor_report', ['status' => 'error', 'message' => 'End date is not valid'], 400); }
if ($start_date > $end_date)   { sendResponse('visitor_report', ['status' => 'error', 'message' => 'End date must be after start date'], 400); }

$employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
    sendResponse('visitor_report', ['status' => 'error', 'message' => 'Employee session is invalid'], 401);
}

if ($filter_employee_id > 0 && !in_array($filter_employee_id, employeeHierarchyIds($sql, $company_id, $employee_id))) {
    sendResponse('visitor_report', ['status' => 'error', 'message' => 'Employee is outside your reporting team'], 403);
}

$team_where = employeeHierarchySql($sql, $company_id, $employee_id, 'w.assigned_to', $filter_employee_id);

$where = "w.company_id = $company_id
          AND w.is_deleted = 1
          AND w.visit_at >= '$start_date 00:00:00'
          AND w.visit_at <= '$end_date 23:59:59'
          AND $team_where";
if ($site_id > 0) { $where .= " AND w.visited_site_id = $site_id"; }

$result = dbQ($sql, "SELECT w.id, w.token_number, w.token_date, w.name, w.mobile, w.whatsapp_number, w.email,
                            w.budget_min, w.budget_max, w.visit_at, w.guided_at, w.status,
                            s.name AS site_name, e.full_name AS employee_name
                     FROM tbl_walkin w
                     LEFT JOIN tbl_site s ON s.id = w.visited_site_id
                     LEFT JOIN tbl_employee e ON e.id = w.assigned_to
                     WHERE $where
                     ORDER BY w.visit_at DESC");
if (!$result) {
    sendResponse('visitor_report', ['status' => 'error', 'message' => 'Unable to fetch visitor report'], 500);
}

// status 2 = guided, other = waiting
$rows   = [];
$counts = ['total' => 0, 'guided' => 0, 'waiting' => 0];
while ($row = mysqli_fetch_assoc($result)) {
    $counts['total']++;
    if ($row['status'] == 2) {
        $counts['guided']++;
    } else {
        $counts['waiting']++;
    }
    $rows[] = $row;
}

sendResponse('visitor_report', ['status' => 'success', 'data' => $rows, 'counts' => $counts]);
?>
