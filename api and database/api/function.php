<?php
// v1_api/function.php
// Common functions: response, input check, query log, session, upload, SMS, notification

/* ============================================
   UPLOAD SETTINGS - change only here
   ============================================ */
$UPLOAD_PATH = __DIR__ . '/../uploadfiles/';

// Allowed file types. jpg / JPG / Jpg all are same.
$UPLOAD_TYPES = [
    'image'     => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
    'video'     => ['mp4', 'mov', 'avi', 'mkv', 'webm', '3gp'],
    'document'  => ['pdf', 'xls', 'xlsx', 'csv', 'doc', 'docx', 'ppt', 'pptx', 'txt'],
    'pdf_image' => ['pdf', 'jpg', 'jpeg', 'png', 'webp'],
];

$UPLOAD_MAX_MB        = 200;    // Only for video and document. Image has no limit, we compress it
$IMAGE_MAX_SIZE       = 2560;   // Longest side in pixel. Bigger image is resized
$IMAGE_QUALITY        = 85;     // JPG and WEBP quality
$IMAGE_COMPRESS_ABOVE = 200;    // Image smaller than this KB is saved as it is

/* ============================================
   SMS SETTINGS
   ============================================ */
if (!defined('POWERSTEXT_AUTHENTIC_KEY')) define('POWERSTEXT_AUTHENTIC_KEY', '3338747261636b6465736b3130301797690211');
if (!defined('POWERSTEXT_SENDER_ID'))     define('POWERSTEXT_SENDER_ID', 'DISSEN');
if (!defined('POWERSTEXT_SMS_URL'))       define('POWERSTEXT_SMS_URL', 'http://sms1.powerstext.in/http-tokenkeyapi.php');

/* ============================================
   RESPONSE - save in log and send JSON
   ============================================ */
function sendResponse($apiName, $response, $code = 200) {
    global $sql;

    http_response_code($code);
    logResponse($apiName, $response);
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    mysqli_close($sql);
    exit;
}

/* ============================================
   INPUT CHECK - no script and no query allowed
   ============================================ */
function isBadInput($value) {
    $patterns = [
        // Script
        '/<\s*\/?\s*(script|iframe|object|embed|svg|style)\b/i',
        '/<[^>]+\son\w+\s*=/i',
        '/javascript\s*:/i',
        '/<\?(php|=)/i',

        // Query
        '/\bunion\s+(all\s+)?select\b/i',
        '/\bselect\b.+\bfrom\s+`?(tbl_|information_schema|mysql\.)/is',
        '/\binsert\s+into\s+`?tbl_/i',
        '/\bdelete\s+from\s+`?tbl_/i',
        '/\bupdate\s+`?tbl_\w+`?\s+set\b/i',
        '/\b(drop|truncate|alter)\s+(table|database)\b/i',
        '/[\'"]\s*(or|and)\s+[\'"\d][^=]*=/i',
        '/\b(sleep|benchmark|load_file)\s*\(/i',
        '/\binto\s+(outfile|dumpfile)\b/i',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $value)) {
            return true;
        }
    }
    return false;
}

/**
 * Check all posted data.
 * Return '' when data is okay, otherwise return name of the wrong field.
 */
function checkInput($data) {
    foreach ($data as $key => $value) {
        // Password can have any character. It is never saved directly
        if ($key === 'password' || $key === 'otp') {
            continue;
        }

        if (is_array($value)) {
            $bad_field = checkInput($value);
            if ($bad_field != '') {
                return is_int($key) || is_numeric($bad_field) ? ucwords(str_replace('_', ' ', $key)) : $bad_field;
            }
        } elseif (is_string($value) && isBadInput($value)) {
            return ucwords(str_replace('_', ' ', $key));
        }
    }
    return '';
}

function inputClean($value, $maxLen = 0) {
    if (is_array($value)) return null;

    $value = trim((string)$value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);

    if (isBadInput($value)) return null;
    if ($maxLen > 0 && strlen($value) > $maxLen) return null;
    return $value;
}

function inputSql($value, $maxLen = 0) {
    global $sql;

    $clean = inputClean($value, $maxLen);
    if ($clean === null) return null;
    return mysqli_real_escape_string($sql, $clean);
}

/** Check date is proper YYYY-MM-DD */
function isValidDate($value) {
    $d = DateTime::createFromFormat('!Y-m-d', (string)$value);
    return $d && $d->format('Y-m-d') === (string)$value;
}

