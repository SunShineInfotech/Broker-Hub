<?php
/** Shared TrackDesk API helpers. Add reusable backend helpers in this file. */

// If the hosting panel cannot set PHP environment variables, put the Powerstext
// authentic key below on the server only. Do not put it in frontend VITE_ variables.
if (!defined('POWERSTEXT_AUTHENTIC_KEY')) define('POWERSTEXT_AUTHENTIC_KEY', '');
if (!defined('POWERSTEXT_SENDER_ID')) define('POWERSTEXT_SENDER_ID', 'DISSEN');

/** Send an approved transactional SMS through Powerstext. */
function trackdeskSendPowerstextSms(string $mobile, string $message): array {
    $key = trim((string)(getenv('POWERSTEXT_AUTHENTIC_KEY') ?: POWERSTEXT_AUTHENTIC_KEY));
    $sender = trim((string)(getenv('POWERSTEXT_SENDER_ID') ?: POWERSTEXT_SENDER_ID));
    if ($key === '') return ['success' => false, 'message' => 'Powerstext authentic key is missing. Set it in function.php or the API server environment.'];
    if (!preg_match('/^[0-9]{10}$/', $mobile) || trim($message) === '') return ['success' => false, 'message' => 'Invalid SMS recipient or message.'];

    $query = http_build_query([
        'authentic-key' => $key,
        'senderid' => $sender,
        'route' => '1',
        'number' => $mobile,
        'message' => $message,
    ], '', '&', PHP_QUERY_RFC3986);
    $url = 'http://bulk.powerstext.in/tokenapi-nontid.php?'.$query;
    $context = stream_context_create(['http' => ['method' => 'GET', 'timeout' => 18, 'ignore_errors' => true, 'header' => "User-Agent: TrackDesk/1.0\r\n"]]);
    $body = @file_get_contents($url, false, $context);
    $status = 0;
    foreach ($http_response_header ?? [] as $header) if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $match)) $status = (int)$match[1];
    if ($body === false || ($status && ($status < 200 || $status >= 300)) || preg_match('/\b(error|failed|invalid|unauthorized|insufficient balance)\b/i', (string)$body)) {
        return ['success' => false, 'message' => 'Powerstext could not send the SMS. Check the API key, sender ID, route and account balance.'];
    }
    return ['success' => true, 'message_id' => trim((string)$body)];
}

/** Send the configured five-minute OTP message using the approved DLT template. */
function trackdeskSendLoginOtp(string $mobile, string $otp): array {
    if (!preg_match('/^[0-9]{6}$/', $otp)) return ['success' => false, 'message' => 'Invalid OTP.'];
    $message = 'Dear User, use {'.$otp.'} as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech.';
    return trackdeskSendPowerstextSms($mobile, $message);
}

/** Create an in-app notification for an employee. Returns false if insertion fails. */
function trackdeskCreateNotification(mysqli $db, int $companyId, int $employeeId, int $type, string $title, string $body = '', ?string $referenceType = null, ?int $referenceId = null): bool {
    if ($companyId < 1 || $employeeId < 1 || $type < 1 || trim($title) === '') return false;
    $stmt = mysqli_prepare($db, 'INSERT INTO tbl_notification(company_id,employee_id,notif_type,title,body,ref_type,ref_id) VALUES(?,?,?,?,?,?,?)');
    if (!$stmt) return false;
    $refType = $referenceType !== null && trim($referenceType) !== '' ? $referenceType : null;
    $refId = $referenceId && $referenceId > 0 ? $referenceId : null;
    mysqli_stmt_bind_param($stmt, 'iiisssi', $companyId, $employeeId, $type, $title, $body, $refType, $refId);
    $saved = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $saved;
}
?>
