<?php
// v1_api/portal_integration.php
require_once 'dbconnection.php';

// Key comes from server environment, it is not written in code
function portalKey() {
    $key = getenv('BROKERHUB_INTEGRATION_KEY');
    return $key ? hash('sha256', $key, true) : false;
}

// Encrypt secret before saving in database. Return false when it fails
function portalEncrypt($value, $key) {
    $iv     = random_bytes(12);
    $tag    = '';
    $cipher = openssl_encrypt($value, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $cipher === false ? false : base64_encode($iv . $tag . $cipher);
}

function portalDecrypt($value, $key) {
    if (!$value) return '';

    $raw = base64_decode($value, true);
    if ($raw === false || strlen($raw) < 29) return '';

    $text = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    return $text ? $text : '';
}

$postData = json_decode(file_get_contents('php://input'), true);

// Secret keys are never saved in log
$safeData = is_array($postData) ? $postData : [];
unset($safeData['client_secret'], $safeData['api_key'], $safeData['webhook_secret']);
logRequest('portal_integration', $safeData);

if (empty($postData) || !is_array($postData)) {
    sendResponse('portal_integration', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($safeData);
if ($bad_field != '') {
    sendResponse('portal_integration', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type           = isset($postData['type'])           ? intval($postData['type'])                         : 0;
$company_id     = isset($postData['company_id'])     ? intval($postData['company_id'])                   : 0;
$employee_id    = isset($postData['employee_id'])    ? intval($postData['employee_id'])                  : 0;
$portal_key     = isset($postData['portal_key'])     ? strtolower(trim($postData['portal_key']))         : '';
$account_id     = isset($postData['account_id'])     ? mb_substr(trim($postData['account_id']), 0, 190)  : '';
$client_id      = isset($postData['client_id'])      ? mb_substr(trim($postData['client_id']), 0, 255)   : '';
$webhook_url    = isset($postData['webhook_url'])    ? mb_substr(trim($postData['webhook_url']), 0, 1000) : '';
$lead_email     = isset($postData['lead_email'])     ? mb_substr(trim($postData['lead_email']), 0, 190)  : '';
$client_secret  = isset($postData['client_secret'])  ? mb_substr(trim($postData['client_secret']), 0, 4000)  : '';
$api_key        = isset($postData['api_key'])        ? mb_substr(trim($postData['api_key']), 0, 4000)        : '';
$webhook_secret = isset($postData['webhook_secret']) ? mb_substr(trim($postData['webhook_secret']), 0, 4000) : '';
$enabled        = !empty($postData['enabled'])       ? 1 : 0;

if ($company_id <= 0)  { sendResponse('portal_integration', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('portal_integration', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('portal_integration', ['status' => 'error', 'message' => 'Employee or company session is inactive'], 401);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── OWN PORTAL SETTINGS ───────────────────────────────────────────────────
    case 1:
        $result = dbQ($sql, "SELECT portal_key, account_id, client_id, webhook_url, lead_email, enabled,
                                    client_secret_enc, api_key_enc, webhook_secret_enc
                             FROM tbl_employee_portal_integration
                             WHERE employee_id = $employee_id AND company_id = $company_id AND is_deleted = 1");

        if ($result) {
            // Secrets are not sent, only configured or not
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[$row['portal_key']] = [
                    'account_id'                => $row['account_id'] ?? '',
                    'client_id'                 => $row['client_id'] ?? '',
                    'webhook_url'               => $row['webhook_url'] ?? '',
                    'lead_email'                => $row['lead_email'] ?? '',
                    'enabled'                   => $row['enabled'] == 1,
                    'client_secret_configured'  => !empty($row['client_secret_enc']),
                    'api_key_configured'        => !empty($row['api_key_enc']),
                    'webhook_secret_configured' => !empty($row['webhook_secret_enc']),
                ];
            }
            $response = ['status' => 'success', 'data' => $data];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Portal integration table is not installed'];
        }
        break;

    // ── SAVE PORTAL SETTINGS ──────────────────────────────────────────────────
    case 2:
        $key = portalKey();

        if (!$key)              { $code = 500; $response = ['status' => 'error', 'message' => 'Server credential encryption is not configured. Set BROKERHUB_INTEGRATION_KEY in the PHP server environment.']; break; }
        if ($portal_key === '') { $code = 400; $response = ['status' => 'error', 'message' => 'Portal is required'];          break; }
        if (!in_array($portal_key, ['magicbricks', '99acres', 'housing']))           { $code = 400; $response = ['status' => 'error', 'message' => 'Unsupported property portal'];              break; }
        if ($lead_email !== '' && !filter_var($lead_email, FILTER_VALIDATE_EMAIL))   { $code = 400; $response = ['status' => 'error', 'message' => 'Enter a valid lead notification email']; break; }
        if ($webhook_url !== '' && !filter_var($webhook_url, FILTER_VALIDATE_URL))   { $code = 400; $response = ['status' => 'error', 'message' => 'Enter a valid webhook URL'];             break; }

        // Empty secret = NULL, so old secret stays
        $client_secret_enc  = $client_secret === ''  ? null : portalEncrypt($client_secret, $key);
        $api_key_enc        = $api_key === ''        ? null : portalEncrypt($api_key, $key);
        $webhook_secret_enc = $webhook_secret === '' ? null : portalEncrypt($webhook_secret, $key);

        if ($client_secret_enc === false || $api_key_enc === false || $webhook_secret_enc === false) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to encrypt portal credentials'];
            break;
        }

        logHide($client_secret_enc);
        logHide($api_key_enc);
        logHide($webhook_secret_enc);

        $account_id           = mysqli_real_escape_string($sql, $account_id);
        $client_id            = mysqli_real_escape_string($sql, $client_id);
        $webhook_url          = mysqli_real_escape_string($sql, $webhook_url);
        $lead_email           = mysqli_real_escape_string($sql, $lead_email);
        $client_secret_value  = $client_secret_enc === null  ? 'NULL' : "'$client_secret_enc'";
        $api_key_value        = $api_key_enc === null        ? 'NULL' : "'$api_key_enc'";
        $webhook_secret_value = $webhook_secret_enc === null ? 'NULL' : "'$webhook_secret_enc'";

        $query = "INSERT INTO tbl_employee_portal_integration
                    (company_id, employee_id, portal_key, account_id, client_id,
                     client_secret_enc, api_key_enc, webhook_url, webhook_secret_enc,
                     lead_email, enabled, created_by, updated_by, is_deleted)
                  VALUES
                    ($company_id, $employee_id, '$portal_key', '$account_id', '$client_id',
                     $client_secret_value, $api_key_value, '$webhook_url', $webhook_secret_value,
                     '$lead_email', $enabled, $employee_id, $employee_id, 1)
                  ON DUPLICATE KEY UPDATE
                     account_id         = '$account_id',
                     client_id          = '$client_id',
                     client_secret_enc  = COALESCE($client_secret_value, client_secret_enc),
                     api_key_enc        = COALESCE($api_key_value, api_key_enc),
                     webhook_url        = '$webhook_url',
                     webhook_secret_enc = COALESCE($webhook_secret_value, webhook_secret_enc),
                     lead_email         = '$lead_email',
                     enabled            = $enabled,
                     updated_by         = $employee_id,
                     is_deleted         = 1";

        if (dbQ($sql, $query)) {
            logMessage('portal_integration', "Employee $employee_id saved $portal_key integration settings", 'INFO');
            $response = ['status' => 'success', 'message' => 'Portal settings saved. Secret fields left blank were kept unchanged.'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => mysqli_errno($sql) == 1146 ? 'Portal integration table is not installed' : 'Unable to save portal settings'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('portal_integration', "Invalid request type: $type");
}

sendResponse('portal_integration', $response, $code);
?>
