<?php
// v1_api/company.php
require_once 'dbconnection.php';

// All pages of the system
$all_pages = [
    '/'                   => 'Dashboard',
    '/welcome'            => 'Welcome',
    '/map'                => 'Map',
    '/how-to-use'         => 'How to Use the System',
    '/organization-tree'  => 'Organization Tree',
    '/all-properties'     => 'All Properties',
    '/company-properties' => 'Company Properties',
    '/builders'           => 'Brokers & builders',
    '/projects'           => 'Sites',
    '/wings'              => 'Wings',
    '/units'              => 'House Details',
    '/walk-ins'           => 'Walking Customer List',
    '/reception'          => 'Reception',
    '/companies'          => 'Companies',
    '/employees'          => 'Employee',
    '/customers'          => 'Customers',
    '/my-leads'           => 'My Leads',
    '/leads'              => 'All Leads',
    '/lead-sources'       => 'Lead Sources',
    '/my-follow-ups'      => 'My Follow-up',
    '/follow-ups'         => 'All Follow-up',
    '/todays-follow-ups'  => 'Today’s Follow-up',
    '/properties'         => 'My Properties',
    '/amenities'          => 'Amenities',
    '/lands'              => 'Lands',
    '/finance-dashboard'  => 'Finance Overview',
    '/finance-accounts'   => 'Finance Accounts',
    '/finance-statement'  => 'Account Statement',
    '/expense-categories' => 'Expense Categories',
    '/finance'            => 'Income',
    '/expenses'           => 'Expense',
    '/my-attendance'      => 'My Attendance',
    '/attendance'         => 'All Attendance',
    '/todays-attendance'  => 'Today’s Attendance',
    '/attendance-report'  => 'Attendance Summary',
    '/visitor-report'     => 'Visitor Report',
    '/salary'             => 'Salary Calculation',
    '/locations'          => 'States',
    '/cities'             => 'Cities',
    '/areas'              => 'Areas',
    '/reports'            => 'Reports',
    '/employee-report'    => 'Employee Report',
    '/notifications'      => 'Notifications',
    '/notices'            => 'Notices',
    '/my-tasks'           => 'My Task',
    '/my-work'            => 'My Work',
    '/tasks'              => 'All Task',
    '/my-todos'           => 'My Todo',
    '/todos'              => 'All Todo',
    '/profile'            => 'Profile',
];

