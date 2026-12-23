<?php
// v1_api/todo.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('todo', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('todo', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('todo', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type        = isset($postData['type'])        ? intval($postData['type'])        : 0;
$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;
$id          = isset($postData['id'])          ? intval($postData['id'])          : 0;
$title       = isset($postData['title'])       ? trim($postData['title'])         : '';
$notes       = isset($postData['notes'])       ? trim($postData['notes'])         : '';
$due_at      = isset($postData['due_at'])      ? trim(str_replace('T', ' ', $postData['due_at']))      : '';
$reminder_at = isset($postData['reminder_at']) ? trim(str_replace('T', ' ', $postData['reminder_at'])) : '';
$todo_status = isset($postData['todo_status']) ? intval($postData['todo_status']) : 0;   // 1 = pending, 2 = completed, 3 = cancelled

if ($company_id <= 0)  { sendResponse('todo', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('todo', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('todo', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'todos');

// Old record for update, delete and status change
$oldData = null;
if ($id > 0 && in_array($type, [2, 4, 5])) {
    $checkResult = dbQ($sql, "SELECT employee_id, created_by FROM tbl_todo WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
    $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 1 && !$permission['can_add']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add todos']; break; }
        if ($type == 2 && $id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'Todo ID is required'];                    break; }
        if ($type == 2 && !$oldData)               { $code = 404; $response = ['status' => 'error', 'message' => 'Todo not found'];                         break; }
        if ($type == 2 && !$permission['can_edit'] && $oldData['created_by'] != $employee_id) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the todo creator or an authorized manager can edit it'];
            break;
        }
        if ($title === '')           { $code = 400; $response = ['status' => 'error', 'message' => 'Todo title is required'];                   break; }
        if (mb_strlen($title) > 200) { $code = 400; $response = ['status' => 'error', 'message' => 'Todo title can be maximum 200 characters']; break; }
        if ($due_at !== '' && !isValidDateTime($due_at))           { $code = 400; $response = ['status' => 'error', 'message' => 'Due date is not valid'];      break; }
        if ($reminder_at !== '' && !isValidDateTime($reminder_at)) { $code = 400; $response = ['status' => 'error', 'message' => 'Reminder date is not valid']; break; }

        $title          = mysqli_real_escape_string($sql, $title);
        $notes          = mysqli_real_escape_string($sql, $notes);
        $due_value      = $due_at === ''      ? 'NULL' : "'" . mysqli_real_escape_string($sql, $due_at) . "'";
        $reminder_value = $reminder_at === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $reminder_at) . "'";

        if ($type == 1) {
            $query = "INSERT INTO tbl_todo
                        (company_id, employee_id, title, notes, due_at, reminder_at,
                         todo_status, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $employee_id, '$title', '$notes', $due_value, $reminder_value,
                         1, 1, $employee_id, 1)";

            if (dbQ($sql, $query)) {
                $response = ['status' => 'success', 'message' => 'Todo added', 'data' => ['id' => mysqli_insert_id($sql)]];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to save todo'];
            }
            break;
        }

        $query = "UPDATE tbl_todo
                  SET title       = '$title',
                      notes       = '$notes',
                      due_at      = $due_value,
                      reminder_at = $reminder_value,
                      updated_by  = $employee_id
                  WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";

        if (dbQ($sql, $query)) {
            $response = ['status' => 'success', 'message' => 'Todo updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update todo'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $scope              = isset($postData['scope'])              ? trim($postData['scope'])                : 'mine';
        $filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : 0;

        if ($scope !== 'mine' && $scope !== 'all') { $code = 400; $response = ['status' => 'error', 'message' => 'Unknown todo list scope']; break; }

        // mine = only own todos, all = own + team todos
        $where = "t.company_id = $company_id AND t.is_deleted IN (0, 1)";
        if ($scope === 'mine') {
            $where .= " AND t.employee_id = $employee_id";
        } else {
            $where .= " AND " . employeeHierarchySql($sql, $company_id, $employee_id, 't.employee_id', $filter_employee_id);
        }

        $result = dbQ($sql, "SELECT t.*, e.full_name AS employee_name, c.full_name AS creator_name
                             FROM tbl_todo t
                             JOIN tbl_employee e ON e.id = t.employee_id
                             LEFT JOIN tbl_employee c ON c.id = t.created_by
                             WHERE $where
                             ORDER BY (t.todo_status = 1) DESC, t.due_at, t.created_at DESC");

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
            $response = ['status' => 'error', 'message' => 'Unable to load todos'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)  { $code = 400; $response = ['status' => 'error', 'message' => 'Todo ID is required']; break; }
        if (!$oldData) { $code = 404; $response = ['status' => 'error', 'message' => 'Todo not found'];      break; }

        if (!in_array($oldData['created_by'], employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Todo is outside your reporting team'];
            break;
        }
        if (!$permission['can_delete'] && $oldData['created_by'] != $employee_id) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the todo creator or an authorized manager can delete it'];
            break;
        }

        if (dbQ($sql, "UPDATE tbl_todo SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)")) {
            $response = ['status' => 'success', 'message' => 'Todo deleted'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete todo'];
        }
        break;

    // ── CHANGE STATUS ─────────────────────────────────────────────────────────
    case 5:
        if ($id <= 0)                              { $code = 400; $response = ['status' => 'error', 'message' => 'Todo ID is required'];                               break; }
        if ($todo_status < 1 || $todo_status > 3)  { $code = 400; $response = ['status' => 'error', 'message' => 'Status must be pending, completed, or cancelled']; break; }
        if (!$oldData)                             { $code = 404; $response = ['status' => 'error', 'message' => 'Todo not found'];                                    break; }

        if (!in_array($oldData['employee_id'], employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Todo is outside your reporting team'];
            break;
        }
        if ($oldData['employee_id'] != $employee_id && !$permission['can_edit']) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the assigned employee can change this todo status'];
            break;
        }

        if (dbQ($sql, "UPDATE tbl_todo SET todo_status = $todo_status, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)")) {
            $response = ['status' => 'success', 'message' => 'Todo status updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update todo status'];
        }
        break;

    // ── TEAM EMPLOYEE LIST ────────────────────────────────────────────────────
    case 6:
        $response = ['status' => 'success', 'data' => employeeHierarchyList($sql, $company_id, $employee_id)];
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('todo', "Invalid request type: $type");
}

sendResponse('todo', $response, $code);
?>
