<?php
// v1_api/task.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

// Run SELECT query and return all rows. Return false when query has error
function taskRows($sql, $query) {
    $result = dbQ($sql, $query);
    if (!$result) {
        return false;
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Upload all attachments of task. Return error message, or '' when all are saved
function taskSaveFiles($sql, $files, $company_id, $task_id, $employee_id) {
    $uploaded = [];
    $error    = '';

    foreach ($files as $file) {
        $upload = uploadImage($file, 'tasks', 'task' . $task_id . '_emp' . $employee_id, 'pdf_image');
        if (!$upload['ok']) {
            $error = 'Attachment: ' . $upload['error'];
            break;
        }
        $uploaded[] = $upload['name'];

        $original_name = mb_substr(str_replace(['<', '>'], '', basename($file['name'])), 0, 180);
        $original_name = mysqli_real_escape_string($sql, $original_name);

        $result = dbQ($sql, "INSERT INTO tbl_task_attachment
                               (company_id, task_id, employee_id, file_name, original_name, mime_type)
                             VALUES
                               ($company_id, $task_id, $employee_id, '{$upload['name']}', '$original_name', '{$upload['mime']}')");
        if (!$result) {
            $error = 'Unable to save task attachment';
            break;
        }
    }

    // One file has error, so remove other files also
    if ($error != '') {
        foreach ($uploaded as $file_name) {
            deleteImage('tasks', $file_name);
        }
    }
    return $error;
}

checkPostSize('task');

// FormData (with attachments) → $_POST, otherwise JSON
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('task', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('task', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('task', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type        = isset($postData['type'])        ? intval($postData['type'])        : 0;
$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;
$id          = isset($postData['id'])          ? intval($postData['id'])          : 0;
$title       = isset($postData['title'])       ? trim($postData['title'])         : '';
$description = isset($postData['description']) ? trim($postData['description'])   : '';
$task_type   = isset($postData['task_type'])   ? trim($postData['task_type'])     : '';
$assigned_to = isset($postData['assigned_to']) ? intval($postData['assigned_to']) : 0;
$site_id     = isset($postData['site_id'])     ? intval($postData['site_id'])     : 0;
$priority    = isset($postData['priority'])    ? intval($postData['priority'])    : 2;
$due_at      = isset($postData['due_at'])      ? trim(str_replace('T', ' ', $postData['due_at'])) : '';
$body        = isset($postData['body'])        ? trim($postData['body'])          : '';
$task_status = isset($postData['task_status']) ? intval($postData['task_status']) : 0;   // 1 = open, 2 = in progress, 3 = completed, 4 = cancelled

if ($company_id <= 0)  { sendResponse('task', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('task', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('task', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission  = getPermission($sql, $employee, 'tasks');
$attachments = getUploadFiles('attachments');

// Old record for update, delete, reply and status change
$oldData = null;
if ($id > 0 && in_array($type, [2, 4, 7, 8])) {
    $checkResult = dbQ($sql, "SELECT assigned_to, created_by, task_status FROM tbl_task WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1) LIMIT 1");
    $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 1 && !$permission['can_add'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add tasks'];         break; }
        if ($type == 2 && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit task details']; break; }
        if ($type == 2 && $id <= 0)         { $code = 400; $response = ['status' => 'error', 'message' => 'Task ID is required'];                break; }
        if ($title === '')                  { $code = 400; $response = ['status' => 'error', 'message' => 'Title is required'];                  break; }
        if (mb_strlen($title) > 200)        { $code = 400; $response = ['status' => 'error', 'message' => 'Title can be maximum 200 characters']; break; }
        if ($assigned_to <= 0)              { $code = 400; $response = ['status' => 'error', 'message' => 'Assigned employee is required'];      break; }
        if ($priority < 1 || $priority > 3) { $code = 400; $response = ['status' => 'error', 'message' => 'Priority is not valid'];              break; }
        if ($due_at === '')                 { $code = 400; $response = ['status' => 'error', 'message' => 'Due date and time is required'];      break; }
        if (strlen($due_at) < 16 || !isValidDateTime($due_at)) { $code = 400; $response = ['status' => 'error', 'message' => 'Due date and time is not valid']; break; }
        if (count($attachments) > 10)       { $code = 400; $response = ['status' => 'error', 'message' => 'You can attach up to 10 files'];      break; }

        // Team list has only active employees of this company
        if (!in_array($assigned_to, employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Assigned employee is outside your reporting team'];
            break;
        }

        if ($site_id > 0) {
            $siteResult = dbQ($sql, "SELECT id FROM tbl_site WHERE id = $site_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
            if (!$siteResult || mysqli_num_rows($siteResult) == 0) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'Choose an active site from this company'];
                break;
            }
        }

        if ($type == 2 && !$oldData) { $code = 404; $response = ['status' => 'error', 'message' => 'Task not found']; break; }
        if ($type == 2 && $oldData['created_by'] != $employee_id) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the task creator can edit task details'];
            break;
        }

        $title       = mysqli_real_escape_string($sql, $title);
        $description = mysqli_real_escape_string($sql, $description);
        $due_at      = mysqli_real_escape_string($sql, $due_at);
        $type_value  = $task_type === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $task_type) . "'";
        $site_value  = $site_id > 0      ? $site_id : 'NULL';

        if ($type == 1) {
            $query = "INSERT INTO tbl_task
                        (company_id, title, description, task_type, assigned_to, site_id,
                         priority, due_at, task_status, status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$title', '$description', $type_value, $assigned_to, $site_value,
                         $priority, '$due_at', 1, 1, $employee_id, 1)";
        } else {
            $query = "UPDATE tbl_task
                      SET title       = '$title',
                          description = '$description',
                          task_type   = $type_value,
                          assigned_to = $assigned_to,
                          site_id     = $site_value,
                          priority    = $priority,
                          due_at      = '$due_at',
                          updated_by  = $employee_id
                      WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";
        }

        mysqli_begin_transaction($sql);

        if (!dbQ($sql, $query)) {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => $type == 1 ? 'Unable to create task' : 'Unable to update task'];
            break;
        }

        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }

        $file_error = taskSaveFiles($sql, $attachments, $company_id, $id, $employee_id);
        if ($file_error != '') {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => $file_error];
            break;
        }

        mysqli_commit($sql);
        $response = [
            'status'  => 'success',
            'message' => $type == 1 ? 'Task added' : 'Task updated',
            'data'    => ['id' => $id],
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $scope              = isset($postData['scope'])              ? trim($postData['scope'])                : 'mine';
        $filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : 0;

        if (!in_array($scope, ['work', 'mine', 'all'])) { $code = 400; $response = ['status' => 'error', 'message' => 'Unknown task list scope']; break; }

        $where = "t.company_id = $company_id AND t.is_deleted IN (0, 1)";

        if ($scope === 'work') {
            // Tasks given to me
            $where .= " AND t.assigned_to = $employee_id";
        } elseif ($scope === 'mine') {
            // Tasks created by me
            $where .= " AND t.created_by = $employee_id";
        } else {
            // All tasks of my team
            $team_ids = employeeHierarchyIds($sql, $company_id, $employee_id);
            if ($filter_employee_id > 0 && !in_array($filter_employee_id, $team_ids)) {
                $code     = 403;
                $response = ['status' => 'error', 'message' => 'Employee is outside your reporting team'];
                break;
            }
            $ids    = $filter_employee_id > 0 ? $filter_employee_id : implode(',', $team_ids);
            $where .= " AND (t.assigned_to IN ($ids) OR t.created_by IN ($ids))";
        }

        $rows = taskRows($sql, "SELECT t.*, a.full_name AS assignee_name, c.full_name AS creator_name, s.name AS site_name
                                FROM tbl_task t
                                JOIN tbl_employee a ON a.id = t.assigned_to
                                LEFT JOIN tbl_employee c ON c.id = t.created_by
                                LEFT JOIN tbl_site s ON s.id = t.site_id
                                WHERE $where
                                ORDER BY t.due_at ASC, t.created_at DESC");

        if ($rows !== false) {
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
            $response = ['status' => 'error', 'message' => 'Unable to load tasks'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)  { $code = 400; $response = ['status' => 'error', 'message' => 'Task ID is required']; break; }
        if (!$oldData) { $code = 404; $response = ['status' => 'error', 'message' => 'Task not found'];      break; }
        if (!$permission['can_delete'] && $oldData['created_by'] != $employee_id) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Only the task creator or an authorized manager can delete it'];
            break;
        }

        if (dbQ($sql, "UPDATE tbl_task SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)")) {
            $response = ['status' => 'success', 'message' => 'Task deleted'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete task'];
        }
        break;

    // ── FORM DROPDOWN (employees and sites) ───────────────────────────────────
    case 5:
        $employees = employeeHierarchyList($sql, $company_id, $employee_id);
        $sites     = taskRows($sql, "SELECT id, name FROM tbl_site WHERE company_id = $company_id AND status = 1 AND is_deleted = 1 ORDER BY name");

        if ($sites !== false) {
            $response = [
                'status'       => 'success',
                'data'         => ['employees' => $employees, 'sites' => $sites],
                'can_add'      => $permission['can_add'],
                'can_view_all' => $permission['can_view'],
                'employees'    => $employees,
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load task form data'];
        }
        break;

    // ── SINGLE TASK (comments, attachments, history) ──────────────────────────
    case 6:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Task ID is required']; break; }

        $result = dbQ($sql, "SELECT t.*, a.full_name AS assignee_name, c.full_name AS creator_name, s.name AS site_name
                             FROM tbl_task t
                             JOIN tbl_employee a ON a.id = t.assigned_to
                             LEFT JOIN tbl_employee c ON c.id = t.created_by
                             LEFT JOIN tbl_site s ON s.id = t.site_id
                             WHERE t.id = $id AND t.company_id = $company_id AND t.is_deleted IN (0, 1)
                             LIMIT 1");
        $task = $result ? mysqli_fetch_assoc($result) : null;
        if (!$task) { $code = 404; $response = ['status' => 'error', 'message' => 'Task not found']; break; }

        $team_ids = employeeHierarchyIds($sql, $company_id, $employee_id);
        if (!in_array($task['assigned_to'], $team_ids) && !in_array($task['created_by'], $team_ids)) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Task is outside your reporting team'];
            break;
        }

        $is_assignee = $task['assigned_to'] == $employee_id;
        $is_creator  = $task['created_by'] == $employee_id;
        if (!$is_assignee && !$is_creator && !$permission['can_view']) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'You do not have permission to view this task'];
            break;
        }

        $comments = taskRows($sql, "SELECT c.id, c.body, c.created_at, c.employee_id, e.full_name
                                    FROM tbl_task_comment c
                                    JOIN tbl_employee e ON e.id = c.employee_id
                                    WHERE c.company_id = $company_id AND c.task_id = $id AND c.is_deleted IN (0, 1)
                                    ORDER BY c.created_at ASC");

        $files = taskRows($sql, "SELECT id, file_name, original_name, mime_type, employee_id, created_at
                                 FROM tbl_task_attachment
                                 WHERE company_id = $company_id AND task_id = $id AND is_deleted IN (0, 1)
                                 ORDER BY id");
        $file_list = [];
        if ($files) {
            foreach ($files as $file) {
                $file['file_url'] = apiUploadUrl('tasks', $file['file_name']);
                $file_list[] = $file;
            }
        }

        $history = taskRows($sql, "SELECT h.old_status, h.new_status, h.created_at, e.full_name
                                   FROM tbl_task_status_history h
                                   JOIN tbl_employee e ON e.id = h.employee_id
                                   WHERE h.company_id = $company_id AND h.task_id = $id
                                   ORDER BY h.created_at ASC");

        $response = [
            'status' => 'success',
            'data'   => [
                'task'        => $task,
                'comments'    => $comments ? $comments : [],
                'attachments' => $file_list,
                'history'     => $history ? $history : [],
                'can_manage'  => $is_assignee,
                'is_creator'  => $is_creator,
            ],
        ];
        break;

    // ── REPLY ─────────────────────────────────────────────────────────────────
    case 7:
        if ($id <= 0)                 { $code = 400; $response = ['status' => 'error', 'message' => 'Task ID is required'];                     break; }
        if (!$oldData)                { $code = 404; $response = ['status' => 'error', 'message' => 'Task not found'];                          break; }
        if ($oldData['assigned_to'] != $employee_id) { $code = 403; $response = ['status' => 'error', 'message' => 'Only the assigned employee can reply to this task']; break; }
        if ($body === '')             { $code = 400; $response = ['status' => 'error', 'message' => 'Reply is required'];                       break; }
        if (mb_strlen($body) > 10000) { $code = 400; $response = ['status' => 'error', 'message' => 'Reply can be maximum 10,000 characters']; break; }
        if (count($attachments) > 10) { $code = 400; $response = ['status' => 'error', 'message' => 'You can attach up to 10 files'];           break; }

        $body = mysqli_real_escape_string($sql, $body);

        mysqli_begin_transaction($sql);

        if (!dbQ($sql, "INSERT INTO tbl_task_comment (company_id, task_id, employee_id, body) VALUES ($company_id, $id, $employee_id, '$body')")) {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save task reply'];
            break;
        }

        $file_error = taskSaveFiles($sql, $attachments, $company_id, $id, $employee_id);
        if ($file_error != '') {
            mysqli_rollback($sql);
            $code     = 400;
            $response = ['status' => 'error', 'message' => $file_error];
            break;
        }

        mysqli_commit($sql);
        $response = ['status' => 'success', 'message' => 'Reply added'];
        break;

    // ── CHANGE STATUS ─────────────────────────────────────────────────────────
    case 8:
        if ($id <= 0)                             { $code = 400; $response = ['status' => 'error', 'message' => 'Task ID is required'];                                            break; }
        if ($task_status < 1 || $task_status > 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Status must be Open, In progress, Completed, or Cancelled']; break; }
        if (!$oldData)                            { $code = 404; $response = ['status' => 'error', 'message' => 'Task not found'];                                                 break; }
        if ($oldData['assigned_to'] != $employee_id) { $code = 403; $response = ['status' => 'error', 'message' => 'Only the assigned employee can change task status']; break; }
        if ($oldData['task_status'] == $task_status) { $code = 409; $response = ['status' => 'error', 'message' => 'Task already has that status'];                       break; }

        $old_status = (int)$oldData['task_status'];

        // Open = remove completed time, In progress = start time, Completed = completed time
        $time_clause = '';
        if ($task_status == 1) { $time_clause = ", completed_at = NULL"; }
        if ($task_status == 2) { $time_clause = ", started_at = COALESCE(started_at, NOW())"; }
        if ($task_status == 3) { $time_clause = ", completed_at = NOW()"; }

        $query = "UPDATE tbl_task
                  SET task_status = $task_status,
                      updated_by  = $employee_id
                      $time_clause
                  WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";

        if (dbQ($sql, $query)) {
            dbQ($sql, "INSERT INTO tbl_task_status_history (company_id, task_id, employee_id, old_status, new_status) VALUES ($company_id, $id, $employee_id, $old_status, $task_status)");
            $response = ['status' => 'success', 'message' => 'Task status updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update task status'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('task', "Invalid request type: $type");
}

sendResponse('task', $response, $code);
?>