// Save page permission of company and its owner
function companySavePagePermissions($company_id, $owner_id, $page_permissions) {
    global $sql, $all_pages;

    // Take only pages which are available in system
    $selected = [];
    foreach ((array)$page_permissions as $page_key) {
        if (is_string($page_key) && isset($all_pages[$page_key])) {
            $selected[$page_key] = $all_pages[$page_key];
        }
    }

    $all_keys      = "'" . implode("','", array_keys($all_pages)) . "'";
    $selected_keys = "'" . implode("','", array_keys($selected)) . "'";

    // Remove old company pages
    if (!dbQ($sql, "UPDATE tbl_company_page_permission SET is_deleted = 2 WHERE company_id = $company_id AND is_deleted = 1")) {
        return false;
    }

    // Add selected company pages
    foreach ($selected as $page_key => $page_label) {
        $page_label = mysqli_real_escape_string($sql, $page_label);

        $result = dbQ($sql, "INSERT INTO tbl_company_page_permission
                               (company_id, page_key, page_label, is_deleted)
                             VALUES
                               ($company_id, '$page_key', '$page_label', 1)
                             ON DUPLICATE KEY UPDATE page_label = '$page_label', is_deleted = 1");
        if (!$result) {
            return false;
        }
    }

    // Employees can not have a page which company does not have
    $query = "DELETE FROM tbl_employee_permission
              WHERE module IN ($all_keys)
                AND employee_id IN (SELECT id FROM tbl_employee WHERE company_id = $company_id)";
    if (!empty($selected)) {
        $query .= " AND module NOT IN ($selected_keys)";
    }
    if (!dbQ($sql, $query)) {
        return false;
    }

    // Owner gets all company pages
    if (!dbQ($sql, "DELETE FROM tbl_employee_permission WHERE employee_id = $owner_id AND module IN ($all_keys)")) {
        return false;
    }
    foreach ($selected as $page_key => $page_label) {
        if (!dbQ($sql, "INSERT INTO tbl_employee_permission (employee_id, module, can_view) VALUES ($owner_id, '$page_key', 1)")) {
            return false;
        }
    }

    return true;
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('company', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('company', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('company', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

// action = request type. When action is not sent, type is used as request type
$action           = isset($postData['action'])           ? intval($postData['action'])      : (isset($postData['type']) ? intval($postData['type']) : 0);
$id               = isset($postData['id'])               ? intval($postData['id'])          : 0;
$company_id       = isset($postData['company_id'])       ? intval($postData['company_id'])  : 0;
$company_type     = isset($postData['type'])             ? intval($postData['type'])        : 1;   // 1 = broker, 2 = builder
$firm_name        = isset($postData['firm_name'])        ? trim($postData['firm_name'])     : '';
$number_1         = isset($postData['number_1'])         ? trim($postData['number_1'])      : '';
$number_2         = isset($postData['number_2'])         ? trim($postData['number_2'])      : '';
$whatsapp_number  = isset($postData['whatsapp_number'])  ? trim($postData['whatsapp_number']) : '';
$email            = isset($postData['email'])            ? trim($postData['email'])         : '';
$address          = isset($postData['address'])          ? trim($postData['address'])       : '';
$status           = isset($postData['status'])           ? intval($postData['status'])      : 1;
$owner            = isset($postData['owner'])            ? $postData['owner']               : [];
$page_permissions = isset($postData['page_permissions']) ? $postData['page_permissions']    : [];

$company_fields = "id, type, firm_name, number_1, number_2, whatsapp_number, email, address, state_id, city_id, area_id, pincode, logo,
                   office_lat, office_lng, full_day_hours, half_day_hours, shift_start_time, late_grace_minutes, attendance_radius_m,
                   gst_no, pan_no, rera_no, established_year, verification_status, verified_by, verified_at, reject_reason,
                   plan_name, plan_expires_on, status, created_by, updated_by, created_at, updated_at, is_deleted";

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'company', $postData, $action, ['/companies']);

switch ($action) {
    // ── ADD company and owner / UPDATE company ────────────────────────────────
    case 1:
    case 2:
        if ($action == 2 && $id <= 0)               { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required'];                    break; }
        if ($firm_name === '')                      { $code = 400; $response = ['status' => 'error', 'message' => 'Firm name is required'];                     break; }
        if (mb_strlen($firm_name) > 200)            { $code = 400; $response = ['status' => 'error', 'message' => 'Firm name can be maximum 200 characters'];   break; }
        if ($number_1 === '')                       { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number is required'];                 break; }
        if (!preg_match('/^[0-9]{10}$/', $number_1)) { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number must be 10 digits'];          break; }
        if (mb_strlen($email) > 150)                { $code = 400; $response = ['status' => 'error', 'message' => 'Email can be maximum 150 characters'];       break; }
        if ($company_type != 1 && $company_type != 2) { $code = 400; $response = ['status' => 'error', 'message' => 'Company type must be Broker or Builder']; break; }
        if ($status != 1 && $status != 2)           { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                       break; }

        $firm_name       = mysqli_real_escape_string($sql, $firm_name);
        $number_2        = $number_2 === ''        ? 'NULL' : "'" . mysqli_real_escape_string($sql, $number_2) . "'";
        $whatsapp_number = $whatsapp_number === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $whatsapp_number) . "'";
        $email           = $email === ''           ? 'NULL' : "'" . mysqli_real_escape_string($sql, $email) . "'";
        $address         = $address === ''         ? 'NULL' : "'" . mysqli_real_escape_string($sql, $address) . "'";

        // ---------------------------------------------------------------- ADD
        if ($action == 1) {
            if (!is_array($owner)) { $code = 400; $response = ['status' => 'error', 'message' => 'Owner details are required']; break; }

            $owner_name     = isset($owner['full_name']) ? trim($owner['full_name'])   : '';
            $owner_mobile   = isset($owner['mobile'])    ? trim($owner['mobile'])      : $number_1;
            $owner_password = isset($owner['password'])  ? (string)$owner['password']  : '';

            if ($owner_name === '')            { $code = 400; $response = ['status' => 'error', 'message' => 'Owner name is required'];                         break; }
            if (mb_strlen($owner_name) > 150)  { $code = 400; $response = ['status' => 'error', 'message' => 'Owner name can be maximum 150 characters'];       break; }
            if (!preg_match('/^[0-9]{10}$/', $owner_mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Owner mobile number must be 10 digits']; break; }
            if ($owner_password === '')        { $code = 400; $response = ['status' => 'error', 'message' => 'Owner password is required'];                     break; }
            if (strlen($owner_password) < 4)   { $code = 400; $response = ['status' => 'error', 'message' => 'Owner password must be at least 4 characters'];   break; }

            $roleResult = dbQ($sql, "SELECT id FROM tbl_role WHERE company_id IS NULL AND name = 'Owner' AND status = 1 AND is_deleted IN (0, 1) LIMIT 1");
            $roleData   = $roleResult ? mysqli_fetch_assoc($roleResult) : null;
            if (!$roleData) {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'System Owner role not configured'];
                break;
            }

            $role_id       = (int)$roleData['id'];
            $owner_name    = mysqli_real_escape_string($sql, $owner_name);
            $password_hash = md5($owner_password);
            logHide($password_hash);

            mysqli_begin_transaction($sql);

            $new_company_id  = 0;
            $new_employee_id = 0;

            $ok = dbQ($sql, "INSERT INTO tbl_company
                               (type, firm_name, number_1, number_2, whatsapp_number, email, address, status)
                             VALUES
                               ($company_type, '$firm_name', '$number_1', $number_2, $whatsapp_number, $email, $address, $status)");

            if ($ok) {
                $new_company_id = mysqli_insert_id($sql);

                $ok = dbQ($sql, "INSERT INTO tbl_employee
                                   (company_id, role_id, is_owner, full_name, mobile, email, password_hash, must_change_password, status)
                                 VALUES
                                   ($new_company_id, $role_id, 1, '$owner_name', '$owner_mobile', NULL, '$password_hash', 1, $status)");
            }

            $duplicate = mysqli_errno($sql) == 1062;

            if ($ok) {
                $new_employee_id = mysqli_insert_id($sql);
                $ok = companySavePagePermissions($new_company_id, $new_employee_id, $page_permissions);
            }

            if ($ok) {
                mysqli_commit($sql);
                $code     = 201;
                $response = [
                    'status'  => 'success',
                    'message' => 'Company and owner employee created',
                    'data'    => ['company_id' => $new_company_id, 'employee_id' => $new_employee_id],
                ];
            } else {
                mysqli_rollback($sql);
                $code     = $duplicate ? 409 : 500;
                $response = ['status' => 'error', 'message' => $duplicate ? 'Company or owner mobile number already exists' : 'Unable to create company and owner'];
            }
            break;
        }

        // ------------------------------------------------------------- UPDATE
        $checkResult = dbQ($sql, "SELECT type FROM tbl_company WHERE id = $id AND is_deleted = 1 LIMIT 1");
        $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
        if (!$oldData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Company not found'];
            break;
        }

        // Company type can not change after a site is added
        if ($company_type != (int)$oldData['type']) {
            $siteResult = dbQ($sql, "SELECT id FROM tbl_site WHERE company_id = $id LIMIT 1");
            if ($siteResult && mysqli_num_rows($siteResult) > 0) {
                $company_type = (int)$oldData['type'];
            }
        }

        mysqli_begin_transaction($sql);

        $ok = dbQ($sql, "UPDATE tbl_company
                         SET type       = $company_type,
                             firm_name  = '$firm_name',
                             number_1   = '$number_1',
                             status     = $status,
                             updated_at = NOW()
                         WHERE id = $id AND is_deleted = 1");

        // Inactive company = all employees inactive
        if ($ok && $status == 2) {
            $ok = dbQ($sql, "UPDATE tbl_employee SET status = 2, updated_at = NOW() WHERE company_id = $id AND is_deleted = 1");
        }

        if ($ok) {
            $ownerResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE company_id = $id AND is_owner = 1 AND is_deleted = 1 LIMIT 1");
            $ownerData   = $ownerResult ? mysqli_fetch_assoc($ownerResult) : null;
            $ok          = $ownerData && companySavePagePermissions($id, (int)$ownerData['id'], $page_permissions);
        }

        if ($ok) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'Company updated; employees deactivated when company status is 2'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update company'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $result = dbQ($sql, "SELECT $company_fields FROM tbl_company WHERE is_deleted = 1 ORDER BY firm_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch companies'];
        }
        break;

    // ── DELETE (soft) - company and its employees ─────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required']; break; }

        mysqli_begin_transaction($sql);

        $employeeDelete = dbQ($sql, "UPDATE tbl_employee SET is_deleted = 2, updated_at = NOW() WHERE company_id = $id AND is_deleted = 1");
        $companyDelete  = dbQ($sql, "UPDATE tbl_company SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND is_deleted = 1");

        if ($employeeDelete && $companyDelete) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'Company and employees soft deleted'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete company'];
        }
        break;

    // ── COMPANY PAGE PERMISSION ───────────────────────────────────────────────
    case 5:
        if ($company_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required']; break; }

        $result = dbQ($sql, "SELECT page_key, page_label FROM tbl_company_page_permission WHERE company_id = $company_id AND is_deleted = 1 ORDER BY id");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load company page permissions'];
        }
        break;

    // ── SINGLE COMPANY ────────────────────────────────────────────────────────
    case 6:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Company ID is required']; break; }

        $result = dbQ($sql, "SELECT $company_fields FROM tbl_company WHERE id = $id AND is_deleted = 1 LIMIT 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load company details'];
        } elseif (mysqli_num_rows($result) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Company not found'];
        } else {
            $response = ['status' => 'success', 'data' => mysqli_fetch_assoc($result)];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('company', "Invalid request type: $action");
}

sendResponse('company', $response, $code);
?>
