<?php
/** Shared TrackDesk API helpers. Add reusable backend helpers in this file. */

// Powerstext credentials (keep server-side only).
if (!defined('POWERSTEXT_AUTHENTIC_KEY')) define('POWERSTEXT_AUTHENTIC_KEY', '3338747261636b6465736b3130301797690211');
if (!defined('POWERSTEXT_SENDER_ID'))     define('POWERSTEXT_SENDER_ID', 'DISSEN');
if (!defined('POWERSTEXT_SMS_URL'))       define('POWERSTEXT_SMS_URL', 'http://sms1.powerstext.in/http-tokenkeyapi.php');

/**
 * Send an SMS via Powerstext and log it into tbl_sms.
 *
 * Signature: sendsms(number, var1, var2, var3, var4, type)
 *
 * @param mysqli $db
 * @param string $number 10-digit mobile number
 * @param string $var1   Placeholder 1 (for type 1 this is the OTP)
 * @param string $var2   Placeholder 2
 * @param string $var3   Placeholder 3
 * @param string $var4   Placeholder 4
 * @param int    $type   Template type (1 = login OTP / Brokerhub)
 *
 * @return array{success:bool,message:string,response?:string,message_id?:string}
 */
function sendsms(mysqli $db, string $number, string $var1 = '', string $var2 = '', string $var3 = '', string $var4 = '', int $type = 1): array
{
    $number = trim($number);
    if (!preg_match('/^[0-9]{10}$/', $number)) {
        return ['success' => false, 'message' => 'Invalid mobile number.'];
    }

    $templateId = '';
    $message    = '';

    // ---- Template switch by type ----
    switch ($type) {
        case 1:
            $templateId = '1677100000000402532';
            $message    = 'Dear User, use ' . $var1 . ' for Brokerhub as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech. DE';
            break;

        // Add more templates here in future:
        // case 2:
        //     $templateId = '...';
        //     $message    = '...' . $var1 . '...';
        //     break;

        default:
            return ['success' => false, 'message' => 'Unsupported SMS type.'];
    }

    $authenticKey = trim((string)(getenv('POWERSTEXT_AUTHENTIC_KEY') ?: POWERSTEXT_AUTHENTIC_KEY));
    $senderId     = trim((string)(getenv('POWERSTEXT_SENDER_ID') ?: POWERSTEXT_SENDER_ID));
    if ($authenticKey === '') {
        return ['success' => false, 'message' => 'Powerstext authentic key is missing.'];
    }

    // Build the request URL.
    $query = http_build_query([
        'authentic-key' => $authenticKey,
        'senderid'      => $senderId,
        'route'         => '1',
        'number'        => $number,
        'message'       => $message,
        'templateid'    => $templateId,
    ], '', '&', PHP_QUERY_RFC3986);

    $url = POWERSTEXT_SMS_URL . '?' . $query;

    // ---- Send via cURL ----
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_USERAGENT      => 'TrackDesk/1.0',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ]);
    $response  = curl_exec($ch);
    $curlErr   = curl_error($ch);
    $httpCode  = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        $response = 'cURL error: ' . $curlErr;
    }
    $responseStr = trim((string)$response);

    // ---- Log every attempt to tbl_sms ----
    $safeType     = (int)$type;
    $safeMessage  = mysqli_real_escape_string($db, $message);
    $safeNumber   = mysqli_real_escape_string($db, $number);
    $safeResponse = mysqli_real_escape_string($db, $responseStr);
    $safeUrl      = mysqli_real_escape_string($db, $url);

    @mysqli_query(
        $db,
        "INSERT INTO tbl_sms(type, message, number, response, message_url)
         VALUES ($safeType, '$safeMessage', '$safeNumber', '$safeResponse', '$safeUrl')"
    );

    // ---- Decide success ----
    $isError = (bool)preg_match('/\b(error|failed|invalid|unauthorized|insufficient|not\s+sent)\b/i', $responseStr);
    $success = ($response !== false && !$isError && ($httpCode === 0 || ($httpCode >= 200 && $httpCode < 300)));

    if (!$success) {
        return [
            'success'  => false,
            'message'  => 'SMS could not be sent.',
            'response' => $responseStr,
        ];
    }

    return [
        'success'    => true,
        'message'    => 'SMS sent successfully.',
        'message_id' => $responseStr,
        'response'   => $responseStr,
    ];
}

/** Create an in-app notification for an employee. Returns false if insertion fails. */
function trackdeskCreateNotification(mysqli $db, int $companyId, int $employeeId, int $type, string $title, string $body = '', ?string $referenceType = null, ?int $referenceId = null): bool
{
    if ($companyId < 1 || $employeeId < 1 || $type < 1 || trim($title) === '') return false;
    $stmt = mysqli_prepare($db, 'INSERT INTO tbl_notification(company_id,employee_id,notif_type,title,body,ref_type,ref_id) VALUES(?,?,?,?,?,?,?)');
    if (!$stmt) return false;
    $refType = $referenceType !== null && trim($referenceType) !== '' ? $referenceType : null;
    $refId   = $referenceId && $referenceId > 0 ? $referenceId : null;
    mysqli_stmt_bind_param($stmt, 'iiisssi', $companyId, $employeeId, $type, $title, $body, $refType, $refId);
    $saved = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $saved;
}
?>