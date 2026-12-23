<?php
// v1_api/notice.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('notice', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('notice', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('notice', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type         = isset($postData['type'])         ? intval($postData['type'])        : 0;
$company_id   = isset($postData['company_id'])   ? intval($postData['company_id'])  : 0;
$employee_id  = isset($postData['employee_id'])  ? intval($postData['employee_id']) : 0;
$id           = isset($postData['id'])           ? intval($postData['id'])          : 0;
$title        = isset($postData['title'])        ? trim($postData['title'])         : '';
$message      = isset($postData['message'])      ? trim($postData['message'])       : '';
$audience     = isset($postData['audience'])     ? intval($postData['audience'])    : 1;   // 1 = all, 2 = managers, 3 = selected employees
$priority     = isset($postData['priority'])     ? intval($postData['priority'])    : 1;
$publish_date = isset($postData['publish_date']) ? trim($postData['publish_date'])  : $date;
$expiry_date  = isset($postData['expiry_date'])  ? trim($postData['expiry_date'])   : '';
$is_pinned    = !empty($postData['is_pinned'])   ? 1                                : 0;
$status       = isset($postData['status'])       ? intval($postData['status'])      : 1;
$employee_ids = isset($postData['employee_ids']) ? $postData['employee_ids']        : [];

if ($company_id <= 0)  { sendResponse('notice', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('notice', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('notice', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'notices');
$is_manager = (int)($employee['level'] ?? 99) <= 2;

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 1 && !$permission['can_add'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add notices'];  break; }
        if ($type == 2 && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit notices']; break; }
        if ($type == 2 && $id <= 0)         { $code = 400; $response = ['status' => 'error', 'message' => 'Notice ID is required'];               break; }
        if ($title === '')                  { $code = 400; $response = ['status' => 'error', 'message' => 'Title is required'];                   break; }
        if (mb_strlen($title) > 200)        { $code = 400; $response = ['status' => 'error', 'message' => 'Title can be maximum 200 characters']; break; }
        if ($message === '')                { $code = 400; $response = ['status' => 'error', 'message' => 'Message is required'];                 break; }
        if ($audience < 1 || $audience > 3) { $code = 400; $response = ['status' => 'error', 'message' => 'Audience is not valid'];               break; }
        if ($priority < 1 || $priority > 3) { $code = 400; $response = ['status' => 'error', 'message' => 'Priority is not valid'];               break; }
        if ($status != 1 && $status != 2)   { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                 break; }
        if ($publish_date === '')           { $code = 400; $response = ['status' => 'error', 'message' => 'Publish date is required'];            break; }
        if (!isValidDate($publish_date))    { $code = 400; $response = ['status' => 'error', 'message' => 'Publish date is not valid'];           break; }
        if ($expiry_date !== '' && !isValidDate($expiry_date))   { $code = 400; $response = ['status' => 'error', 'message' => 'Expiry date is not valid'];             break; }
        if ($expiry_date !== '' && $expiry_date < $publish_date) { $code = 400; $response = ['status' => 'error', 'message' => 'Expiry date must be after publish date']; break; }
        if (!is_array($employee_ids))       { $code = 400; $response = ['status' => 'error', 'message' => 'Selected employees must be a list'];   break; }

        // Remove empty and duplicate employee IDs
        $selected_ids = [];
        foreach ($employee_ids as $selected_id) {
            $selected_id = intval($selected_id);
            if ($selected_id > 0 && !in_array($selected_id, $selected_ids)) {
                $selected_ids[] = $selected_id;
            }
        }

        if ($audience == 3 && empty($selected_ids)) { $code = 400; $response = ['status' => 'error', 'message' => 'Select at least one employee for this audience']; break; }

        if (!empty($selected_ids)) {
            $ids_list    = implode(',', $selected_ids);
            $checkResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id IN ($ids_list) AND company_id = $company_id AND status = 1 AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) != count($selected_ids)) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'Audience contains an employee outside this company'];
                break;
            }
        }

        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_notice WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Notice not found'];
                break;
            }
        }

        $title        = mysqli_real_escape_string($sql, $title);
        $message      = mysqli_real_escape_string($sql, $message);
        $expiry_value = $expiry_date === '' ? 'NULL' : "'$expiry_date'";

        if ($type == 1) {
            $query = "INSERT INTO tbl_notice
                        (company_id, title, message, audience, priority,
                         publish_date, expiry_date, is_pinned, status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$title', '$message', $audience, $priority,
                         '$publish_date', $expiry_value, $is_pinned, $status, $employee_id, 1)";
        } else {
            $query = "UPDATE tbl_notice
                      SET title        = '$title',
                          message      = '$message',
                          audience     = $audience,
                          priority     = $priority,
                          publish_date = '$publish_date',
                          expiry_date  = $expiry_value,
                          is_pinned    = $is_pinned,
                          status       = $status,
                          updated_by   = $employee_id
                      WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";
        }

        mysqli_begin_transaction($sql);

        if (!dbQ($sql, $query)) {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => $type == 1 ? 'Unable to create notice' : 'Unable to update notice'];
            break;
        }

        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }

        // Replace selected employees
        $ok = dbQ($sql, "DELETE FROM tbl_notice_audience WHERE notice_id = $id");
        if ($audience == 3) {
            foreach ($selected_ids as $selected_id) {
                if ($ok) {
                    $ok = dbQ($sql, "INSERT INTO tbl_notice_audience (notice_id, employee_id) VALUES ($id, $selected_id)");
                }
            }
        }

        if ($ok) {
            mysqli_commit($sql);
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'Notice created' : 'Notice updated',
                'data'    => ['id' => $id],
            ];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save notice audience'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "n.company_id = $company_id AND n.is_deleted IN (0, 1)";

        // Normal employee can see only active notices which are for him
        if (!$permission['can_edit']) {
            $manager_where = $is_manager ? "n.audience = 2" : "1 = 0";

            $where .= " AND n.status = 1
                        AND n.publish_date <= CURDATE()
                        AND (n.expiry_date IS NULL OR n.expiry_date >= CURDATE())
                        AND (n.audience = 1
                             OR ($manager_where)
                             OR (n.audience = 3 AND EXISTS (SELECT 1 FROM tbl_notice_audience na WHERE na.notice_id = n.id AND na.employee_id = $employee_id)))";
        }

        $result = dbQ($sql, "SELECT n.*, e.full_name AS created_by_name
                             FROM tbl_notice n
                             LEFT JOIN tbl_employee e ON e.id = n.created_by
                             WHERE $where
                             ORDER BY n.is_pinned DESC, n.publish_date DESC, n.created_at DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'     => 'success',
                'data'       => $rows,
                'total'      => count($rows),
                'can_add'    => $permission['can_add'],
                'can_edit'   => $permission['can_edit'],
                'can_delete' => $permission['can_delete'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load notices'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)                   { $code = 400; $response = ['status' => 'error', 'message' => 'Notice ID is required'];                        break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete notices']; break; }

        $result = dbQ($sql, "UPDATE tbl_notice SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete notice'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Notice not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Notice deleted'];
        }
        break;

    // ── EMPLOYEE LIST ─────────────────────────────────────────────────────────
    case 5:
        $result = dbQ($sql, "SELECT id, full_name, designation FROM tbl_employee WHERE company_id = $company_id AND status = 1 AND is_deleted = 1 ORDER BY full_name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'   => 'success',
                'data'     => $rows,
                'can_add'  => $permission['can_add'],
                'can_edit' => $permission['can_edit'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load employees'];
        }
        break;

    // ── SINGLE NOTICE FOR EDIT ────────────────────────────────────────────────
    case 6:
        if (!$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to manage notices']; break; }
        if ($id <= 0)                 { $code = 400; $response = ['status' => 'error', 'message' => 'Notice ID is required'];                       break; }

        $result = dbQ($sql, "SELECT * FROM tbl_notice WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
        $notice = $result ? mysqli_fetch_assoc($result) : null;
        if (!$notice) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Notice not found'];
            break;
        }

        $notice['employee_ids'] = [];
        $result = dbQ($sql, "SELECT employee_id FROM tbl_notice_audience WHERE notice_id = $id");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $notice['employee_ids'][] = (int)$row['employee_id'];
            }
        }

        $response = ['status' => 'success', 'data' => $notice];
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('notice', "Invalid request type: $type");
}

sendResponse('notice', $response, $code);
?>
