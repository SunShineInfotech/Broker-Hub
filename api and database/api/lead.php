<?php
// v1_api/lead.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('lead', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('lead', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('lead', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type              = isset($postData['type'])              ? intval($postData['type'])              : 0;
$company_id        = isset($postData['company_id'])        ? intval($postData['company_id'])        : 0;
$employee_id       = isset($postData['employee_id'])       ? intval($postData['employee_id'])       : 0;
$id                = isset($postData['id'])                ? intval($postData['id'])                : 0;
$name              = isset($postData['name'])              ? trim($postData['name'])                : '';
$mobile            = isset($postData['mobile'])            ? preg_replace('/\D/', '', $postData['mobile']) : '';
$email             = isset($postData['email'])             ? trim($postData['email'])               : '';
$whatsapp_number   = isset($postData['whatsapp_number'])   ? preg_replace('/\D/', '', $postData['whatsapp_number']) : '';
$interest_type     = isset($postData['interest_type'])     ? intval($postData['interest_type'])     : 1;
$property_category = isset($postData['property_category']) ? intval($postData['property_category']) : 0;
$bhk               = isset($postData['bhk'])               ? intval($postData['bhk'])               : 0;
$budget_min        = isset($postData['budget_min'])        ? floatval($postData['budget_min'])      : 0;
$budget_max        = isset($postData['budget_max'])        ? floatval($postData['budget_max'])      : 0;
$state_id          = isset($postData['state_id'])          ? intval($postData['state_id'])          : 0;
$city_id           = isset($postData['city_id'])           ? intval($postData['city_id'])           : 0;
$area_id           = isset($postData['area_id'])           ? intval($postData['area_id'])           : 0;
$source_id         = isset($postData['source_id'])         ? intval($postData['source_id'])         : 0;
$priority          = isset($postData['priority'])          ? intval($postData['priority'])          : 2;
$assigned_to       = isset($postData['assigned_to'])       ? intval($postData['assigned_to'])       : 0;
$next_followup_at  = isset($postData['next_followup_at'])  ? trim(str_replace('T', ' ', $postData['next_followup_at'])) : '';
$remarks           = isset($postData['remarks'])           ? trim($postData['remarks'])             : '';

