<?php
// v1_api/property_filters.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('property_filters', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('property_filters', ['status' => 'error', 'message' => 'No data received'], 400);
}

$type     = isset($postData['type'])     ? intval($postData['type'])     : 0;
$state_id = isset($postData['state_id']) ? intval($postData['state_id']) : 0;
$city_id  = isset($postData['city_id'])  ? intval($postData['city_id'])  : 0;

$code     = 200;
$query    = '';
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── STATE LIST ────────────────────────────────────────────────────────────
    case 1:
        $query = "SELECT id, name FROM tbl_state WHERE status = 1 AND is_deleted = 1 ORDER BY name";
        break;

    // ── CITY LIST ─────────────────────────────────────────────────────────────
    case 2:
        if ($state_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'State is required']; break; }

        $query = "SELECT id, name FROM tbl_city WHERE state_id = $state_id AND status = 1 AND is_deleted = 1 ORDER BY name";
        break;

    // ── AREA LIST ─────────────────────────────────────────────────────────────
    case 3:
        if ($state_id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'State is required']; break; }
        if ($city_id <= 0)  { $code = 400; $response = ['status' => 'error', 'message' => 'City is required'];  break; }

        $query = "SELECT id, name FROM tbl_area WHERE state_id = $state_id AND city_id = $city_id AND status = 1 AND is_deleted = 1 ORDER BY name";
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('property_filters', "Invalid request type: $type");
}

if ($query != '') {
    $result = dbQ($sql, $query);

    if ($result) {
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        $response = ['status' => 'success', 'data' => $rows];
    } else {
        $code     = 500;
        $response = ['status' => 'error', 'message' => 'Unable to load property filters'];
    }
}

sendResponse('property_filters', $response, $code);
?>
