<?php
// v1_api/attendance.php
require_once 'dbconnection.php';
require_once 'employee_hierarchy.php';

mysqli_query($sql, "SET time_zone = '+05:30'");

// FormData (with image) → $_POST, otherwise JSON
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('attendance', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('attendance', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('attendance', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type               = isset($postData['type'])               ? intval($postData['type'])               : 0;
$company_id         = isset($postData['company_id'])         ? intval($postData['company_id'])         : 0;
$employee_id        = isset($postData['employee_id'])        ? intval($postData['employee_id'])        : 0;
$target_employee_id = isset($postData['target_employee_id']) ? intval($postData['target_employee_id']) : 0;
$filter_employee_id = isset($postData['filter_employee_id']) ? intval($postData['filter_employee_id']) : $target_employee_id;
$start_date         = isset($postData['start_date'])         ? trim($postData['start_date'])           : '';
$end_date           = isset($postData['end_date'])           ? trim($postData['end_date'])             : '';
$action             = isset($postData['action'])             ? trim($postData['action'])               : '';
$lat                = isset($postData['lat'])                ? trim($postData['lat'])                  : '';
$lng                = isset($postData['lng'])                ? trim($postData['lng'])                  : '';

if ($company_id <= 0)  { sendResponse('attendance', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('attendance', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('attendance', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'attendance');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ATTENDANCE STEP (check in, lunch, check out) ──────────────────────────
    case 1:
        $steps = ['check_in', 'lunch1_start', 'lunch1_stop', 'lunch2_start', 'lunch2_stop', 'check_out'];

        if ($target_employee_id <= 0) {
            $target_employee_id = $employee_id;
        }

        if ($action === '')              { $code = 400; $response = ['status' => 'error', 'message' => 'Attendance action is required']; break; }
        if (!in_array($action, $steps))  { $code = 400; $response = ['status' => 'error', 'message' => 'Unknown attendance action'];     break; }

        if ($target_employee_id != $employee_id && !$permission['can_edit']) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'You do not have permission to change another employee attendance'];
            break;
        }
        if (!in_array($target_employee_id, employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Employee is outside your reporting team'];
            break;
        }

        if ($lat === '' && $lng !== '')  { $code = 400; $response = ['status' => 'error', 'message' => 'Latitude is required'];  break; }
        if ($lat !== '' && $lng === '')  { $code = 400; $response = ['status' => 'error', 'message' => 'Longitude is required']; break; }
        if ($lat !== '' && (!is_numeric($lat) || abs($lat) > 90))  { $code = 400; $response = ['status' => 'error', 'message' => 'Latitude is not valid'];  break; }
        if ($lng !== '' && (!is_numeric($lng) || abs($lng) > 180)) { $code = 400; $response = ['status' => 'error', 'message' => 'Longitude is not valid']; break; }

        // Today record of employee
        $result = dbQ($sql, "SELECT * FROM tbl_attendance
                             WHERE company_id = $company_id AND employee_id = $target_employee_id AND work_date = '$date' AND is_deleted IN (0, 1)
                             LIMIT 1");
        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to read current attendance'];
            break;
        }
        $record = mysqli_fetch_assoc($result);

        // Check steps are in proper order
        $step_error = '';
        if (!empty($record[$action . '_at'])) {
            $step_error = 'This attendance step is already recorded';
        } elseif ($action === 'check_in' && $record) {
            $step_error = 'Today’s check in is already recorded';
        } elseif ($action !== 'check_in' && empty($record['check_in_at'])) {
            $step_error = 'Check in before recording another attendance step';
        } elseif (!empty($record['check_out_at'])) {
            $step_error = 'Attendance is already checked out for today';
        } elseif ($action === 'lunch1_stop' && empty($record['lunch1_start_at'])) {
            $step_error = 'Start lunch break 1 first';
        } elseif ($action === 'lunch2_start' && (empty($record['lunch1_start_at']) || empty($record['lunch1_stop_at']))) {
            $step_error = 'Finish lunch break 1 first';
        } elseif ($action === 'lunch2_stop' && empty($record['lunch2_start_at'])) {
            $step_error = 'Start lunch break 2 first';
        } elseif ($action === 'check_out' && !empty($record['lunch1_start_at']) && empty($record['lunch1_stop_at'])) {
            $step_error = 'Finish the active lunch break before check out';
        } elseif ($action === 'check_out' && !empty($record['lunch2_start_at']) && empty($record['lunch2_stop_at'])) {
            $step_error = 'Finish the active lunch break before check out';
        }

        if ($step_error != '') {
            $code     = 409;
            $response = ['status' => 'error', 'message' => $step_error];
            break;
        }

        // Upload image (optional)
        $image_name = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = uploadImage($_FILES['image'], 'attendance', 'att' . $target_employee_id, 'image');
            if (!$upload['ok']) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => $upload['error']];
                break;
            }
            $image_name = $upload['name'];
        }

        $lat_value   = $lat === ''        ? 'NULL' : floatval($lat);
        $lng_value   = $lng === ''        ? 'NULL' : floatval($lng);
        $image_value = $image_name === '' ? 'NULL' : "'$image_name'";

        if ($action === 'check_in') {
            $query = "INSERT INTO tbl_attendance
                        (company_id, employee_id, work_date, check_in_at, check_in_lat, check_in_lng, check_in_image, created_by)
                      VALUES
                        ($company_id, $target_employee_id, '$date', NOW(), $lat_value, $lng_value, $image_value, $employee_id)";
        } else {
            // Column names are same as action name: lunch1_start_at, lunch1_start_lat ...
            $record_id = (int)$record['id'];

            $query = "UPDATE tbl_attendance
                      SET {$action}_at    = NOW(),
                          {$action}_lat   = $lat_value,
                          {$action}_lng   = $lng_value,
                          {$action}_image = $image_value,
                          updated_by      = $employee_id
                      WHERE id = $record_id
                        AND company_id = $company_id
                        AND employee_id = $target_employee_id
                        AND is_deleted IN (0, 1)";
        }

        if (!dbQ($sql, $query)) {
            deleteImage('attendance', $image_name);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save attendance step'];
            break;
        }

        $result = dbQ($sql, "SELECT a.*, e.full_name, e.designation
                             FROM tbl_attendance a
                             JOIN tbl_employee e ON e.id = a.employee_id
                             WHERE a.company_id = $company_id
                               AND a.employee_id = $target_employee_id
                               AND a.work_date = '$date'
                               AND a.is_deleted IN (0, 1)
                             LIMIT 1");

        logMessage('attendance', "Attendance step '$action' recorded for employee $target_employee_id", 'INFO');
        $response = [
            'status'  => 'success',
            'message' => 'Attendance step recorded',
            'data'    => mysqli_fetch_assoc($result),
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        if ($start_date === '')         { $code = 400; $response = ['status' => 'error', 'message' => 'Start date is required'];               break; }
        if ($end_date === '')           { $code = 400; $response = ['status' => 'error', 'message' => 'End date is required'];                 break; }
        if (!isValidDate($start_date))  { $code = 400; $response = ['status' => 'error', 'message' => 'Start date is not valid'];              break; }
        if (!isValidDate($end_date))    { $code = 400; $response = ['status' => 'error', 'message' => 'End date is not valid'];                break; }
        if ($start_date > $end_date)    { $code = 400; $response = ['status' => 'error', 'message' => 'End date must be after start date'];    break; }

        if ($filter_employee_id > 0 && !in_array($filter_employee_id, employeeHierarchyIds($sql, $company_id, $employee_id))) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Employee is outside your reporting team'];
            break;
        }

        $team_where = employeeHierarchySql($sql, $company_id, $employee_id, 'a.employee_id', $filter_employee_id);

        $result = dbQ($sql, "SELECT a.*, e.full_name, e.designation
                             FROM tbl_attendance a
                             JOIN tbl_employee e ON e.id = a.employee_id
                             WHERE a.company_id = $company_id
                               AND a.work_date BETWEEN '$start_date' AND '$end_date'
                               AND a.is_deleted IN (0, 1)
                               AND $team_where
                             ORDER BY a.work_date DESC, e.full_name");

        if ($result) {
            $image_fields = ['check_in_image', 'lunch1_start_image', 'lunch1_stop_image', 'lunch2_start_image', 'lunch2_stop_image', 'check_out_image'];

            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                foreach ($image_fields as $field) {
                    $row[$field . '_url'] = apiUploadUrl('attendance', $row[$field] ?? '');
                }
                $rows[] = $row;
            }

            logMessage('attendance', 'Fetched ' . count($rows) . ' attendance records', 'INFO');
            $response = [
                'status'     => 'success',
                'data'       => $rows,
                'total'      => count($rows),
                'can_manage' => $permission['can_edit'],
                'employees'  => employeeHierarchyList($sql, $company_id, $employee_id),
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch attendance'];
        }
        break;

    // ── EMPLOYEE LIST ─────────────────────────────────────────────────────────
    case 5:
        if (!$permission['can_view']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to view company attendance']; break; }

        $employees = employeeHierarchyList($sql, $company_id, $employee_id);
        $response  = [
            'status'     => 'success',
            'data'       => $employees,
            'can_manage' => $permission['can_edit'],
            'employees'  => $employees,
        ];
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('attendance', "Invalid request type: $type");
}

sendResponse('attendance', $response, $code);
?>
