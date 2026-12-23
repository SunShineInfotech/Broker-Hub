<?php
// v1_api/area.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('area', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('area', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('area', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type       = isset($postData['type'])       ? intval($postData['type'])       : 0;
$id         = isset($postData['id'])         ? intval($postData['id'])         : (isset($postData['area_id']) ? intval($postData['area_id']) : 0);
$state_id   = isset($postData['state_id'])   ? intval($postData['state_id'])   : 0;
$city_id    = isset($postData['city_id'])    ? intval($postData['city_id'])    : 0;
$pincode    = isset($postData['pincode'])    ? trim($postData['pincode'])      : '';
$status     = isset($postData['status'])     ? intval($postData['status'])     : 1;
$created_by = isset($postData['created_by']) ? intval($postData['created_by']) : 0;
$updated_by = isset($postData['updated_by']) ? intval($postData['updated_by']) : 0;
$area_name  = isset($postData['name'])       ? trim($postData['name'])         : (isset($postData['area_name']) ? trim($postData['area_name']) : '');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'area', $postData, $type, ['/areas']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'Area ID is required'];                     break; }
        if ($state_id <= 0)               { $code = 400; $response = ['status' => 'error', 'message' => 'State is required'];                       break; }
        if ($city_id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'City is required'];                        break; }
        if ($area_name === '')            { $code = 400; $response = ['status' => 'error', 'message' => 'Area name is required'];                   break; }
        if (mb_strlen($area_name) > 120)  { $code = 400; $response = ['status' => 'error', 'message' => 'Area name can be maximum 120 characters']; break; }
        if ($pincode !== '' && !preg_match('/^[0-9]{6}$/', $pincode)) { $code = 400; $response = ['status' => 'error', 'message' => 'Pincode must be 6 digits']; break; }
        if ($status < 0 || $status > 32767) { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                   break; }

        // City must be in selected state and both must be active
        $cityResult = dbQ($sql, "SELECT c.id
                                 FROM tbl_city c
                                 JOIN tbl_state s ON s.id = c.state_id
                                 WHERE c.id = $city_id
                                   AND c.state_id = $state_id
                                   AND c.is_deleted = 1
                                   AND c.status = 1
                                   AND s.is_deleted = 1
                                   AND s.status = 1");
        if (!$cityResult || mysqli_num_rows($cityResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected city is not active in selected state'];
            break;
        }

        $area_name     = mysqli_real_escape_string($sql, $area_name);
        $pincode_value = $pincode === '' ? 'NULL' : "'$pincode'";

        if ($type == 1) {
            $created_value = $created_by > 0 ? $created_by : 'NULL';

            $query = "INSERT INTO tbl_area
                        (state_id, city_id, name, pincode, status, created_by)
                      VALUES
                        ($state_id, $city_id, '$area_name', $pincode_value, $status, $created_value)";
        } else {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_area WHERE id = $id AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Area not found'];
                break;
            }

            $updated_clause = $updated_by > 0 ? ", updated_by = $updated_by" : '';

            $query = "UPDATE tbl_area
                      SET state_id   = $state_id,
                          city_id    = $city_id,
                          name       = '$area_name',
                          pincode    = $pincode_value,
                          status     = $status,
                          updated_at = NOW()
                          $updated_clause
                      WHERE id = $id AND is_deleted = 1";
        }

        if (dbQ($sql, $query)) {
            if ($type == 1) {
                $id = mysqli_insert_id($sql);
            }

            $result = dbQ($sql, "SELECT id, state_id, city_id, name, pincode, status, created_by, updated_by, created_at, updated_at, is_deleted FROM tbl_area WHERE id = $id");

            logMessage('area', ($type == 1 ? 'Area added' : 'Area updated') . " (ID: $id)", 'INFO');
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'Area added' : 'Area updated',
                'data'    => mysqli_fetch_assoc($result),
            ];
        } else {
            if (mysqli_errno($sql) == 1062) {
                $code     = 409;
                $response = ['status' => 'error', 'message' => 'Area already exists in this city'];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to save area'];
            }
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "is_deleted = 1";
        if ($id > 0)       { $where .= " AND id = $id"; }
        if ($state_id > 0) { $where .= " AND state_id = $state_id"; }
        if ($city_id > 0)  { $where .= " AND city_id = $city_id"; }

        $result = dbQ($sql, "SELECT id, state_id, city_id, name, pincode, status, created_by, updated_by, created_at, updated_at, is_deleted
                             FROM tbl_area
                             WHERE $where
                             ORDER BY name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }

            logMessage('area', 'Fetched ' . count($rows) . ' areas', 'INFO');
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch areas'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Area ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_area SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete area'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Area not found'];
        } else {
            logMessage('area', "Area deleted (ID: $id)", 'INFO');
            $response = ['status' => 'success', 'message' => 'Area deleted'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('area', "Invalid request type: $type");
}

sendResponse('area', $response, $code);
?>
