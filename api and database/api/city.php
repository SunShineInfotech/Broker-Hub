<?php
// v1_api/city.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('city', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('city', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('city', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type       = isset($postData['type'])       ? intval($postData['type'])       : 0;
$id         = isset($postData['id'])         ? intval($postData['id'])         : (isset($postData['city_id']) ? intval($postData['city_id']) : 0);
$state_id   = isset($postData['state_id'])   ? intval($postData['state_id'])   : 0;
$status     = isset($postData['status'])     ? intval($postData['status'])     : 1;
$created_by = isset($postData['created_by']) ? intval($postData['created_by']) : 0;
$updated_by = isset($postData['updated_by']) ? intval($postData['updated_by']) : 0;
$city_name  = isset($postData['name'])       ? trim($postData['name'])         : (isset($postData['city_name']) ? trim($postData['city_name']) : '');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'city', $postData, $type, ['/cities']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'City ID is required'];                        break; }
        if ($state_id <= 0)               { $code = 400; $response = ['status' => 'error', 'message' => 'State is required'];                          break; }
        if ($city_name === '')            { $code = 400; $response = ['status' => 'error', 'message' => 'City name is required'];                      break; }
        if (mb_strlen($city_name) > 100)  { $code = 400; $response = ['status' => 'error', 'message' => 'City name can be maximum 100 characters'];    break; }
        if ($status < 0 || $status > 32767) { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                      break; }

        $stateResult = dbQ($sql, "SELECT id FROM tbl_state WHERE id = $state_id AND is_deleted = 1 AND status = 1");
        if (!$stateResult || mysqli_num_rows($stateResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Active state not found'];
            break;
        }

        $city_name = mysqli_real_escape_string($sql, $city_name);

        if ($type == 1) {
            $created_value = $created_by > 0 ? $created_by : 'NULL';

            $query = "INSERT INTO tbl_city
                        (state_id, name, status, created_by)
                      VALUES
                        ($state_id, '$city_name', $status, $created_value)";
        } else {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_city WHERE id = $id AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'City not found'];
                break;
            }

            $updated_clause = $updated_by > 0 ? ", updated_by = $updated_by" : '';

            $query = "UPDATE tbl_city
                      SET state_id   = $state_id,
                          name       = '$city_name',
                          status     = $status,
                          updated_at = NOW()
                          $updated_clause
                      WHERE id = $id AND is_deleted = 1";
        }

        if (dbQ($sql, $query)) {
            if ($type == 1) {
                $id = mysqli_insert_id($sql);
            }

            $result   = dbQ($sql, "SELECT id, state_id, name, status, created_by, updated_by, created_at, updated_at, is_deleted FROM tbl_city WHERE id = $id");
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'City added' : 'City updated',
                'data'    => mysqli_fetch_assoc($result),
            ];
        } else {
            if (mysqli_errno($sql) == 1062) {
                $code     = 409;
                $response = ['status' => 'error', 'message' => 'City already exists in this state'];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to save city'];
            }
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "c.is_deleted = 1";
        if ($id > 0)       { $where .= " AND c.id = $id"; }
        if ($state_id > 0) { $where .= " AND c.state_id = $state_id"; }

        $result = dbQ($sql, "SELECT c.id, c.state_id, c.name, c.status, c.created_by, c.updated_by, c.created_at, c.updated_at, c.is_deleted
                             FROM tbl_city c
                             WHERE $where
                             ORDER BY c.name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch cities'];
        }
        break;

    // ── DELETE (soft) - city and its areas ────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'City ID is required']; break; }

        $checkResult = dbQ($sql, "SELECT id FROM tbl_city WHERE id = $id AND is_deleted = 1");
        if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'City not found'];
            break;
        }

        mysqli_begin_transaction($sql);

        $areaDelete = dbQ($sql, "UPDATE tbl_area SET is_deleted = 2, updated_at = NOW() WHERE city_id = $id AND is_deleted = 1");
        $cityDelete = dbQ($sql, "UPDATE tbl_city SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND is_deleted = 1");

        if ($areaDelete && $cityDelete) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'City and its areas deleted'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete city and child areas'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('city', "Invalid request type: $type");
}

sendResponse('city', $response, $code);
?>
