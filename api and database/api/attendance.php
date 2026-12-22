<?php
require_once __DIR__ . '/dbconnection.php';
require_once __DIR__ . '/employee_hierarchy.php';
mysqli_query($sql, "SET time_zone = '+05:30'");

function attendanceRespond($data, $code = 200) {
    http_response_code($code);
    logResponse('attendance', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}

$post = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('attendance', is_array($post) ? $post : []);
if (!is_array($post)) attendanceRespond(['status' => 'error', 'message' => 'JSON object or multipart form data required'], 400);

$type = (int)($post['type'] ?? 0);
$companyId = filter_var($post['company_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$actorId = filter_var($post['employee_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
if (!$companyId || !$actorId) attendanceRespond(['status' => 'error', 'message' => 'Valid employee and company session required'], 401);

$actorQuery = mysqli_query($sql, "SELECT e.id,e.company_id,e.role_id,e.is_owner FROM tbl_employee e JOIN tbl_company c ON c.id=e.company_id WHERE e.id=$actorId AND e.company_id=$companyId AND e.status=1 AND e.is_deleted=1 AND c.status=1 AND c.is_deleted=1 LIMIT 1");
$actor = $actorQuery ? mysqli_fetch_assoc($actorQuery) : null;
if (!$actor) attendanceRespond(['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
$roleId = (int)$actor['role_id'];
$isOwner = (int)$actor['is_owner'] === 1;
$permissionQuery = mysqli_query($sql, "SELECT can_view,can_edit FROM tbl_role_permission WHERE role_id=$roleId AND module='attendance' LIMIT 1");
$permission = $permissionQuery ? mysqli_fetch_assoc($permissionQuery) : null;
$canView = $isOwner || (int)($permission['can_view'] ?? 0) === 1;
$canEdit = $isOwner || (int)($permission['can_edit'] ?? 0) === 1;

if ($type === 5) {
    if (!$canView) attendanceRespond(['status' => 'error', 'message' => 'You do not have permission to view company attendance'], 403);
    $employees = employeeHierarchyList($sql,$companyId,$actorId);
    
    attendanceRespond(['status' => 'success', 'data' => $employees, 'can_manage' => $canEdit, 'employees'=>employeeHierarchyList($sql,$companyId,$actorId)]);
}

if ($type === 3) {
    $start = trim((string)($post['start_date'] ?? ''));
    $end = trim((string)($post['end_date'] ?? ''));
    $targetId = filter_var($post['target_employee_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    $dateValid = static function ($value) { $date = DateTime::createFromFormat('!Y-m-d', $value); return $date && $date->format('Y-m-d') === $value; };
    if (!$dateValid($start) || !$dateValid($end) || $start > $end) attendanceRespond(['status' => 'error', 'message' => 'Valid start_date and end_date are required'], 400);
    $selected = filter_var($post['filter_employee_id'] ?? $post['target_employee_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0; if ($selected && !in_array($selected, employeeHierarchyIds($sql,$companyId,$actorId), true)) attendanceRespond(['status'=>'error','message'=>'Employee is outside your reporting team'],403); $targetId=$selected;
    if ($targetId) {
        if (!in_array($targetId, employeeHierarchyIds($sql,$companyId,$actorId), true)) attendanceRespond(['status'=>'error','message'=>'Employee is outside your reporting team'],403); $targetQuery = mysqli_query($sql, "SELECT id FROM tbl_employee WHERE id=$targetId AND company_id=$companyId AND status=1 AND is_deleted=1 LIMIT 1");
        if (!$targetQuery || !mysqli_num_rows($targetQuery)) attendanceRespond(['status' => 'error', 'message' => 'Active employee not found in this company'], 404);
    }
    $scope = employeeHierarchySql($sql,$companyId,$actorId,'a.employee_id',$targetId);
    $result = mysqli_query($sql, "SELECT a.*,e.full_name,e.designation FROM tbl_attendance a JOIN tbl_employee e ON e.id=a.employee_id WHERE a.company_id=$companyId AND a.work_date BETWEEN '".mysqli_real_escape_string($sql,$start)."' AND '".mysqli_real_escape_string($sql,$end)."' AND a.is_deleted IN (0,1) AND $scope ORDER BY a.work_date DESC,e.full_name");
    if (!$result) { logError('attendance', mysqli_error($sql)); attendanceRespond(['status' => 'error', 'message' => 'Unable to fetch attendance'], 500); }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { foreach (['check_in_image','lunch1_start_image','lunch1_stop_image','lunch2_start_image','lunch2_stop_image','check_out_image'] as $field) $row[$field . '_url'] = apiUploadUrl('attendance', $row[$field] ?? ''); $rows[] = $row; }
    attendanceRespond(['status' => 'success', 'data' => $rows, 'total' => count($rows), 'can_manage' => $canEdit, 'employees'=>employeeHierarchyList($sql,$companyId,$actorId)]);
}

if ($type !== 1) attendanceRespond(['status' => 'error', 'message' => 'type must be 1 action, 3 list, or 5 employee list'], 400);
$targetId = filter_var($post['target_employee_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$targetId = $targetId ?: $actorId;
if ($targetId !== $actorId && !$canEdit) attendanceRespond(['status' => 'error', 'message' => 'You do not have permission to change another employee attendance'], 403);
if (!in_array($targetId, employeeHierarchyIds($sql,$companyId,$actorId), true)) attendanceRespond(['status'=>'error','message'=>'Employee is outside your reporting team'],403); $targetQuery = mysqli_query($sql, "SELECT id FROM tbl_employee WHERE id=$targetId AND company_id=$companyId AND status=1 AND is_deleted=1 LIMIT 1");
if (!$targetQuery || !mysqli_num_rows($targetQuery)) attendanceRespond(['status' => 'error', 'message' => 'Active employee not found in this company'], 404);

$actions = [
    'check_in' => ['at' => 'check_in_at', 'lat' => 'check_in_lat', 'lng' => 'check_in_lng', 'image' => 'check_in_image'],
    'lunch1_start' => ['at' => 'lunch1_start_at', 'lat' => 'lunch1_start_lat', 'lng' => 'lunch1_start_lng', 'image' => 'lunch1_start_image'],
    'lunch1_stop' => ['at' => 'lunch1_stop_at', 'lat' => 'lunch1_stop_lat', 'lng' => 'lunch1_stop_lng', 'image' => 'lunch1_stop_image'],
    'lunch2_start' => ['at' => 'lunch2_start_at', 'lat' => 'lunch2_start_lat', 'lng' => 'lunch2_start_lng', 'image' => 'lunch2_start_image'],
    'lunch2_stop' => ['at' => 'lunch2_stop_at', 'lat' => 'lunch2_stop_lat', 'lng' => 'lunch2_stop_lng', 'image' => 'lunch2_stop_image'],
    'check_out' => ['at' => 'check_out_at', 'lat' => 'check_out_lat', 'lng' => 'check_out_lng', 'image' => 'check_out_image'],
];
$action = (string)($post['action'] ?? '');
if (!isset($actions[$action])) attendanceRespond(['status' => 'error', 'message' => 'Unknown attendance action'], 400);
$columns = $actions[$action];
$lat = trim((string)($post['lat'] ?? ''));
$lng = trim((string)($post['lng'] ?? ''));
if (($lat === '') !== ($lng === '')) attendanceRespond(['status' => 'error', 'message' => 'Latitude and longitude must be provided together'], 400);
if ($lat !== '' && (!is_numeric($lat) || !is_numeric($lng) || abs((float)$lat) > 90 || abs((float)$lng) > 180)) attendanceRespond(['status' => 'error', 'message' => 'Valid coordinates are required'], 400);

$imageName = null;
$imageFile = $_FILES['image'] ?? null;
if ($imageFile && $imageFile['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($imageFile['error'] !== UPLOAD_ERR_OK || $imageFile['size'] <= 0 || $imageFile['size'] > 5 * 1024 * 1024) attendanceRespond(['status' => 'error', 'message' => 'Attendance image must be 5 MB or smaller'], 400);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($imageFile['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || @getimagesize($imageFile['tmp_name']) === false) attendanceRespond(['status' => 'error', 'message' => 'Attendance image must be a valid JPG, PNG, or WEBP'], 400);
}

$today = date('Y-m-d');
$attendanceQuery = mysqli_query($sql, "SELECT * FROM tbl_attendance WHERE company_id=$companyId AND employee_id=$targetId AND work_date='$today' AND is_deleted IN (0,1) LIMIT 1");
$record = $attendanceQuery ? mysqli_fetch_assoc($attendanceQuery) : null;
if (!$attendanceQuery) { logError('attendance', mysqli_error($sql)); attendanceRespond(['status' => 'error', 'message' => 'Unable to read current attendance'], 500); }
$atColumn = $columns['at'];
$currentAt = $record[$atColumn] ?? null;
if ($currentAt !== null) attendanceRespond(['status' => 'error', 'message' => 'This attendance step is already recorded'], 409);

$has = static function ($key) use ($record) { return $record && !empty($record[$key]); };
if ($action !== 'check_in' && !$has('check_in_at')) attendanceRespond(['status' => 'error', 'message' => 'Check in before recording another attendance step'], 409);
if ($action === 'check_in' && $record) attendanceRespond(['status' => 'error', 'message' => 'Today’s check in is already recorded'], 409);
if ($record && $has('check_out_at')) attendanceRespond(['status' => 'error', 'message' => 'Attendance is already checked out for today'], 409);
if ($action === 'lunch1_stop' && !$has('lunch1_start_at')) attendanceRespond(['status' => 'error', 'message' => 'Start lunch break 1 first'], 409);
if ($action === 'lunch2_start' && (!$has('lunch1_stop_at') || !$has('lunch1_start_at'))) attendanceRespond(['status' => 'error', 'message' => 'Finish lunch break 1 first'], 409);
if ($action === 'lunch2_stop' && !$has('lunch2_start_at')) attendanceRespond(['status' => 'error', 'message' => 'Start lunch break 2 first'], 409);
if ($action === 'check_out' && (($has('lunch1_start_at') && !$has('lunch1_stop_at')) || ($has('lunch2_start_at') && !$has('lunch2_stop_at')))) attendanceRespond(['status' => 'error', 'message' => 'Finish the active lunch break before check out'], 409);

$uploadDirectory = apiUploadDirectory('attendance');
if ($imageFile && $imageFile['error'] !== UPLOAD_ERR_NO_FILE) {
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) attendanceRespond(['status' => 'error', 'message' => 'Unable to prepare attendance image storage'], 500);
    $imageName = 'att' . $targetId . '_' . date('ymdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $extensions[$mime];
}

mysqli_begin_transaction($sql);
if (!$record) {
    $stmt = mysqli_prepare($sql, 'INSERT INTO tbl_attendance (company_id,employee_id,work_date,check_in_at,check_in_lat,check_in_lng,check_in_image,created_by) VALUES (?,?,?,NOW(),?,?,?,?)');
    $latValue = $lat === '' ? null : (float)$lat;
    $lngValue = $lng === '' ? null : (float)$lng;
    $imageValue = $imageName;
    if (!$stmt) { mysqli_rollback($sql); logError('attendance', mysqli_error($sql)); attendanceRespond(['status' => 'error', 'message' => 'Unable to prepare attendance record'], 500); }
    mysqli_stmt_bind_param($stmt, 'issddsi', $companyId, $targetId, $today, $latValue, $lngValue, $imageValue, $actorId);
} else {
    $latColumn = $columns['lat']; $lngColumn = $columns['lng']; $imageColumn = $columns['image'];
    $sqlUpdate = "UPDATE tbl_attendance SET `$atColumn`=NOW(),`$latColumn`=?,`$lngColumn`=?,`$imageColumn`=?,updated_by=? WHERE id=".(int)$record['id']." AND company_id=$companyId AND employee_id=$targetId AND is_deleted IN (0,1)";
    $stmt = mysqli_prepare($sql, $sqlUpdate);
    $latValue = $lat === '' ? null : (float)$lat;
    $lngValue = $lng === '' ? null : (float)$lng;
    $imageValue = $imageName;
    if (!$stmt) { mysqli_rollback($sql); logError('attendance', mysqli_error($sql)); attendanceRespond(['status' => 'error', 'message' => 'Unable to prepare attendance step'], 500); }
    mysqli_stmt_bind_param($stmt, 'ddsi', $latValue, $lngValue, $imageValue, $actorId);
}
if (!$stmt || !mysqli_stmt_execute($stmt)) {
    mysqli_rollback($sql);
    if ($imageName) @unlink($uploadDirectory . '/' . $imageName);
    $message = $stmt ? mysqli_stmt_error($stmt) : mysqli_error($sql);
    logError('attendance', $message);
    attendanceRespond(['status' => 'error', 'message' => 'Unable to save attendance step'], 500);
}
if ($imageName && !move_uploaded_file($imageFile['tmp_name'], $uploadDirectory . '/' . $imageName)) {
    mysqli_rollback($sql);
    logError('attendance', 'Unable to move uploaded attendance image');
    attendanceRespond(['status' => 'error', 'message' => 'Unable to save attendance image'], 500);
}
mysqli_commit($sql);
$result = mysqli_query($sql, "SELECT a.*,e.full_name,e.designation FROM tbl_attendance a JOIN tbl_employee e ON e.id=a.employee_id WHERE a.company_id=$companyId AND a.employee_id=$targetId AND a.work_date='$today' AND a.is_deleted IN (0,1) LIMIT 1");
attendanceRespond(['status' => 'success', 'message' => 'Attendance step recorded', 'data' => mysqli_fetch_assoc($result)]);
?>
