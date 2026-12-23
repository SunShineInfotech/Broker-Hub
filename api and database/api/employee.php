<?php
// v1_api/employee.php
require_once 'dbconnection.php';

// Save page permission of employee. Return error message, or '' when saved
function employeeSavePagePermissions($employee_id, $company_id, $page_permissions, $page_actions = []) {
    global $sql;

    // Pages which are enabled for this company
    $result = dbQ($sql, "SELECT page_key FROM tbl_company_page_permission WHERE company_id = $company_id AND is_deleted = 1");
    if (!$result) {
        return 'Unable to save employee pages';
    }

    $company_pages = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $company_pages[] = (string)$row['page_key'];
    }

    $page_permissions = array_unique((array)$page_permissions, SORT_REGULAR);
    foreach ($page_permissions as $page_key) {
        if (!in_array($page_key, $company_pages, true)) {
            return 'Choose employee pages that are enabled for this company';
        }
    }

    if (!dbQ($sql, "DELETE FROM tbl_employee_permission WHERE employee_id = $employee_id AND module LIKE '/%'")) {
        return 'Unable to save employee pages';
    }

    foreach ($page_permissions as $page_key) {
        $actions  = (isset($page_actions[$page_key]) && is_array($page_actions[$page_key])) ? $page_actions[$page_key] : [];
        $can_add    = !empty($actions['add'])    ? 1 : 0;
        $can_edit   = !empty($actions['edit'])   ? 1 : 0;
        $can_delete = !empty($actions['delete']) ? 1 : 0;
        $page_key = mysqli_real_escape_string($sql, $page_key);
        if (!dbQ($sql, "INSERT INTO tbl_employee_permission (employee_id, module, can_view, can_add, can_edit, can_delete) VALUES ($employee_id, '$page_key', 1, $can_add, $can_edit, $can_delete)")) {
            return 'Unable to save employee pages';
        }
    }

    return '';
}

