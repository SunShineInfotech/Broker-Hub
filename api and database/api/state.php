<?php
// v1_api/state.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('state', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('state', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('state', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type       = isset($postData['type'])       ? intval($postData['type'])       : 0;
$id         = isset($postData['id'])         ? intval($postData['id'])         : (isset($postData['state_id']) ? intval($postData['state_id']) : 0);
$state_name = isset($postData['name'])       ? trim($postData['name'])         : (isset($postData['state_name']) ? trim($postData['state_name']) : '');
$state_code = isset($postData['code'])       ? trim($postData['code'])         : (isset($postData['state_code']) ? trim($postData['state_code']) : '');
$status     = isset($postData['status'])     ? intval($postData['status'])     : 1;
$created_by = isset($postData['created_by']) ? intval($postData['created_by']) : 0;
$updated_by = isset($postData['updated_by']) ? intval($postData['updated_by']) : 0;

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'state', $postData, $type, ['/locations']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)         { $code = 400; $response = ['status' => 'error', 'message' => 'State ID is required'];                      break; }
        if ($state_name === '')             { $code = 400; $response = ['status' => 'error', 'message' => 'State name is required'];                    break; }
        if (mb_strlen($state_name) > 100)   { $code = 400; $response = ['status' => 'error', 'message' => 'State name can be maximum 100 characters'];  break; }
        if (mb_strlen($state_code) > 10)    { $code = 400; $response = ['status' => 'error', 'message' => 'State code can be maximum 10 characters'];   break; }
        if ($status < 0 || $status > 32767) { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                       break; }

        $state_name = mysqli_real_escape_string($sql, $state_name);
        $state_code = mysqli_real_escape_string($sql, strtoupper($state_code));

        if ($type == 1) {
            $created_value = $created_by > 0 ? $created_by : 'NULL';

            $query = "INSERT INTO tbl_state
                        (name, code, status, created_by)
                      VALUES
                        ('$state_name', '$state_code', $status, $created_value)";
        } else {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_state WHERE id = $id AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'State not found'];
                break;
            }

            $updated_clause = $updated_by > 0 ? ", updated_by = $updated_by" : '';

            $query = "UPDATE tbl_state
                      SET name       = '$state_name',
                          code       = '$state_code',
                          status     = $status,
                          updated_at = NOW()
                          $updated_clause
                      WHERE id = $id AND is_deleted = 1";
        }

        if (dbQ($sql, $query)) {
            if ($type == 1) {
                $id = mysqli_insert_id($sql);
            }

            $result   = dbQ($sql, "SELECT id, name, code, status, created_by, updated_by, created_at, updated_at, is_deleted FROM tbl_state WHERE id = $id");
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'State added' : 'State updated',
                'data'    => mysqli_fetch_assoc($result),
            ];
        } else {
            if (mysqli_errno($sql) == 1062) {
                $code     = 409;
                $response = ['status' => 'error', 'message' => 'State name already exists'];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to save state'];
            }
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "is_deleted = 1";
        if ($id > 0) { $where .= " AND id = $id"; }

        $result = dbQ($sql, "SELECT id, name, code, status, created_by, updated_by, created_at, updated_at, is_deleted
                             FROM tbl_state
                             WHERE $where
                             ORDER BY name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch states'];
        }
        break;

    // ── DELETE (soft) - state, its cities and areas ───────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'State ID is required']; break; }

        $checkResult = dbQ($sql, "SELECT id FROM tbl_state WHERE id = $id AND is_deleted = 1");
        if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'State not found'];
            break;
        }

        mysqli_begin_transaction($sql);

        $areaDelete  = dbQ($sql, "UPDATE tbl_area a JOIN tbl_city c ON c.id = a.city_id SET a.is_deleted = 2, a.updated_at = NOW() WHERE c.state_id = $id AND a.is_deleted = 1");
        $cityDelete  = dbQ($sql, "UPDATE tbl_city SET is_deleted = 2, updated_at = NOW() WHERE state_id = $id AND is_deleted = 1");
        $stateDelete = dbQ($sql, "UPDATE tbl_state SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND is_deleted = 1");

        if ($areaDelete && $cityDelete && $stateDelete) {
            mysqli_commit($sql);
            $response = ['status' => 'success', 'message' => 'State, its cities, and their areas deleted'];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete state and child records'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('state', "Invalid request type: $type");
}

sendResponse('state', $response, $code);
?>
