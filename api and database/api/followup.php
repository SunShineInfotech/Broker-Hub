<?php
// v1_api/followup.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('followup', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('followup', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('followup', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type          = isset($postData['type'])          ? intval($postData['type'])          : 0;
$company_id    = isset($postData['company_id'])    ? intval($postData['company_id'])    : 0;
$employee_id   = isset($postData['employee_id'])   ? intval($postData['employee_id'])   : 0;
$id            = isset($postData['id'])            ? intval($postData['id'])            : 0;
$lead_id       = isset($postData['lead_id'])       ? intval($postData['lead_id'])       : 0;
$lead_stage    = isset($postData['lead_stage'])    ? intval($postData['lead_stage'])    : 0;   // 1-6, 0 = keep
$stage_sql     = ($lead_stage >= 1 && $lead_stage <= 6) ? ", stage = $lead_stage" : '';
$followup_type = isset($postData['followup_type']) ? intval($postData['followup_type']) : 1;
$scheduled_at  = isset($postData['scheduled_at'])  ? trim(str_replace('T', ' ', $postData['scheduled_at'])) : '';
$assigned_to   = isset($postData['assigned_to'])   ? intval($postData['assigned_to'])   : 0;
$property_id   = isset($postData['property_id'])   ? intval($postData['property_id'])   : 0;
$remarks       = isset($postData['remarks'])       ? trim($postData['remarks'])         : '';
$outcome_note  = isset($postData['outcome_note'])  ? trim($postData['outcome_note'])    : '';
$next_at       = isset($postData['next_at'])       ? trim(str_replace('T', ' ', $postData['next_at'])) : '';

