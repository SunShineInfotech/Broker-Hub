<?php
require_once __DIR__ . '/dbconnection.php';

function portalRespond($data, $code = 200) {
    http_response_code($code);
    logResponse('portal_integration', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}
function portalKey() {
    $key = getenv('BROKERHUB_INTEGRATION_KEY');
    if (!$key) return false;
    return hash('sha256', $key, true);
}
function portalEncrypt($value, $key) {
    if ($value === '') return null;
    $iv = random_bytes(12);
    $tag = '';
    $cipher = openssl_encrypt($value, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $cipher === false ? false : base64_encode($iv . $tag . $cipher);
}
function portalDecrypt($value, $key) {
    if (!$value) return '';
    $raw = base64_decode($value, true);
    if ($raw === false || strlen($raw) < 29) return '';
    return openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16)) ?: '';
}
function portalText($value, $max) {
    $value = trim((string)$value);
    return mb_substr($value, 0, $max);
}

$post = json_decode(file_get_contents('php://input'), true);
if (!is_array($post)) portalRespond(['status'=>'error','message'=>'JSON object required'], 400);
// Never log portal credentials or secret-bearing request bodies.
logRequest('portal_integration', ['type'=>(int)($post['type']??0),'employee_id'=>(int)($post['employee_id']??0),'company_id'=>(int)($post['company_id']??0)]);
$companyId = filter_var($post['company_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$employeeId = filter_var($post['employee_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$type = (int)($post['type'] ?? 0); // 1=list own portal settings, 2=save own portal settings
if (!$companyId || !$employeeId) portalRespond(['status'=>'error','message'=>'Valid employee and company session required'], 401);
$actor = mysqli_prepare($sql, 'SELECT e.id FROM tbl_employee e JOIN tbl_company c ON c.id=e.company_id WHERE e.id=? AND e.company_id=? AND e.status=1 AND e.is_deleted=1 AND c.status=1 AND c.is_deleted=1 LIMIT 1');
mysqli_stmt_bind_param($actor, 'ii', $employeeId, $companyId);
mysqli_stmt_execute($actor);
if (!mysqli_stmt_get_result($actor)->fetch_assoc()) portalRespond(['status'=>'error','message'=>'Employee or company session is inactive'], 401);
$key = portalKey();
if ($type === 1) {
    $stmt = mysqli_prepare($sql, 'SELECT portal_key,account_id,client_id,webhook_url,lead_email,enabled,client_secret_enc,api_key_enc,webhook_secret_enc FROM tbl_employee_portal_integration WHERE employee_id=? AND company_id=? AND is_deleted=1');
    if (!$stmt) { logError('portal_integration', mysqli_error($sql)); portalRespond(['status'=>'error','message'=>'Portal integration table is not installed'], 500); }
    mysqli_stmt_bind_param($stmt, 'ii', $employeeId, $companyId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $portal = $row['portal_key'];
        $data[$portal] = [
            'account_id'=>$row['account_id'] ?? '', 'client_id'=>$row['client_id'] ?? '',
            'webhook_url'=>$row['webhook_url'] ?? '', 'lead_email'=>$row['lead_email'] ?? '', 'enabled'=>(int)$row['enabled'] === 1,
            'client_secret_configured'=>!empty($row['client_secret_enc']), 'api_key_configured'=>!empty($row['api_key_enc']), 'webhook_secret_configured'=>!empty($row['webhook_secret_enc'])
        ];
    }
    portalRespond(['status'=>'success','data'=>$data]);
}
if ($type !== 2) portalRespond(['status'=>'error','message'=>'type must be 1 to load or 2 to save'], 400);
if (!$key) portalRespond(['status'=>'error','message'=>'Server credential encryption is not configured. Set BROKERHUB_INTEGRATION_KEY in the PHP server environment.'], 500);
$portal = strtolower((string)($post['portal_key'] ?? ''));
if (!in_array($portal, ['magicbricks','99acres','housing'], true)) portalRespond(['status'=>'error','message'=>'Unsupported property portal'], 400);
$accountId = portalText($post['account_id'] ?? '', 190);
$clientId = portalText($post['client_id'] ?? '', 255);
$webhookUrl = portalText($post['webhook_url'] ?? '', 1000);
$leadEmail = portalText($post['lead_email'] ?? '', 190);
if ($leadEmail !== '' && !filter_var($leadEmail, FILTER_VALIDATE_EMAIL)) portalRespond(['status'=>'error','message'=>'Enter a valid lead notification email'], 400);
if ($webhookUrl !== '' && !filter_var($webhookUrl, FILTER_VALIDATE_URL)) portalRespond(['status'=>'error','message'=>'Enter a valid webhook URL'], 400);
$clientSecret = portalEncrypt(portalText($post['client_secret'] ?? '', 4000), $key);
$apiKey = portalEncrypt(portalText($post['api_key'] ?? '', 4000), $key);
$webhookSecret = portalEncrypt(portalText($post['webhook_secret'] ?? '', 4000), $key);
if ($clientSecret === false || $apiKey === false || $webhookSecret === false) portalRespond(['status'=>'error','message'=>'Unable to encrypt portal credentials'], 500);
$enabled = !empty($post['enabled']) ? 1 : 0;
$stmt = mysqli_prepare($sql, 'INSERT INTO tbl_employee_portal_integration (company_id,employee_id,portal_key,account_id,client_id,client_secret_enc,api_key_enc,webhook_url,webhook_secret_enc,lead_email,enabled,created_by,updated_by,is_deleted) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,1) ON DUPLICATE KEY UPDATE account_id=VALUES(account_id),client_id=VALUES(client_id),client_secret_enc=IF(VALUES(client_secret_enc) IS NULL,client_secret_enc,VALUES(client_secret_enc)),api_key_enc=IF(VALUES(api_key_enc) IS NULL,api_key_enc,VALUES(api_key_enc)),webhook_url=VALUES(webhook_url),webhook_secret_enc=IF(VALUES(webhook_secret_enc) IS NULL,webhook_secret_enc,VALUES(webhook_secret_enc)),lead_email=VALUES(lead_email),enabled=VALUES(enabled),updated_by=VALUES(updated_by),is_deleted=1');
if (!$stmt) { logError('portal_integration', mysqli_error($sql)); portalRespond(['status'=>'error','message'=>'Portal integration table is not installed'], 500); }
mysqli_stmt_bind_param($stmt, 'iissssssssiii', $companyId,$employeeId,$portal,$accountId,$clientId,$clientSecret,$apiKey,$webhookUrl,$webhookSecret,$leadEmail,$enabled,$employeeId,$employeeId);
if (!mysqli_stmt_execute($stmt)) { logError('portal_integration', mysqli_stmt_error($stmt)); portalRespond(['status'=>'error','message'=>'Unable to save portal settings'], 500); }
logMessage('PORTAL_INTEGRATION', 'Employee '.$employeeId.' saved '.$portal.' integration settings', 'INFO');
portalRespond(['status'=>'success','message'=>'Portal settings saved. Secret fields left blank were kept unchanged.']);
?>