if ($company_id <= 0)  { sendResponse('lead', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('lead', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('lead', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'leads');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        $stage = isset($postData['stage']) ? intval($postData['stage']) : 1;

        if ($type == 1 && !$permission['can_add'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add leads'];  break; }
        if ($type == 2 && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit leads']; break; }
        if ($type == 2 && $id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'Lead ID is required'];                      break; }
        if ($name === '')                          { $code = 400; $response = ['status' => 'error', 'message' => 'Name is required'];                         break; }
        if (mb_strlen($name) > 150)                { $code = 400; $response = ['status' => 'error', 'message' => 'Name can be maximum 150 characters'];       break; }
        if ($mobile === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number is required'];                break; }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number must be 10 digits'];          break; }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $code = 400; $response = ['status' => 'error', 'message' => 'Email is not valid']; break; }
        if ($source_id <= 0)                       { $code = 400; $response = ['status' => 'error', 'message' => 'Lead source is required'];                  break; }
        if ($city_id <= 0)                         { $code = 400; $response = ['status' => 'error', 'message' => 'City is required'];                         break; }
        if ($interest_type < 1 || $interest_type > 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Interest type is not valid'];            break; }
        if ($budget_min < 0)                       { $code = 400; $response = ['status' => 'error', 'message' => 'Minimum budget is not valid'];              break; }
        if ($budget_max < $budget_min)             { $code = 400; $response = ['status' => 'error', 'message' => 'Maximum budget must be more than minimum budget']; break; }
        if ($priority < 1 || $priority > 3)        { $code = 400; $response = ['status' => 'error', 'message' => 'Priority is not valid'];                    break; }
        if ($stage < 1 || $stage > 6)              { $code = 400; $response = ['status' => 'error', 'message' => 'Stage is not valid'];                       break; }
        if ($next_followup_at !== '' && !isValidDateTime($next_followup_at)) { $code = 400; $response = ['status' => 'error', 'message' => 'Enter a valid follow-up date']; break; }

        if ($assigned_to <= 0) {
            $assigned_to = $employee_id;
        }
        if (!in_array($assigned_to, employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Assigned employee is outside your reporting team'];
            break;
        }

        $sourceResult = dbQ($sql, "SELECT id FROM tbl_lead_source WHERE id = $source_id AND (company_id = $company_id OR company_id IS NULL) AND status = 1 AND is_deleted IN (0, 1) LIMIT 1");
        if (!$sourceResult || mysqli_num_rows($sourceResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected lead source is not active'];
            break;
        }

        // City is common for all companies, so company_id is not checked here
        $cityResult = dbQ($sql, "SELECT id, state_id FROM tbl_city WHERE id = $city_id AND status = 1 AND is_deleted IN (0, 1) LIMIT 1");
        $cityData   = $cityResult ? mysqli_fetch_assoc($cityResult) : null;
        if (!$cityData) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected city is not active'];
            break;
        }
        if ($state_id > 0 && $cityData['state_id'] != $state_id) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected city does not belong to the selected state'];
            break;
        }

        if ($area_id > 0) {
            $areaResult = dbQ($sql, "SELECT id FROM tbl_area WHERE id = $area_id AND city_id = $city_id AND is_deleted IN (0, 1) LIMIT 1");
            if (!$areaResult || mysqli_num_rows($areaResult) == 0) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'Selected area does not belong to the selected city'];
                break;
            }
        }

        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_lead WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Lead not found'];
                break;
            }
        }

        $duplicateResult = dbQ($sql, "SELECT id FROM tbl_lead WHERE company_id = $company_id AND mobile = '$mobile' AND is_deleted IN (0, 1) AND id <> $id LIMIT 1");
        if ($duplicateResult && mysqli_num_rows($duplicateResult) > 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'A lead with this mobile number already exists'];
            break;
        }

        $name              = mysqli_real_escape_string($sql, $name);
        $remarks           = mysqli_real_escape_string($sql, $remarks);
        $email             = $email === ''            ? 'NULL' : "'" . mysqli_real_escape_string($sql, $email) . "'";
        $whatsapp_number   = $whatsapp_number === ''  ? 'NULL' : "'$whatsapp_number'";
        $next_followup_at  = $next_followup_at === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $next_followup_at) . "'";
        $property_category = $property_category != 0  ? $property_category : 'NULL';
        $bhk               = $bhk != 0                ? $bhk : 'NULL';
        $state_id          = $state_id > 0            ? $state_id : 'NULL';
        $area_id           = $area_id > 0             ? $area_id : 'NULL';

        if ($type == 1) {
            $query = "INSERT INTO tbl_lead
                        (company_id, name, mobile, email, whatsapp_number, interest_type,
                         property_category, bhk, budget_min, budget_max,
                         state_id, city_id, area_id, source_id, priority, stage,
                         assigned_to, next_followup_at, remarks, status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$name', '$mobile', $email, $whatsapp_number, $interest_type,
                         $property_category, $bhk, $budget_min, $budget_max,
                         $state_id, $city_id, $area_id, $source_id, $priority, $stage,
                         $assigned_to, $next_followup_at, '$remarks', 1, $employee_id, 1)";
        } else {
            $query = "UPDATE tbl_lead
                      SET name              = '$name',
                          mobile            = '$mobile',
                          email             = $email,
                          whatsapp_number   = $whatsapp_number,
                          interest_type     = $interest_type,
                          property_category = $property_category,
                          bhk               = $bhk,
                          budget_min        = $budget_min,
                          budget_max        = $budget_max,
                          state_id          = $state_id,
                          city_id           = $city_id,
                          area_id           = $area_id,
                          source_id         = $source_id,
                          priority          = $priority,
                          stage             = $stage,
                          assigned_to       = $assigned_to,
                          next_followup_at  = $next_followup_at,
                          remarks           = '$remarks',
                          updated_by        = $employee_id
                      WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";
        }

        if (dbQ($sql, $query)) {
            if ($type == 1) {
                $id = mysqli_insert_id($sql);
            }
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'Lead added' : 'Lead updated',
                'data'    => ['id' => $id],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save lead'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        if (!$permission['can_view']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to view leads']; break; }

        $scope              = isset($postData['scope'])              ? trim($postData['scope'])                : 'mine';
        $filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : $assigned_to;
        $from_date          = isset($postData['from_date'])          ? trim($postData['from_date'])            : '';
        $to_date            = isset($postData['to_date'])            ? trim($postData['to_date'])              : '';
        $stage              = isset($postData['stage'])              ? intval($postData['stage'])              : 0;
        $search             = isset($postData['search'])             ? mysqli_real_escape_string($sql, trim($postData['search'])) : '';

        if ($scope !== 'mine' && $scope !== 'all') { $code = 400; $response = ['status' => 'error', 'message' => 'Unknown lead list scope']; break; }

        // mine = only own leads, all = own + team leads
        $selected   = $scope === 'all' ? $filter_employee_id : $employee_id;
        $team_where = employeeHierarchySql($sql, $company_id, $employee_id, 'l.assigned_to', $selected);

        $where = "l.company_id = $company_id AND l.is_deleted IN (0, 1) AND $team_where";
        if (isValidDate($from_date))     { $where .= " AND DATE(l.created_at) >= '$from_date'"; }
        if (isValidDate($to_date))       { $where .= " AND DATE(l.created_at) <= '$to_date'"; }
        if ($source_id > 0)              { $where .= " AND l.source_id = $source_id"; }
        if ($stage >= 1 && $stage <= 6)  { $where .= " AND l.stage = $stage"; }
        $mobile_filter = isset($postData['mobile']) ? preg_replace('/[^0-9]/', '', (string)$postData['mobile']) : '';
        if ($mobile_filter !== '') {
            $where .= " AND l.mobile LIKE '%$mobile_filter%'";
        }
        if ($search !== '') {
            $where .= " AND (l.name LIKE '%$search%' OR l.mobile LIKE '%$search%' OR l.email LIKE '%$search%' OR ci.name LIKE '%$search%' OR ar.name LIKE '%$search%')";
        }

        $result = dbQ($sql, "SELECT l.id, l.name, l.mobile, l.email, l.whatsapp_number, l.interest_type, l.property_category, l.bhk,
                                    l.budget_min, l.budget_max, l.state_id, l.city_id, l.area_id, l.source_id, l.priority, l.stage,
                                    l.assigned_to, l.next_followup_at, l.remarks, l.status, l.created_at, l.updated_at,
                                    src.name AS source_name, e.full_name AS assigned_name, creator.full_name AS created_by_name,
                                    st.name AS state_name, ci.name AS city_name, ar.name AS area_name
                             FROM tbl_lead l
                             LEFT JOIN tbl_lead_source src ON src.id = l.source_id
                             LEFT JOIN tbl_employee e ON e.id = l.assigned_to
                             LEFT JOIN tbl_employee creator ON creator.id = l.created_by
                             LEFT JOIN tbl_state st ON st.id = l.state_id
                             LEFT JOIN tbl_city ci ON ci.id = l.city_id
                             LEFT JOIN tbl_area ar ON ar.id = l.area_id
                             WHERE $where
                             ORDER BY l.created_at DESC, l.id DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'       => 'success',
                'data'         => $rows,
                'total'        => count($rows),
                'can_add'      => $permission['can_add'],
                'can_edit'     => $permission['can_edit'],
                'can_delete'   => $permission['can_delete'],
                'can_view_all' => $permission['can_view'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load leads'];
        }
        break;

    // ── DELETE (soft) / UPDATE STAGE ──────────────────────────────────────────
    case 4:
    case 6:
        $stage = isset($postData['stage']) ? intval($postData['stage']) : 0;

        if ($id <= 0)                                 { $code = 400; $response = ['status' => 'error', 'message' => 'Lead ID is required'];                        break; }
        if ($type == 4 && !$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete leads']; break; }
        if ($type == 6 && !$permission['can_edit'])   { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit leads'];   break; }
        if ($type == 6 && ($stage < 1 || $stage > 6)) { $code = 400; $response = ['status' => 'error', 'message' => 'Select a valid stage'];                       break; }

        // Lead must be of own team
        $team       = implode(',', employeeHierarchyIds($sql, $company_id, $employee_id));
        $teamResult = dbQ($sql, "SELECT id FROM tbl_lead WHERE id = $id AND company_id = $company_id AND assigned_to IN ($team) AND is_deleted IN (0, 1) LIMIT 1");
        if (!$teamResult || mysqli_num_rows($teamResult) == 0) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Lead is outside your reporting team'];
            break;
        }

        if ($type == 4) {
            $query = "UPDATE tbl_lead SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";
        } else {
            $query = "UPDATE tbl_lead SET stage = $stage, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";
        }

        if (dbQ($sql, $query)) {
            $response = ['status' => 'success', 'message' => $type == 4 ? 'Lead deleted' : 'Lead stage updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => $type == 4 ? 'Unable to delete lead' : 'Unable to update lead stage'];
        }
        break;

    // ── TEAM EMPLOYEE LIST ────────────────────────────────────────────────────
    case 5:
        $response = ['status' => 'success', 'data' => employeeHierarchyList($sql, $company_id, $employee_id)];
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('lead', "Invalid request type: $type");
}

sendResponse('lead', $response, $code);
?>
