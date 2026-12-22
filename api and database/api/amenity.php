<?php
require_once __DIR__ . '/dbconnection.php';

function amenityRespond($data, $code = 200) {
    http_response_code($code);
    logResponse('amenity', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}

$isMultipart = isset($_POST['type']);
$post = $isMultipart ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('amenity', is_array($post) ? $post : []);
if (!is_array($post)) amenityRespond(['status' => 'error', 'message' => 'JSON object or multipart form data required'], 400);

$type = (int)($post['type'] ?? 0);
$id = filter_var($post['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;

if ($type === 3) {
    $where = !empty($post['include_inactive']) ? 'is_deleted=1' : 'is_deleted=1 AND status=1';
    $result = mysqli_query($sql, "SELECT id,name,icon,status,is_deleted,deleted_at FROM tbl_amenity WHERE $where ORDER BY name");
    if (!$result) {
        logError('amenity', mysqli_error($sql));
        amenityRespond(['status' => 'error', 'message' => 'Unable to fetch amenities'], 500);
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $row['icon_url'] = apiUploadUrl('amenity_icons', $row['icon'] ?? ''); $rows[] = $row; }
    amenityRespond(['status' => 'success', 'data' => $rows, 'total' => count($rows)]);
}

if ($type === 4) {
    if (!$id) amenityRespond(['status' => 'error', 'message' => 'Valid id required'], 400);
    $stmt = mysqli_prepare($sql, 'UPDATE tbl_amenity SET is_deleted=2, deleted_at=NOW() WHERE id=? AND is_deleted=1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (!mysqli_stmt_execute($stmt)) {
        logError('amenity', mysqli_stmt_error($stmt));
        amenityRespond(['status' => 'error', 'message' => 'Unable to delete amenity'], 500);
    }
    if (!mysqli_stmt_affected_rows($stmt)) amenityRespond(['status' => 'error', 'message' => 'Amenity not found'], 404);
    amenityRespond(['status' => 'success', 'message' => 'Amenity deleted']);
}

if ($type !== 1 && $type !== 2) amenityRespond(['status' => 'error', 'message' => 'type must be 1 add, 2 update, 3 list, or 4 delete'], 400);
if ($type === 2 && !$id) amenityRespond(['status' => 'error', 'message' => 'Valid id required'], 400);

$name = trim((string)($post['name'] ?? ''));
$status = (int)($post['status'] ?? 1);
if ($name === '' || mb_strlen($name) > 60 || !in_array($status, [1, 2], true)) {
    amenityRespond(['status' => 'error', 'message' => 'Name (up to 60 characters) and valid status are required'], 400);
}

$existingIcon = '';
if ($type === 2) {
    $stmt = mysqli_prepare($sql, 'SELECT icon FROM tbl_amenity WHERE id=? AND is_deleted=1 LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$existing) amenityRespond(['status' => 'error', 'message' => 'Amenity not found'], 404);
    $existingIcon = (string)($existing['icon'] ?? '');
}

$uploadedIcon = null;
if (isset($_FILES['icon']) && $_FILES['icon']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['icon'];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] <= 0 || $file['size'] > 5 * 1024 * 1024) {
        amenityRespond(['status' => 'error', 'message' => 'Icon image must be 5 MB or smaller'], 400);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || @getimagesize($file['tmp_name']) === false) {
        amenityRespond(['status' => 'error', 'message' => 'Icon must be a valid JPG, PNG, or WEBP image'], 400);
    }
    $directory = apiUploadDirectory('amenity_icons');
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        logError('amenity', 'Unable to create amenity icon upload directory');
        amenityRespond(['status' => 'error', 'message' => 'Unable to prepare image storage'], 500);
    }
    $uploadedIcon = $file;
    $iconName = null; // Set after an ID is available below.
} else {
    $iconName = $existingIcon;
}

if ($type === 1 && !$uploadedIcon) amenityRespond(['status' => 'error', 'message' => 'An icon image is required'], 400);
if ($type === 2 && !$uploadedIcon && $existingIcon === '') amenityRespond(['status' => 'error', 'message' => 'An icon image is required'], 400);

if ($type === 1) {
    $stmt = mysqli_prepare($sql, 'INSERT INTO tbl_amenity (name, icon, status, is_deleted) VALUES (?, NULL, ?, 1)');
    mysqli_stmt_bind_param($stmt, 'si', $name, $status);
} else {
    $stmt = mysqli_prepare($sql, 'UPDATE tbl_amenity SET name=?, status=? WHERE id=? AND is_deleted=1');
    mysqli_stmt_bind_param($stmt, 'sii', $name, $status, $id);
}
if (!mysqli_stmt_execute($stmt)) {
    $duplicate = mysqli_stmt_errno($stmt) === 1062;
    logError('amenity', mysqli_stmt_error($stmt));
    amenityRespond(['status' => 'error', 'message' => $duplicate ? 'Amenity already exists' : 'Unable to save amenity'], $duplicate ? 409 : 500);
}
$savedId = $type === 1 ? mysqli_insert_id($sql) : $id;

if ($uploadedIcon) {
    $iconName = 'a' . $savedId . '_' . date('ymdHis') . '_' . bin2hex(random_bytes(2)) . '.' . $extensions[$mime];
    $destination = $directory . '/' . $iconName;
    if (!move_uploaded_file($uploadedIcon['tmp_name'], $destination)) {
        logError('amenity', 'Unable to move uploaded amenity icon');
        amenityRespond(['status' => 'error', 'message' => 'Unable to save amenity icon'], 500);
    }
    $stmt = mysqli_prepare($sql, 'UPDATE tbl_amenity SET icon=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'si', $iconName, $savedId);
    if (!mysqli_stmt_execute($stmt)) {
        @unlink($destination);
        logError('amenity', mysqli_stmt_error($stmt));
        amenityRespond(['status' => 'error', 'message' => 'Unable to save amenity icon'], 500);
    }
    if ($type === 2 && $existingIcon !== '' && $existingIcon !== $iconName) @unlink($directory . '/' . basename($existingIcon));
}

$result = mysqli_query($sql, "SELECT id,name,icon,status,is_deleted,deleted_at FROM tbl_amenity WHERE id=$savedId LIMIT 1");
$saved = mysqli_fetch_assoc($result);
$saved['icon_url'] = apiUploadUrl('amenity_icons', $saved['icon'] ?? '');
amenityRespond(['status' => 'success', 'message' => $type === 1 ? 'Amenity added' : 'Amenity updated', 'data' => $saved]);
?>
