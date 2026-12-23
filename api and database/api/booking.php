<?php
// v1_api/booking.php
require_once 'dbconnection.php';

// Cancel all changes of this booking and send error
function bookingError($message, $code) {
    global $sql;
    mysqli_rollback($sql);
    sendResponse('booking', ['status' => 'error', 'message' => $message], $code);
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('booking', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('booking', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('booking', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$company_id      = isset($postData['company_id'])      ? intval($postData['company_id'])      : 0;
$employee_id     = isset($postData['employee_id'])     ? intval($postData['employee_id'])     : 0;
$house_detail_id = isset($postData['house_detail_id']) ? intval($postData['house_detail_id']) : 0;
$name            = isset($postData['name'])            ? trim($postData['name'])              : '';
$mobile          = isset($postData['mobile'])          ? preg_replace('/\D/', '', $postData['mobile']) : '';
$email           = isset($postData['email'])           ? trim($postData['email'])             : '';

// ── REQUIRED FIELDS ───────────────────────────────────────────────────────────
if ($company_id <= 0)        { sendResponse('booking', ['status' => 'error', 'message' => 'Company ID is required'], 400); }
if ($employee_id <= 0)       { sendResponse('booking', ['status' => 'error', 'message' => 'Employee ID is required'], 400); }
if ($house_detail_id <= 0)   { sendResponse('booking', ['status' => 'error', 'message' => 'Unit is required'], 400); }
if ($name === '')            { sendResponse('booking', ['status' => 'error', 'message' => 'Customer name is required'], 400); }
if (mb_strlen($name) > 150)  { sendResponse('booking', ['status' => 'error', 'message' => 'Customer name can be maximum 150 characters'], 400); }
if ($mobile === '')          { sendResponse('booking', ['status' => 'error', 'message' => 'Mobile number is required'], 400); }
if (!preg_match('/^[0-9]{10}$/', $mobile)) { sendResponse('booking', ['status' => 'error', 'message' => 'Mobile number must be 10 digits'], 400); }
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { sendResponse('booking', ['status' => 'error', 'message' => 'Email is not valid'], 400); }
if (mb_strlen($email) > 150) { sendResponse('booking', ['status' => 'error', 'message' => 'Email can be maximum 150 characters'], 400); }

// ── CHECK COMPANY AND EMPLOYEE ────────────────────────────────────────────────
$companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
    sendResponse('booking', ['status' => 'error', 'message' => 'Active company not found'], 403);
}

$employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
    sendResponse('booking', ['status' => 'error', 'message' => 'Active employee session required'], 401);
}

$columnResult = dbQ($sql, "SHOW COLUMNS FROM tbl_house_detail LIKE 'booked_by_customer_id'");
if (!$columnResult || mysqli_num_rows($columnResult) == 0) {
    sendResponse('booking', ['status' => 'error', 'message' => 'Booking database update is required. Run booking_customer_house.sql first.'], 500);
}

$fail_message = 'Unable to complete booking. No customer or unit changes were saved.';

mysqli_begin_transaction($sql);

// ── CHECK UNIT (lock it, so 2 users can not book same unit) ───────────────────
$houseResult = dbQ($sql, "SELECT h.id, h.site_id, h.wing_id, h.wing_name, h.floor_no, h.flat_no, h.status,
                                 s.name AS site_name, s.state_id, s.city_id, s.area_id
                          FROM tbl_house_detail h
                          INNER JOIN tbl_site s ON s.id = h.site_id AND s.company_id = h.company_id
                          WHERE h.id = $house_detail_id AND h.company_id = $company_id AND h.is_deleted = 1 AND s.is_deleted = 1
                          FOR UPDATE");
if (!$houseResult) { bookingError($fail_message, 500); }

$house = mysqli_fetch_assoc($houseResult);
if (!$house)               { bookingError('Unit not found in this company', 409); }
if ($house['status'] != 1) { bookingError('This unit is no longer available', 409); }

// ── SAVE CUSTOMER ─────────────────────────────────────────────────────────────
$customerResult = dbQ($sql, "SELECT id FROM tbl_customer WHERE company_id = $company_id AND mobile = '$mobile' AND is_deleted = 1 ORDER BY id DESC LIMIT 1 FOR UPDATE");
if (!$customerResult) { bookingError($fail_message, 500); }

$customer    = mysqli_fetch_assoc($customerResult);
$name        = mysqli_real_escape_string($sql, $name);
$email_value = $email === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $email) . "'";

if ($customer) {
    $customer_id = (int)$customer['id'];

    // If email is not sent then old email stays
    $query = "UPDATE tbl_customer
              SET name        = '$name',
                  email       = COALESCE($email_value, email),
                  status      = 1,
                  assigned_to = $employee_id,
                  updated_by  = $employee_id,
                  updated_at  = NOW()
              WHERE id = $customer_id AND company_id = $company_id AND is_deleted = 1";

    if (!dbQ($sql, $query)) { bookingError($fail_message, 500); }
} else {
    $state_id    = $house['state_id'] === null ? 'NULL' : (int)$house['state_id'];
    $city_id     = $house['city_id'] === null  ? 'NULL' : (int)$house['city_id'];
    $area_id     = $house['area_id'] === null  ? 'NULL' : (int)$house['area_id'];
    $looking_for = trim($house['site_name'] . ' · ' . $house['wing_name'] . '-' . $house['flat_no']);
    $notes       = mysqli_real_escape_string($sql, 'Booked unit ' . $looking_for . ' on ' . $c_date);
    $looking_for = mysqli_real_escape_string($sql, $looking_for);

    $query = "INSERT INTO tbl_customer
                (company_id, name, mobile, email, customer_type,
                 state_id, city_id, area_id, looking_for, assigned_to,
                 notes, status, created_by, is_deleted)
              VALUES
                ($company_id, '$name', '$mobile', $email_value, 2,
                 $state_id, $city_id, $area_id, '$looking_for', $employee_id,
                 '$notes', 1, $employee_id, 1)";

    if (!dbQ($sql, $query)) { bookingError($fail_message, 500); }
    $customer_id = mysqli_insert_id($sql);
}

// ── BOOK UNIT ─────────────────────────────────────────────────────────────────
$bookResult = dbQ($sql, "UPDATE tbl_house_detail
                         SET status                = 2,
                             booked_by_customer_id = $customer_id,
                             updated_by            = $employee_id,
                             updated_at            = NOW()
                         WHERE id = $house_detail_id AND company_id = $company_id AND status = 1 AND is_deleted = 1");
if (!$bookResult || mysqli_affected_rows($sql) != 1) {
    bookingError('This unit was booked by someone else. Refresh availability and try again.', 409);
}

mysqli_commit($sql);

logMessage('booking', "Booking confirmed. employee_id=$employee_id house_detail_id=$house_detail_id customer_id=$customer_id", 'INFO');

$response = [
    'status'  => 'success',
    'message' => 'Unit booked and customer saved',
    'data'    => [
        'customer_id'     => $customer_id,
        'house_detail_id' => $house_detail_id,
        'site_id'         => (int)$house['site_id'],
        'wing_id'         => (int)$house['wing_id'],
        'flat_no'         => $house['flat_no'],
        'unit_status'     => 2,
    ],
];

sendResponse('booking', $response);
?>
