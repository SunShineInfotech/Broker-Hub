<?php
require_once __DIR__ . '/dbconnection.php';

function propertyFilterRespond($data, $code = 200) {
    http_response_code($code);
    logResponse('property_filters', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}

$post = json_decode(file_get_contents('php://input'), true);
logRequest('property_filters', is_array($post) ? $post : []);
if (!is_array($post)) propertyFilterRespond(['status'=>'error','message'=>'JSON object required'],400);

$type = (int)($post['type'] ?? 0);
$stateId = filter_var($post['state_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$cityId = filter_var($post['city_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($type === 1) {
    $result = mysqli_query($sql, 'SELECT id,name FROM tbl_state WHERE status=1 AND is_deleted=1 ORDER BY name');
} elseif ($type === 2 && $stateId) {
    $result = mysqli_query($sql, "SELECT id,name FROM tbl_city WHERE state_id=$stateId AND status=1 AND is_deleted=1 ORDER BY name");
} elseif ($type === 3 && $stateId && $cityId) {
    $result = mysqli_query($sql, "SELECT id,name FROM tbl_area WHERE state_id=$stateId AND city_id=$cityId AND status=1 AND is_deleted=1 ORDER BY name");
} else {
    propertyFilterRespond(['status'=>'error','message'=>'Valid filter type and parent location are required'],400);
}
if (!$result) { logError('property_filters', mysqli_error($sql)); propertyFilterRespond(['status'=>'error','message'=>'Unable to load property filters'],500); }
$rows=[]; while($row=mysqli_fetch_assoc($result)) $rows[]=$row;
propertyFilterRespond(['status'=>'success','data'=>$rows]);
?>
