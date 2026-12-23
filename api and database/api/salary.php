<?php
// v1_api/salary.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('salary', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('salary', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('salary', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type               = isset($postData['type'])               ? intval($postData['type'])               : 0;
$company_id         = isset($postData['company_id'])         ? intval($postData['company_id'])         : 0;
$employee_id        = isset($postData['employee_id'])        ? intval($postData['employee_id'])        : 0;
$target_employee_id = isset($postData['target_employee_id']) ? intval($postData['target_employee_id']) : 0;
$month              = isset($postData['month'])              ? intval($postData['month'])              : 0;
$year               = isset($postData['year'])               ? intval($postData['year'])               : 0;
$details            = isset($postData['details'])            ? $postData['details']                    : null;

if ($company_id <= 0)  { sendResponse('salary', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('salary', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('salary', ['status' => 'error', 'message' => 'Employee session is inactive'], 401);
}

// Owner can open salary page always, other employee needs page permission
if ($employee['is_owner'] != 1) {
    $pageResult = dbQ($sql, "SELECT 1 FROM tbl_employee_permission WHERE employee_id = $employee_id AND module = '/salary' AND can_view = 1 LIMIT 1");
    if (!$pageResult || mysqli_num_rows($pageResult) == 0) {
        sendResponse('salary', ['status' => 'error', 'message' => 'Salary page permission required'], 403);
    }
}

$team_ids = employeeHierarchyIds($sql, $company_id, $employee_id);
$team     = implode(',', $team_ids);

if ($target_employee_id > 0 && !in_array($target_employee_id, $team_ids)) {
    sendResponse('salary', ['status' => 'error', 'message' => 'Employee is outside your reporting team'], 403);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── SAVE SALARY SLIP (1 slip for 1 employee in 1 month) ───────────────────
    case 1:
        if ($target_employee_id <= 0)     { $code = 400; $response = ['status' => 'error', 'message' => 'Employee is required'];       break; }
        if ($month < 1 || $month > 12)    { $code = 400; $response = ['status' => 'error', 'message' => 'Month is not valid'];         break; }
        if ($year < 2000 || $year > 2200) { $code = 400; $response = ['status' => 'error', 'message' => 'Year is not valid'];          break; }
        if (!is_array($details))          { $code = 400; $response = ['status' => 'error', 'message' => 'Salary details are required']; break; }

        $missing = '';
        foreach (['employee', 'working', 'earnings', 'deductions'] as $section) {
            if ($missing == '' && (!isset($details[$section]) || !is_array($details[$section]))) {
                $missing = ucfirst($section);
            }
        }
        if ($missing != '') { $code = 400; $response = ['status' => 'error', 'message' => "$missing details are required"]; break; }

        // Total of earnings and deductions
        $gross_actual     = 0;
        $gross_payable    = 0;
        $total_deductions = 0;
        foreach ($details['earnings'] as $earning) {
            $actual  = $earning['actual'] ?? 0;
            $payable = $earning['payable'] ?? 0;
            if (is_numeric($actual))  { $gross_actual  += floatval($actual); }
            if (is_numeric($payable)) { $gross_payable += floatval($payable); }
        }
        foreach ($details['deductions'] as $deduction) {
            if (is_numeric($deduction)) { $total_deductions += floatval($deduction); }
        }
        $net_amount = $gross_payable - $total_deductions;

        // Details can have PAN and bank account, so they are hidden in query log
        $details_json = mysqli_real_escape_string($sql, json_encode($details, JSON_UNESCAPED_UNICODE));
        logHide($details_json);

        $checkResult = dbQ($sql, "SELECT id FROM tbl_salary_slip WHERE company_id = $company_id AND employee_id = $target_employee_id AND salary_month = $month AND salary_year = $year LIMIT 1");
        if (!$checkResult) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to check salary slip'];
            break;
        }
        $oldData = mysqli_fetch_assoc($checkResult);

        if ($oldData) {
            $slip_id = (int)$oldData['id'];

            $query = "UPDATE tbl_salary_slip
                      SET details_json     = '$details_json',
                          gross_actual     = $gross_actual,
                          gross_payable    = $gross_payable,
                          total_deductions = $total_deductions,
                          net_amount       = $net_amount,
                          updated_by       = $employee_id
                      WHERE id = $slip_id AND company_id = $company_id";
        } else {
            $query = "INSERT INTO tbl_salary_slip
                        (company_id, employee_id, salary_month, salary_year, details_json,
                         gross_actual, gross_payable, total_deductions, net_amount, created_by)
                      VALUES
                        ($company_id, $target_employee_id, $month, $year, '$details_json',
                         $gross_actual, $gross_payable, $total_deductions, $net_amount, $employee_id)";
        }

        if (dbQ($sql, $query)) {
            $response = [
                'status'  => 'success',
                'message' => 'Salary slip saved',
                'data'    => [
                    'gross_actual'     => $gross_actual,
                    'gross_payable'    => $gross_payable,
                    'total_deductions' => $total_deductions,
                    'net_amount'       => $net_amount,
                ],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save salary slip'];
        }
        break;

    // ── SALARY SLIP LIST ──────────────────────────────────────────────────────
    case 3:
        if ($month < 1 || $month > 12)    { $code = 400; $response = ['status' => 'error', 'message' => 'Month is not valid']; break; }
        if ($year < 2000 || $year > 2200) { $code = 400; $response = ['status' => 'error', 'message' => 'Year is not valid'];  break; }

        $where = "s.company_id = $company_id AND s.salary_month = $month AND s.salary_year = $year AND e.id IN ($team)";
        if ($target_employee_id > 0) { $where .= " AND s.employee_id = $target_employee_id"; }

        $result = dbQ($sql, "SELECT s.*, e.full_name, e.designation
                             FROM tbl_salary_slip s
                             JOIN tbl_employee e ON e.id = s.employee_id
                             WHERE $where
                             ORDER BY e.full_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $row_details    = json_decode($row['details_json'], true);
                $row['details'] = $row_details ? $row_details : [];
                unset($row['details_json']);
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load salary slips'];
        }
        break;

    // ── EMPLOYEE LIST ─────────────────────────────────────────────────────────
    case 5:
        $result = dbQ($sql, "SELECT id, full_name, mobile, designation, department, joining_date, salary, pf_no, uan_no, esi_no,
                                    pan_no, bank_name, bank_account_no, bank_ifsc, work_location, address
                             FROM tbl_employee
                             WHERE company_id = $company_id AND status = 1 AND is_deleted = 1 AND id IN ($team)
                             ORDER BY full_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load employees'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('salary', "Invalid request type: $type");
}

sendResponse('salary', $response, $code);
?>
