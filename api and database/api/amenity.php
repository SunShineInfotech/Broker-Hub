<?php
// v1_api/amenity.php
require_once 'dbconnection.php';

// FormData (add / update with image) → $_POST, otherwise JSON
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('amenity', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('amenity', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('amenity', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type             = isset($postData['type'])   ? intval($postData['type'])   : 0;
$id               = isset($postData['id'])     ? intval($postData['id'])     : 0;
$name             = isset($postData['name'])   ? trim($postData['name'])     : '';
$status           = isset($postData['status']) ? intval($postData['status']) : 1;
$include_inactive = !empty($postData['include_inactive']);

$has_icon = isset($_FILES['icon']) && $_FILES['icon']['error'] !== UPLOAD_ERR_NO_FILE;

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'Amenity ID is required'];                    break; }
        if ($name === '')                 { $code = 400; $response = ['status' => 'error', 'message' => 'Amenity name is required'];                  break; }
        if (mb_strlen($name) > 60)        { $code = 400; $response = ['status' => 'error', 'message' => 'Amenity name can be maximum 60 characters']; break; }
        if ($status != 1 && $status != 2) { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                       break; }

        $old_icon = '';
        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT icon FROM tbl_amenity WHERE id = $id AND is_deleted = 1 LIMIT 1");
            $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
            if (!$oldData) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Amenity not found'];
                break;
            }
            $old_icon = (string)$oldData['icon'];
        }

        if (!$has_icon && $old_icon === '') { $code = 400; $response = ['status' => 'error', 'message' => 'Icon image is required']; break; }

        $name = mysqli_real_escape_string($sql, $name);

        mysqli_begin_transaction($sql);

        if ($type == 1) {
            $query = "INSERT INTO tbl_amenity
                        (name, icon, status, is_deleted)
                      VALUES
                        ('$name', NULL, $status, 1)";
        } else {
            $query = "UPDATE tbl_amenity
                      SET name   = '$name',
                          status = $status
                      WHERE id = $id AND is_deleted = 1";
        }

        if (!dbQ($sql, $query)) {
            $duplicate = mysqli_errno($sql) == 1062;
            mysqli_rollback($sql);
            $code     = $duplicate ? 409 : 500;
            $response = ['status' => 'error', 'message' => $duplicate ? 'Amenity already exists' : 'Unable to save amenity'];
            break;
        }

        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }

        // Upload icon and save its name
        if ($has_icon) {
            $upload = uploadImage($_FILES['icon'], 'amenity_icons', 'amenity' . $id, 'image');
            if (!$upload['ok']) {
                mysqli_rollback($sql);
                $code     = 400;
                $response = ['status' => 'error', 'message' => $upload['error']];
                break;
            }

            $icon_name = $upload['name'];
            if (!dbQ($sql, "UPDATE tbl_amenity SET icon = '$icon_name' WHERE id = $id")) {
                mysqli_rollback($sql);
                deleteImage('amenity_icons', $icon_name);
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to save amenity icon'];
                break;
            }
        }

        mysqli_commit($sql);

        // Delete old icon after new icon is saved
        if ($has_icon && $old_icon !== '') {
            deleteImage('amenity_icons', $old_icon);
        }

        $result = dbQ($sql, "SELECT id, name, icon, status, is_deleted, deleted_at FROM tbl_amenity WHERE id = $id LIMIT 1");
        $row    = mysqli_fetch_assoc($result);
        $row['icon_url'] = apiUploadUrl('amenity_icons', $row['icon']);

        $response = [
            'status'  => 'success',
            'message' => $type == 1 ? 'Amenity added' : 'Amenity updated',
            'data'    => $row,
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "is_deleted = 1";
        if (!$include_inactive) { $where .= " AND status = 1"; }

        $result = dbQ($sql, "SELECT id, name, icon, status, is_deleted, deleted_at FROM tbl_amenity WHERE $where ORDER BY name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $row['icon_url'] = apiUploadUrl('amenity_icons', $row['icon']);
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch amenities'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Amenity ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_amenity SET is_deleted = 2, deleted_at = NOW() WHERE id = $id AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete amenity'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Amenity not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Amenity deleted'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('amenity', "Invalid request type: $type");
}

sendResponse('amenity', $response, $code);
?>
