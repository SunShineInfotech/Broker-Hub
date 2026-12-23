<?php
// v1_api/dashboard.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

// Run COUNT query. Return null when query has error
function dashboardCount($sql, $query) {
    $result = dbQ($sql, $query);
    if (!$result) {
        return null;
    }
    $row = mysqli_fetch_row($result);
    return (int)($row[0] ?? 0);
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('dashboard', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'No data received'], 400);
}

$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;

if ($company_id <= 0)  { sendResponse('dashboard', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('dashboard', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

// Own ID + team IDs
$team = implode(',', employeeHierarchyIds($sql, $company_id, $employee_id));

// ── SUMMARY ───────────────────────────────────────────────────────────────────
$lead_where = "company_id = $company_id AND assigned_to IN ($team) AND status = 1 AND is_deleted IN (0, 1)";

$summary = [
    'leads_total'         => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_lead WHERE $lead_where"),
    'leads_open'          => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_lead WHERE $lead_where AND stage NOT IN (5, 6)"),
    'leads_new_today'     => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_lead WHERE $lead_where AND DATE(created_at) = CURDATE()"),
    'leads_high_priority' => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_lead WHERE $lead_where AND priority = 3 AND stage NOT IN (5, 6)"),
    'followups_today'     => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_followup WHERE company_id = $company_id AND assigned_to IN ($team) AND status = 1 AND is_deleted IN (0, 1) AND followup_status = 1 AND DATE(scheduled_at) = CURDATE()"),
    'customers'           => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_customer WHERE company_id = $company_id AND assigned_to IN ($team) AND status = 1 AND is_deleted IN (0, 1)"),
    'properties'          => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_property WHERE company_id = $company_id AND status = 1 AND is_deleted IN (0, 1)"),
    'sites'               => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_site WHERE company_id = $company_id AND status = 1 AND is_deleted IN (0, 1)"),
    'units'               => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_house_detail WHERE company_id = $company_id AND is_deleted IN (0, 1)"),
    'checked_in'          => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_attendance WHERE company_id = $company_id AND employee_id IN ($team) AND work_date = CURDATE() AND check_in_at IS NOT NULL AND is_deleted IN (0, 1)"),
    'team_size'           => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_employee WHERE company_id = $company_id AND id IN ($team) AND status = 1 AND is_deleted = 1"),
    'tasks_today'         => dashboardCount($sql, "SELECT COUNT(*) FROM tbl_task WHERE company_id = $company_id AND assigned_to IN ($team) AND status = 1 AND is_deleted IN (0, 1) AND task_status IN (1, 2) AND DATE(due_at) = CURDATE()"),
];

if (in_array(null, $summary, true)) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load dashboard data'], 500);
}

// ── LEAD FUNNEL ───────────────────────────────────────────────────────────────
$stage_names = [1 => 'New', 2 => 'Contacted', 3 => 'Qualified', 4 => 'Site Visit', 5 => 'Converted', 6 => 'Lost'];

$result = dbQ($sql, "SELECT stage, COUNT(*) AS total FROM tbl_lead WHERE $lead_where GROUP BY stage");
if (!$result) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load lead summary'], 500);
}

$lead_funnel = [];
while ($row = mysqli_fetch_assoc($result)) {
    $lead_funnel[] = [
        'stage' => $stage_names[(int)$row['stage']] ?? 'Other',
        'count' => (int)$row['total'],
    ];
}

// ── TODAY FOLLOW-UPS ──────────────────────────────────────────────────────────
$result = dbQ($sql, "SELECT f.id, f.scheduled_at, f.followup_type, l.name AS customer_name, l.mobile, e.full_name AS employee_name
                     FROM tbl_followup f
                     JOIN tbl_lead l ON l.id = f.lead_id AND l.company_id = f.company_id
                     LEFT JOIN tbl_employee e ON e.id = f.assigned_to
                     WHERE f.company_id = $company_id
                       AND f.assigned_to IN ($team)
                       AND f.status = 1
                       AND f.is_deleted IN (0, 1)
                       AND f.followup_status = 1
                       AND DATE(f.scheduled_at) = CURDATE()
                     ORDER BY f.scheduled_at
                     LIMIT 6");
if (!$result) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load today follow-ups'], 500);
}

$today_followups = [];
while ($row = mysqli_fetch_assoc($result)) {
    $today_followups[] = $row;
}

// ── TODAY TASKS ───────────────────────────────────────────────────────────────
$result = dbQ($sql, "SELECT t.id, t.title, t.due_at, t.priority, t.task_status, e.full_name AS employee_name
                     FROM tbl_task t
                     LEFT JOIN tbl_employee e ON e.id = t.assigned_to
                     WHERE t.company_id = $company_id
                       AND t.assigned_to IN ($team)
                       AND t.status = 1
                       AND t.is_deleted IN (0, 1)
                       AND t.task_status IN (1, 2)
                       AND DATE(t.due_at) = CURDATE()
                     ORDER BY t.due_at
                     LIMIT 6");
if (!$result) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load today tasks'], 500);
}

$today_tasks = [];
while ($row = mysqli_fetch_assoc($result)) {
    $today_tasks[] = $row;
}

// ── MONTHLY FINANCE (last 6 months) ───────────────────────────────────────────
$first_date = date('Y-m-01', strtotime('-5 months'));

$result = dbQ($sql, "SELECT DATE_FORMAT(txn_date, '%Y-%m') AS month_key, txn_type, SUM(amount) AS total
                     FROM tbl_transaction
                     WHERE company_id = $company_id
                       AND status = 1
                       AND is_deleted IN (0, 1)
                       AND txn_date >= '$first_date'
                       AND txn_date <= CURDATE()
                     GROUP BY month_key, txn_type
                     ORDER BY month_key");
if (!$result) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load finance chart'], 500);
}

$monthly = [];
while ($row = mysqli_fetch_assoc($result)) {
    $monthly[$row['month_key']][(int)$row['txn_type']] = (float)$row['total'];
}

$monthly_finance = [];
for ($i = 5; $i >= 0; $i--) {
    $month_key = date('Y-m', strtotime("-$i months"));
    $monthly_finance[] = [
        'month'   => date('M', strtotime($month_key . '-01')),
        'income'  => (float)($monthly[$month_key][1] ?? 0),
        'expense' => (float)($monthly[$month_key][2] ?? 0),
    ];
}

// ── PROPERTY STATUS ───────────────────────────────────────────────────────────
$property_names  = [1 => 'Available', 2 => 'Booked', 3 => 'Sold', 4 => 'Under contract'];
$property_counts = ['Available' => 0, 'Booked' => 0, 'Sold' => 0, 'Under contract' => 0];

$result = dbQ($sql, "SELECT property_status, COUNT(*) AS total
                     FROM tbl_property
                     WHERE company_id = $company_id
                       AND status = 1
                       AND is_deleted IN (0, 1)
                     GROUP BY property_status");
if (!$result) {
    sendResponse('dashboard', ['status' => 'error', 'message' => 'Unable to load property summary'], 500);
}

while ($row = mysqli_fetch_assoc($result)) {
    $name = $property_names[(int)$row['property_status']] ?? 'Available';
    $property_counts[$name] += (int)$row['total'];
}

$property_status = [];
foreach ($property_counts as $name => $count) {
    $property_status[] = ['name' => $name, 'value' => $count];
}

// ── RESPONSE ──────────────────────────────────────────────────────────────────
$response = [
    'status' => 'success',
    'data'   => [
        'summary'         => $summary,
        'lead_funnel'     => $lead_funnel,
        'today_followups' => $today_followups,
        'today_tasks'     => $today_tasks,
        'monthly_finance' => $monthly_finance,
        'property_status' => $property_status,
        'date'            => $date,
    ],
];

sendResponse('dashboard', $response);
?>