// Empty value is saved as NULL
function employeeValue($value) {
    global $sql;
    return $value === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $value) . "'";
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('employee', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('employee', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('employee', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type             = isset($postData['type'])             ? intval($postData['type'])           : 0;
$id               = isset($postData['id'])               ? intval($postData['id'])             : 0;
$company_id       = isset($postData['company_id'])       ? intval($postData['company_id'])     : 0;
$role_id          = isset($postData['role_id'])          ? intval($postData['role_id'])        : 0;
$reporting_to     = isset($postData['reporting_to'])     ? intval($postData['reporting_to'])   : 0;
$full_name        = isset($postData['full_name'])        ? trim($postData['full_name'])        : '';
$mobile           = isset($postData['mobile'])           ? trim($postData['mobile'])           : '';
$email            = isset($postData['email'])            ? trim($postData['email'])            : '';
$password         = isset($postData['password'])         ? (string)$postData['password']       : '';
$designation      = isset($postData['designation'])      ? trim($postData['designation'])      : '';
$department       = isset($postData['department'])       ? trim($postData['department'])       : '';
$work_location    = isset($postData['work_location'])    ? trim($postData['work_location'])    : '';
$joining_date     = isset($postData['joining_date'])     ? trim($postData['joining_date'])     : '';
$salary           = isset($postData['salary'])           ? trim($postData['salary'])           : '';
$pf_no            = isset($postData['pf_no'])            ? trim($postData['pf_no'])            : '';
$uan_no           = isset($postData['uan_no'])           ? trim($postData['uan_no'])           : '';
$esi_no           = isset($postData['esi_no'])           ? trim($postData['esi_no'])           : '';
$pan_no           = isset($postData['pan_no'])           ? trim($postData['pan_no'])           : '';
$bank_name        = isset($postData['bank_name'])        ? trim($postData['bank_name'])        : '';
$bank_account_no  = isset($postData['bank_account_no'])  ? trim($postData['bank_account_no'])  : '';
$status           = isset($postData['status'])           ? intval($postData['status'])         : 1;
$created_by       = isset($postData['created_by'])       ? intval($postData['created_by'])     : 0;
$updated_by       = isset($postData['updated_by'])       ? intval($postData['updated_by'])     : 0;
$page_permissions = isset($postData['page_permissions']) ? $postData['page_permissions']       : [];
$page_actions     = isset($postData['page_actions'])     ? (array)$postData['page_actions']  : [];

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'employee', $postData, $type, ['/employees']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'Employee ID is required'];                      break; }
        if ($company_id <= 0)                      { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required'];                       break; }
        if ($full_name === '')                     { $code = 400; $response = ['status' => 'error', 'message' => 'Employee name is required'];                    break; }
        if (mb_strlen($full_name) > 150)           { $code = 400; $response = ['status' => 'error', 'message' => 'Employee name can be maximum 150 characters']; break; }
        if ($mobile === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number is required'];                    break; }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number must be 10 digits'];              break; }
        if ($role_id <= 0)                         { $code = 400; $response = ['status' => 'error', 'message' => 'Role is required'];                             break; }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $code = 400; $response = ['status' => 'error', 'message' => 'Email is not valid'];     break; }
        if ($status != 1 && $status != 2)          { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                          break; }
        if ($salary !== '' && (!is_numeric($salary) || $salary < 0))                         { $code = 400; $response = ['status' => 'error', 'message' => 'Salary must be a non-negative amount']; break; }
        if ($joining_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joining_date))     { $code = 400; $response = ['status' => 'error', 'message' => 'Joining date must be YYYY-MM-DD'];     break; }
        if ($type == 1 && $password === '')        { $code = 400; $response = ['status' => 'error', 'message' => 'Password is required'];                         break; }
        if ($type == 1 && strlen($password) < 4)   { $code = 400; $response = ['status' => 'error', 'message' => 'Password must be at least 4 characters'];       break; }

        $companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
        if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Active company not found'];
            break;
        }

        $roleResult = dbQ($sql, "SELECT id FROM tbl_role WHERE id = $role_id AND (company_id = $company_id OR company_id IS NULL) AND status = 1 AND is_deleted IN (0, 1)");
        if (!$roleResult || mysqli_num_rows($roleResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Active role not found for company'];
            break;
        }

        if ($reporting_to > 0) {
            if ($reporting_to == $id) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'An employee cannot report to themselves'];
                break;
            }

            $managerResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $reporting_to AND company_id = $company_id AND is_deleted = 1 LIMIT 1");
            if (!$managerResult || mysqli_num_rows($managerResult) == 0) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'Reporting manager must be an employee in this company'];
                break;
            }
        }

        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $id AND company_id = $company_id AND is_deleted = 1 LIMIT 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Employee not found'];
                break;
            }
        }

        // PAN and bank account will not show in log
        logHide(mysqli_real_escape_string($sql, $pan_no));
        logHide(mysqli_real_escape_string($sql, $bank_account_no));

        $full_name        = mysqli_real_escape_string($sql, $full_name);
        $designation      = mysqli_real_escape_string($sql, $designation);
        $email            = employeeValue($email);
        $department       = employeeValue($department);
        $work_location    = employeeValue($work_location);
        $joining_date     = employeeValue($joining_date);
        $pf_no            = employeeValue($pf_no);
        $uan_no           = employeeValue($uan_no);
        $esi_no           = employeeValue($esi_no);
        $pan_no           = employeeValue($pan_no);
        $bank_name        = employeeValue($bank_name);
        $bank_account_no  = employeeValue($bank_account_no);
        $salary           = $salary === ''    ? 'NULL' : floatval($salary);
        $reporting_to     = $reporting_to > 0 ? $reporting_to : 'NULL';

        if ($type == 1) {
            $created_value = $created_by > 0 ? $created_by : 'NULL';
            $password_hash = md5($password);
            logHide($password_hash);

            $query = "INSERT INTO tbl_employee
                        (company_id, role_id, reporting_to, full_name, mobile, email,
                         password_hash, must_change_password, designation, department, work_location,
                         joining_date, salary, pf_no, uan_no, esi_no, pan_no,
                         bank_name, bank_account_no, status, created_by)
                      VALUES
                        ($company_id, $role_id, $reporting_to, '$full_name', '$mobile', $email,
                         '$password_hash', 1, '$designation', $department, $work_location,
                         $joining_date, $salary, $pf_no, $uan_no, $esi_no, $pan_no,
                         $bank_name, $bank_account_no, $status, $created_value)";
        } else {
            $updated_clause = $updated_by > 0 ? ", updated_by = $updated_by" : '';

            $query = "UPDATE tbl_employee
                      SET role_id         = $role_id,
                          reporting_to    = $reporting_to,
                          full_name       = '$full_name',
                          mobile          = '$mobile',
                          email           = $email,
                          designation     = '$designation',
                          department      = $department,
                          work_location   = $work_location,
                          joining_date    = $joining_date,
                          salary          = $salary,
                          pf_no           = $pf_no,
                          uan_no          = $uan_no,
                          esi_no          = $esi_no,
                          pan_no          = $pan_no,
                          bank_name       = $bank_name,
                          bank_account_no = $bank_account_no,
                          status          = $status,
                          updated_at      = NOW()
                          $updated_clause
                      WHERE id = $id AND company_id = $company_id AND is_deleted = 1";
        }

        mysqli_begin_transaction($sql);

        if (!dbQ($sql, $query)) {
            $duplicate = mysqli_errno($sql) == 1062;
            mysqli_rollback($sql);
            $code     = $duplicate ? 409 : 500;
            $response = ['status' => 'error', 'message' => $duplicate ? 'Mobile number already exists' : 'Unable to save employee'];
            break;
        }

        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }

        $page_error = employeeSavePagePermissions($id, $company_id, $page_permissions, $page_actions);
        if ($page_error != '') {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => $page_error];
            break;
        }

        mysqli_commit($sql);
        $response = [
            'status'  => 'success',
            'message' => $type == 1 ? 'Employee created' : 'Employee updated',
            'data'    => ['id' => $id],
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "e.is_deleted = 1";
        if ($company_id > 0) { $where .= " AND e.company_id = $company_id"; }

        $result = dbQ($sql, "SELECT e.id, e.company_id, e.role_id, r.name AS role_name, e.reporting_to, m.full_name AS reporting_manager_name,
                                    e.is_owner, e.full_name, e.mobile, e.email, e.must_change_password, e.mobile_verified_at, e.photo,
                                    e.gender, e.dob, e.address, e.work_location, e.designation, e.department, e.joining_date, e.leaving_date,
                                    e.salary, e.pf_no, e.uan_no, e.esi_no, e.commission_pct, e.aadhaar_no, e.pan_no,
                                    e.bank_name, e.bank_account_no, e.bank_ifsc, e.last_login_at, e.status,
                                    e.created_by, e.updated_by, e.created_at, e.updated_at, e.is_deleted
                             FROM tbl_employee e
                             LEFT JOIN tbl_role r ON r.id = e.role_id
                             LEFT JOIN tbl_employee m ON m.id = e.reporting_to
                             WHERE $where
                             ORDER BY e.full_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch employees'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)         { $code = 400; $response = ['status' => 'error', 'message' => 'Employee ID is required']; break; }
        if ($company_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required'];  break; }

        $result = dbQ($sql, "UPDATE tbl_employee SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND company_id = $company_id AND is_owner = 0 AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete employee'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Employee not found or company owner cannot be deleted'];
        } else {
            $response = ['status' => 'success', 'message' => 'Employee soft deleted'];
        }
        break;

    // ── COMPANY PAGES AND EMPLOYEE PAGES ──────────────────────────────────────
    case 5:
        if ($company_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required']; break; }

        $companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
        if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Active company not found'];
            break;
        }

        $result = dbQ($sql, "SELECT page_key, page_label FROM tbl_company_page_permission WHERE company_id = $company_id AND is_deleted = 1 ORDER BY id");
        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load company page permissions'];
            break;
        }

        $company_pages = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $company_pages[] = $row;
        }

        $employee_pages   = [];
        $employee_actions = new stdClass();
        if ($id > 0) {
            $employee_actions = [];
            $checkResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $id AND company_id = $company_id AND is_deleted = 1 LIMIT 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Employee not found'];
                break;
            }

            $result = dbQ($sql, "SELECT module, can_add, can_edit, can_delete FROM tbl_employee_permission WHERE employee_id = $id AND can_view = 1 AND module LIKE '/%' ORDER BY module");
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $employee_pages[] = $row['module'];
                    $employee_actions[$row['module']] = [
                        'add'    => (int)$row['can_add'] === 1,
                        'edit'   => (int)$row['can_edit'] === 1,
                        'delete' => (int)$row['can_delete'] === 1,
                    ];
                }
            }
        }

        $response = ['status' => 'success', 'data' => ['company_pages' => $company_pages, 'employee_pages' => $employee_pages, 'employee_actions' => (object)$employee_actions]];
        break;

    // ── ROLE LIST ─────────────────────────────────────────────────────────────
    case 6:
        if ($company_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required']; break; }

        $result = dbQ($sql, "SELECT id, name, level
                             FROM tbl_role
                             WHERE (company_id = $company_id OR company_id IS NULL) AND status = 1 AND is_deleted IN (0, 1)
                             ORDER BY level, name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load employee roles'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('employee', "Invalid request type: $type");
}

sendResponse('employee', $response, $code);
?>