if ($company_id <= 0)  { sendResponse('followup', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('followup', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('followup', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'followups');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 1 && !$permission['can_add'])    { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add follow-ups'];  break; }
        if ($type == 2 && !$permission['can_edit'])   { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit follow-ups']; break; }
        if ($type == 2 && $id <= 0)                   { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up ID is required'];                      break; }
        if ($lead_id <= 0)                            { $code = 400; $response = ['status' => 'error', 'message' => 'Lead is required'];                              break; }
        if ($followup_type < 1 || $followup_type > 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up type is not valid'];                   break; }
        if ($scheduled_at === '')                     { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up date and time is required'];           break; }
        if (!isValidDateTime($scheduled_at))       { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up date and time is not valid'];          break; }

        if ($assigned_to <= 0) {
            $assigned_to = $employee_id;
        }

        $leadResult = dbQ($sql, "SELECT id FROM tbl_lead WHERE id = $lead_id AND company_id = $company_id AND status = 1 AND is_deleted IN (0, 1) LIMIT 1");
        if (!$leadResult || mysqli_num_rows($leadResult) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Lead not found in this company'];
            break;
        }

        $assignedResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $assigned_to AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
        if (!$assignedResult || mysqli_num_rows($assignedResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Assigned employee is not active in this company'];
            break;
        }

        // Property is optional; any property can be linked
        $scheduled_at   = mysqli_real_escape_string($sql, $scheduled_at);
        $remarks        = mysqli_real_escape_string($sql, $remarks);
        $property_value = $property_id > 0 ? $property_id : 'NULL';

        // ---------------------------------------------------------------- ADD
        if ($type == 1) {
            $query = "INSERT INTO tbl_followup
                        (company_id, lead_id, followup_type, scheduled_at, assigned_to,
                         property_id, followup_status, remarks, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $lead_id, $followup_type, '$scheduled_at', $assigned_to,
                         $property_value, 1, '$remarks', 1, $employee_id, 1)";

            if (dbQ($sql, $query)) {
                $new_id = mysqli_insert_id($sql);

                dbQ($sql, "UPDATE tbl_lead SET assigned_to = $assigned_to, next_followup_at = '$scheduled_at'$stage_sql, updated_by = $employee_id WHERE id = $lead_id AND company_id = $company_id");

                $response = ['status' => 'success', 'message' => 'Follow-up scheduled', 'data' => ['id' => $new_id]];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to add follow-up'];
            }
            break;
        }

        // ------------------------------------------------------------- UPDATE
        $checkResult = dbQ($sql, "SELECT id, followup_status FROM tbl_followup WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
        $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
        if (!$oldData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Follow-up not found'];
            break;
        }
        if ($oldData['followup_status'] != 1) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'Completed follow-ups cannot be edited'];
            break;
        }

        $query = "UPDATE tbl_followup
                  SET lead_id       = $lead_id,
                      followup_type = $followup_type,
                      scheduled_at  = '$scheduled_at',
                      assigned_to   = $assigned_to,
                      property_id   = $property_value,
                      remarks       = '$remarks',
                      updated_by    = $employee_id
                  WHERE id = $id AND company_id = $company_id";

        if (dbQ($sql, $query)) {
            dbQ($sql, "UPDATE tbl_lead SET next_followup_at = '$scheduled_at'$stage_sql, updated_by = $employee_id WHERE id = $lead_id AND company_id = $company_id");
            $response = ['status' => 'success', 'message' => 'Follow-up updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update follow-up'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        if (!$permission['can_view']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to view follow-ups']; break; }

        $scope              = isset($postData['scope'])              ? trim($postData['scope'])                : 'mine';
        $filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : 0;
        $from_date          = isset($postData['from_date'])          ? trim($postData['from_date'])            : '';
        $to_date            = isset($postData['to_date'])            ? trim($postData['to_date'])              : '';
        $followup_status    = isset($postData['followup_status'])    ? intval($postData['followup_status'])    : 0;

        if (!in_array($scope, ['mine', 'all', 'today'])) { $code = 400; $response = ['status' => 'error', 'message' => 'Invalid follow-up scope']; break; }

        // all = own + team follow-ups, mine and today = only own
        $selected   = $scope === 'all' ? $filter_employee_id : $employee_id;
        $team_where = employeeHierarchySql($sql, $company_id, $employee_id, 'f.assigned_to', $selected);

        $where = "f.company_id = $company_id AND f.is_deleted IN (0, 1) AND f.status = 1 AND $team_where";
        if ($scope === 'today') {
            $where .= " AND f.followup_status = 1 AND DATE(f.scheduled_at) = CURDATE()";
        } else {
            if (isValidDate($from_date)) { $where .= " AND DATE(f.scheduled_at) >= '$from_date'"; }
            if (isValidDate($to_date))   { $where .= " AND DATE(f.scheduled_at) <= '$to_date'"; }
            if ($followup_status >= 1 && $followup_status <= 3) { $where .= " AND f.followup_status = $followup_status"; }
        }
        if ($lead_id > 0) { $where .= " AND f.lead_id = $lead_id"; }

        $result = dbQ($sql, "SELECT f.id, f.lead_id, f.followup_type, f.scheduled_at, f.assigned_to, f.property_id, f.unit_id,
                                    f.followup_status, f.outcome, f.outcome_note, f.reschedule_at, f.completed_at, f.remarks, f.created_at,
                                    l.name AS lead_name, l.mobile, l.email, l.city_id, l.state_id, l.area_id,
                                    e.full_name AS assigned_name,
                                    prop.title AS property_title, prop.price AS property_price, prop.bhk, prop.carpet_area, prop.listing_type, prop.site_id,
                                    s.name AS site_name, ci.name AS city_name, ar.name AS area_name
                             FROM tbl_followup f
                             JOIN tbl_lead l ON l.id = f.lead_id AND l.company_id = f.company_id AND l.is_deleted IN (0, 1)
                             LEFT JOIN tbl_employee e ON e.id = f.assigned_to
                             LEFT JOIN tbl_property prop ON prop.id = f.property_id
                             LEFT JOIN tbl_site s ON s.id = prop.site_id
                             LEFT JOIN tbl_city ci ON ci.id = COALESCE(prop.city_id, l.city_id)
                             LEFT JOIN tbl_area ar ON ar.id = COALESCE(prop.area_id, l.area_id)
                             WHERE $where
                             ORDER BY (f.followup_status = 1) DESC, f.scheduled_at ASC, f.id DESC");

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
                'employees'    => employeeHierarchyList($sql, $company_id, $employee_id),
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load follow-ups'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)                   { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up ID is required'];                        break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete follow-ups']; break; }

        $result = dbQ($sql, "UPDATE tbl_followup SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete follow-up'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Follow-up not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Follow-up deleted'];
        }
        break;

    // ── COMPLETE and add next follow-up (optional) ────────────────────────────
    case 5:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Follow-up ID is required']; break; }
        if ($next_at !== '' && !isValidDateTime($next_at)) { $code = 400; $response = ['status' => 'error', 'message' => 'Enter a valid next follow-up date and time']; break; }

        $checkResult = dbQ($sql, "SELECT lead_id, assigned_to, followup_type, property_id
                                  FROM tbl_followup
                                  WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) AND followup_status = 1
                                  LIMIT 1");
        $oldData = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
        if (!$oldData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Pending follow-up not found'];
            break;
        }
        if ($oldData['assigned_to'] != $employee_id && !$permission['can_edit']) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the assigned employee or an authorized manager can complete this follow-up'];
            break;
        }

        $old_lead_id  = (int)$oldData['lead_id'];
        $outcome_note = mysqli_real_escape_string($sql, $outcome_note);

        mysqli_begin_transaction($sql);

        $result = dbQ($sql, "UPDATE tbl_followup
                             SET followup_status = 2,
                                 outcome         = 1,
                                 outcome_note    = '$outcome_note',
                                 completed_at    = NOW(),
                                 updated_by      = $employee_id
                             WHERE id = $id AND company_id = $company_id");
        if (!$result) {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to complete follow-up'];
            break;
        }

        if ($next_at !== '') {
            $next_at        = mysqli_real_escape_string($sql, $next_at);
            $old_assigned   = (int)$oldData['assigned_to'];
            $old_type       = (int)$oldData['followup_type'];
            $property_value = (int)$oldData['property_id'] > 0 ? (int)$oldData['property_id'] : 'NULL';

            $result = dbQ($sql, "INSERT INTO tbl_followup
                                   (company_id, lead_id, followup_type, scheduled_at, assigned_to,
                                    property_id, followup_status, remarks, created_by, is_deleted)
                                 VALUES
                                   ($company_id, $old_lead_id, $old_type, '$next_at', $old_assigned,
                                    $property_value, 1, '$outcome_note', $employee_id, 1)");
            if (!$result) {
                mysqli_rollback($sql);
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to schedule the next follow-up'];
                break;
            }
            $new_id = mysqli_insert_id($sql);

            dbQ($sql, "UPDATE tbl_followup SET next_followup_id = $new_id WHERE id = $id AND company_id = $company_id");
            dbQ($sql, "UPDATE tbl_lead SET next_followup_at = '$next_at', updated_by = $employee_id WHERE id = $old_lead_id AND company_id = $company_id");
        } else {
            dbQ($sql, "UPDATE tbl_lead SET next_followup_at = NULL, updated_by = $employee_id WHERE id = $old_lead_id AND company_id = $company_id");
        }

        mysqli_commit($sql);
        $response = ['status' => 'success', 'message' => 'Follow-up completed'];
        break;

    // ── FORM DROPDOWN (own leads and team employees) ──────────────────────────
    case 6:
        $result = dbQ($sql, "SELECT id, name, mobile, city_id, state_id, area_id, interest_type, stage, budget_min, budget_max
                             FROM tbl_lead
                             WHERE company_id = $company_id AND assigned_to = $employee_id AND is_deleted IN (0, 1) AND status = 1
                             ORDER BY name");

        if ($result) {
            $leads = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $leads[] = $row;
            }
            $response = [
                'status' => 'success',
                'data'   => ['leads' => $leads, 'employees' => employeeHierarchyList($sql, $company_id, $employee_id)],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load assigned leads'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('followup', "Invalid request type: $type");
}

sendResponse('followup', $response, $code);
?>