/** Check date time starts with proper YYYY-MM-DD */
function isValidDateTime($value) {
    return isValidDate(substr($value, 0, 10)) && strtotime($value) !== false;
}

/* ============================================
   QUERY - every query is saved in API log file
   ============================================ */

/** Private value (password, PAN, bank account) will not show in query log */
function logHide($value) {
    if ((string)$value !== '') {
        $GLOBALS['LOG_HIDE_VALUES'][] = (string)$value;
    }
}

function dbQ($db, $query) {
    $apiName  = $GLOBALS['CURRENT_API'] ?? 'general';
    $logQuery = $query;

    foreach ($GLOBALS['LOG_HIDE_VALUES'] ?? [] as $hide) {
        $logQuery = str_replace("'" . $hide . "'", "'[REDACTED]'", $logQuery);
    }

    logMessage($apiName, "SQL: $logQuery", 'QUERY');
    $result = mysqli_query($db, $query);

    if (!$result) {
        logMessage($apiName, "SQL_ERROR: " . mysqli_error($db) . "\nSQL: $logQuery", 'ERROR');
    }
    return $result;
}

/* ============================================
   SESSION AND PERMISSION
   ============================================ */

/** Active employee of active company. Return row or null */
function getActiveEmployee($sql, $company_id, $employee_id) {
    $result = dbQ($sql, "SELECT e.id, e.company_id, e.role_id, e.is_owner, r.level
                         FROM tbl_employee e
                         JOIN tbl_company c ON c.id = e.company_id
                         LEFT JOIN tbl_role r ON r.id = e.role_id
                         WHERE e.id = $employee_id
                           AND e.company_id = $company_id
                           AND e.status = 1
                           AND e.is_deleted = 1
                           AND c.status = 1
                           AND c.is_deleted = 1
                         LIMIT 1");
    return $result ? mysqli_fetch_assoc($result) : null;
}

/** View / add / edit / delete permission. Owner has all permission */
function getPermission($sql, $employee, $module) {
    if ((int)$employee['is_owner'] === 1) {
        return ['can_view' => true, 'can_add' => true, 'can_edit' => true, 'can_delete' => true];
    }

    $role_id = (int)$employee['role_id'];
    $result  = dbQ($sql, "SELECT can_view, can_add, can_edit, can_delete
                          FROM tbl_role_permission
                          WHERE role_id = $role_id AND module = '$module'
                          LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;

    // No role permission for this module: use the pages given to the employee
    if (!$row) {
        $pages = [
            'leads'        => ['/leads', '/my-leads'],
            'lead_sources' => ['/lead-sources'],
            'followups'    => ['/follow-ups', '/my-follow-ups', '/todays-follow-ups'],
            'tasks'        => ['/tasks', '/my-tasks'],
            'todos'        => ['/todos', '/my-todos'],
            'notices'      => ['/notices'],
            'attendance'   => ['/attendance', '/my-attendance', '/todays-attendance', '/attendance-report'],
            'finance'      => ['/finance', '/finance-dashboard', '/finance-accounts', '/finance-statement', '/expenses', '/expense-categories'],
        ];
        $allowed = false;
        if (isset($pages[$module])) {
            $employee_id = (int)$employee['id'];
            $keys = "'" . implode("','", $pages[$module]) . "'";
            $pageResult = dbQ($sql, "SELECT MAX(can_add) AS can_add, MAX(can_edit) AS can_edit, MAX(can_delete) AS can_delete, COUNT(*) AS total
                                     FROM tbl_employee_permission
                                     WHERE employee_id = $employee_id AND can_view = 1 AND module IN ($keys)");
            $page = $pageResult ? mysqli_fetch_assoc($pageResult) : null;
            if ($page && (int)$page['total'] > 0) {
                return [
                    'can_view'   => true,
                    'can_add'    => $page['can_add'] === null || (int)$page['can_add'] === 1,
                    'can_edit'   => $page['can_edit'] === null || (int)$page['can_edit'] === 1,
                    'can_delete' => $page['can_delete'] === null || (int)$page['can_delete'] === 1,
                ];
            }
        }
        return ['can_view' => $allowed, 'can_add' => false, 'can_edit' => false, 'can_delete' => false];
    }

    return [
        'can_view'   => (int)($row['can_view'] ?? 0) === 1,
        'can_add'    => (int)($row['can_add'] ?? 0) === 1,
        'can_edit'   => (int)($row['can_edit'] ?? 0) === 1,
        'can_delete' => (int)($row['can_delete'] ?? 0) === 1,
    ];
}

/* Stop the request when the employee has no add / edit / delete right on these pages.
   $actions maps request type to 'add', 'edit' or 'delete'. Owners always pass.
   Rights saved before actions existed (NULL) are allowed. */
function requirePageAction($sql, $apiName, $postData, $type, $pages, $actions = [1 => 'add', 2 => 'edit', 4 => 'delete']) {
    if (!isset($actions[$type])) return;
    $action  = $actions[$type];
    $actorId = apiActorId($postData);
    if ($actorId <= 0) return;

    $result = dbQ($sql, "SELECT is_owner FROM tbl_employee WHERE id = $actorId LIMIT 1");
    $actor  = $result ? mysqli_fetch_assoc($result) : null;
    if (!$actor || (int)$actor['is_owner'] === 1) return;

    $column = 'can_' . $action;
    $keys   = "'" . implode("','", array_map(fn($p) => mysqli_real_escape_string($sql, $p), (array)$pages)) . "'";
    $result = dbQ($sql, "SELECT 1 FROM tbl_employee_permission
                         WHERE employee_id = $actorId AND can_view = 1 AND module IN ($keys)
                           AND ($column IS NULL OR $column = 1)
                         LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) return;

    sendResponse($apiName, ['status' => 'error', 'message' => "You do not have permission to $action here"], 403);
}

/* ============================================
   UPLOAD - single function for all files
   ============================================
   $file     = $_FILES['image']
   $folder   = folder name inside uploadfiles. It is created if not available
   $userTag  = user or record details for file name, like 'emp12'
   $fileType = 'image', 'video', 'document', 'pdf_image' or 'all'

   $upload = uploadImage($_FILES['photo'], 'employee', 'emp12', 'image');
   if (!$upload['ok']) { show $upload['error'] }
   save $upload['name'] in database   (emp12_20261223_205200_a1b2c3.jpg)
*/
function uploadImage($file, $folder, $userTag = 'u', $fileType = 'all') {
    global $UPLOAD_PATH, $UPLOAD_TYPES, $UPLOAD_MAX_MB;

    // Which extensions are allowed
    if ($fileType === 'all') {
        $allowed = array_merge($UPLOAD_TYPES['image'], $UPLOAD_TYPES['video'], $UPLOAD_TYPES['document']);
    } else {
        $allowed = $UPLOAD_TYPES[$fileType] ?? [];
    }

    // PHP upload error
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return uploadError('Please choose a file to upload');
    }
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        return uploadError('File is bigger than server limit ' . ini_get('upload_max_filesize'));
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return uploadError('File is not uploaded properly. Please try again');
    }
    if ($file['size'] <= 0) {
        return uploadError('Selected file is empty');
    }

    // Check extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return uploadError('This file type is not allowed. Allowed: ' . strtoupper(implode(', ', $allowed)));
    }

    $is_image = in_array($ext, $UPLOAD_TYPES['image']);

    if ($is_image) {
        // Check it is a real image, and use its real extension
        $info       = @getimagesize($file['tmp_name']);
        $real_types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];

        if (!$info || !isset($real_types[$info[2]])) {
            return uploadError('Selected file is not a valid image');
        }
        $ext  = $real_types[$info[2]];
        $mime = $info['mime'];
    } else {
        if ($file['size'] > $UPLOAD_MAX_MB * 1024 * 1024) {
            return uploadError('File is too large. Maximum ' . $UPLOAD_MAX_MB . ' MB allowed');
        }

        // Check file is not a script with changed name
        $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $start = file_get_contents($file['tmp_name'], false, null, 0, 2048);

        if (preg_match('/php|html|javascript|executable|x-dosexec|shellscript/i', $mime) || preg_match('/<\?php|<\s*script/i', $start)) {
            return uploadError('This file is not safe to upload');
        }
        if ($ext === 'pdf' && $mime !== 'application/pdf') {
            return uploadError('Selected file is not a valid PDF');
        }
    }

    // Create folder
    $folder = trim(preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder), '/');
    if ($folder == '') {
        return uploadError('Upload folder is missing');
    }

    $upload_dir = $UPLOAD_PATH . $folder . '/';
    if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true) && !is_dir($upload_dir)) {
        return uploadError('Could not create the upload folder');
    }

    // PHP files can not run from upload folder
    if (!file_exists($UPLOAD_PATH . '.htaccess')) {
        file_put_contents($UPLOAD_PATH . '.htaccess', "Options -Indexes\n<FilesMatch \"(?i)\\.(php|phtml|phar|cgi|pl|sh)\">\nRequire all denied\n</FilesMatch>\n");
    }

    // File name = user details + date time + random
    $tag  = substr(preg_replace('/[^a-zA-Z0-9_]/', '_', $userTag), 0, 30);
    $name = ($tag != '' ? $tag : 'u') . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $upload_dir . $name)) {
        return uploadError('File could not be saved. Please try again');
    }

    if ($is_image) {
        compressImage($upload_dir . $name, $ext);
    }

    clearstatcache();
    logMessage($GLOBALS['CURRENT_API'] ?? 'general', "FILE UPLOADED: $folder/$name\nOLD SIZE: " . $file['size'] . "\nNEW SIZE: " . filesize($upload_dir . $name), 'UPLOAD');

    return ['ok' => true, 'name' => $name, 'folder' => $folder, 'url' => '../uploadfiles/' . $folder . '/' . $name, 'mime' => $mime];
}

/** Multiple files (images[]) → list of single files, so each file can go in uploadImage() */
function getUploadFiles($field) {
    if (!isset($_FILES[$field])) {
        return [];
    }

    // Only 1 file is sent
    if (!is_array($_FILES[$field]['name'])) {
        return $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE ? [] : [$_FILES[$field]];
    }

    $files = [];
    foreach ($_FILES[$field]['name'] as $i => $name) {
        if ($_FILES[$field]['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $files[] = [
            'name'     => $name,
            'type'     => $_FILES[$field]['type'][$i],
            'tmp_name' => $_FILES[$field]['tmp_name'][$i],
            'error'    => $_FILES[$field]['error'][$i],
            'size'     => $_FILES[$field]['size'][$i],
        ];
    }
    return $files;
}

/** When all files together are bigger than server limit, PHP gives empty $_POST */
function checkPostSize($apiName) {
    $is_form = stripos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') !== false;

    if ($is_form && empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        sendResponse($apiName, ['status' => 'error', 'message' => 'Files are bigger than server limit ' . ini_get('post_max_size')], 413);
    }
}

function uploadError($message) {
    logMessage($GLOBALS['CURRENT_API'] ?? 'general', "UPLOAD ERROR: $message", 'ERROR');
    return ['ok' => false, 'error' => $message];
}

/**
 * Compress image on same path.
 * If image can not be compressed, or new file is not smaller, original image stays.
 */
function compressImage($path, $ext) {
    global $IMAGE_MAX_SIZE, $IMAGE_QUALITY, $IMAGE_COMPRESS_ABOVE;

    // GIF can have animation, so we do not touch it
    if ($ext === 'gif' || !function_exists('imagecreatetruecolor')) {
        return false;
    }

    $info = @getimagesize($path);
    if (!$info) {
        return false;
    }

    $width    = $info[0];
    $height   = $info[1];
    $old_size = filesize($path);
    $longest  = max($width, $height);

    if ($old_size < $IMAGE_COMPRESS_ABOVE * 1024 && $longest <= $IMAGE_MAX_SIZE) {
        return false;
    }

    // Very big image needs too much server memory, so save it as it is
    if ($width * $height > 60000000) {
        return false;
    }
    @ini_set('memory_limit', '512M');

    if ($ext === 'jpg') {
        $image = @imagecreatefromjpeg($path);
    } elseif ($ext === 'png') {
        $image = @imagecreatefrompng($path);
    } else {
        $image = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
    }
    if (!$image) {
        return false;
    }

    // Resize only when image is very big
    if ($longest > $IMAGE_MAX_SIZE) {
        $new_width  = max(1, (int)round($width * $IMAGE_MAX_SIZE / $longest));
        $new_height = max(1, (int)round($height * $IMAGE_MAX_SIZE / $longest));
        $new_image  = imagecreatetruecolor($new_width, $new_height);

        // Keep transparent background
        imagealphablending($new_image, false);
        imagesavealpha($new_image, true);
        imagecopyresampled($new_image, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        $image = $new_image;
    }

    // Mobile photo: keep it straight
    if ($ext === 'jpg' && function_exists('exif_read_data')) {
        $exif   = @exif_read_data($path);
        $rotate = [3 => 180, 6 => -90, 8 => 90];
        $angle  = $rotate[$exif['Orientation'] ?? 0] ?? 0;
        if ($angle != 0) {
            $image = imagerotate($image, $angle, 0);
        }
    }

    $temp = $path . '.tmp';
    if ($ext === 'jpg') {
        imageinterlace($image, true);
        $saved = imagejpeg($image, $temp, $IMAGE_QUALITY);
    } elseif ($ext === 'png') {
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $saved = imagepng($image, $temp, 9);
    } else {
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $saved = imagewebp($image, $temp, $IMAGE_QUALITY);
    }

    if ($saved && filesize($temp) > 0 && filesize($temp) < $old_size) {
        return rename($temp, $path);
    }

    @unlink($temp);
    return false;
}

function deleteImage($folder, $name) {
    global $UPLOAD_PATH;

    if (!$name) return false;

    $path = $UPLOAD_PATH . trim((string)$folder, '/\\') . '/' . basename((string)$name);
    return is_file($path) ? unlink($path) : false;
}

/* ============================================
   SMS
   ============================================ */
function sendsms($db, $number, $var1 = '', $var2 = '', $var3 = '', $var4 = '', $type = 1) {
    $number = trim($number);
    if (!preg_match('/^[0-9]{10}$/', $number)) {
        return ['success' => false, 'message' => 'Invalid mobile number.'];
    }

    switch ($type) {
        // Login OTP
        case 1:
            $templateId = '1677100000000402532';
            $message    = 'Dear User, use ' . $var1 . ' for Brokerhub as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech. DE';
            break;

        default:
            return ['success' => false, 'message' => 'Unsupported SMS type.'];
    }

    $key       = trim((string)(getenv('POWERSTEXT_AUTHENTIC_KEY') ?: POWERSTEXT_AUTHENTIC_KEY));
    $sender_id = trim((string)(getenv('POWERSTEXT_SENDER_ID') ?: POWERSTEXT_SENDER_ID));

    if ($key === '') {
        return ['success' => false, 'message' => 'Powerstext authentic key is missing.'];
    }

    $url = POWERSTEXT_SMS_URL . '?' . http_build_query([
        'authentic-key' => $key,
        'senderid'      => $sender_id,
        'route'         => '1',
        'number'        => $number,
        'message'       => $message,
        'templateid'    => $templateId,
    ], '', '&', PHP_QUERY_RFC3986);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_USERAGENT, 'TrackDesk/1.0');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

    $result     = curl_exec($ch);
    $curl_error = curl_error($ch);
    $http_code  = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $response = $result === false ? 'cURL error: ' . $curl_error : trim((string)$result);

    // Save SMS in database. OTP message and key are hidden in log file
    $safe_message  = mysqli_real_escape_string($db, $message);
    $safe_response = mysqli_real_escape_string($db, $response);
    $safe_url      = mysqli_real_escape_string($db, $url);
    logHide($safe_message);
    logHide($safe_url);

    dbQ($db, "INSERT INTO tbl_sms
                (type, message, number, response, message_url)
              VALUES
                ($type, '$safe_message', '$number', '$safe_response', '$safe_url')");

    $has_error = preg_match('/\b(error|failed|invalid|unauthorized|insufficient|not\s+sent)\b/i', $response);
    $http_ok   = $http_code === 0 || ($http_code >= 200 && $http_code < 300);

    if ($result !== false && !$has_error && $http_ok) {
        return ['success' => true, 'message' => 'SMS sent successfully.', 'message_id' => $response, 'response' => $response];
    }
    return ['success' => false, 'message' => 'SMS could not be sent.', 'response' => $response];
}

/* ============================================
   NOTIFICATION
   ============================================ */
function trackdeskCreateNotification($db, $companyId, $employeeId, $type, $title, $body = '', $referenceType = null, $referenceId = null) {
    $companyId   = (int)$companyId;
    $employeeId  = (int)$employeeId;
    $type        = (int)$type;
    $referenceId = (int)$referenceId;

    if ($companyId < 1 || $employeeId < 1 || $type < 1 || trim($title) === '') {
        return false;
    }

    $title   = mysqli_real_escape_string($db, $title);
    $body    = mysqli_real_escape_string($db, $body);
    $refType = trim((string)$referenceType) === '' ? 'NULL' : "'" . mysqli_real_escape_string($db, $referenceType) . "'";
    $refId   = $referenceId > 0 ? $referenceId : 'NULL';

    $result = dbQ($db, "INSERT INTO tbl_notification
                          (company_id, employee_id, notif_type, title, body, ref_type, ref_id)
                        VALUES
                          ($companyId, $employeeId, $type, '$title', '$body', $refType, $refId)");
    return $result ? true : false;
}
?>
