<?php
// v1_api/reception.php
require_once 'dbconnection.php';

// JSON or FormData
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('reception', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('reception', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('reception', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type            = isset($postData['type'])            ? intval($postData['type'])        : 0;
$company_id      = isset($postData['company_id'])      ? intval($postData['company_id'])  : 0;
$employee_id     = isset($postData['employee_id'])     ? intval($postData['employee_id']) : 0;
$id              = isset($postData['id'])              ? intval($postData['id'])          : 0;
$name            = isset($postData['name'])            ? trim($postData['name'])          : '';
$mobile          = isset($postData['mobile'])          ? preg_replace('/\D/', '', $postData['mobile'])          : '';
$whatsapp_number = isset($postData['whatsapp_number']) ? preg_replace('/\D/', '', $postData['whatsapp_number']) : '';
$email           = isset($postData['email'])           ? trim($postData['email'])         : '';
$address         = isset($postData['address'])         ? trim($postData['address'])       : '';
$pincode         = isset($postData['pincode'])         ? trim($postData['pincode'])       : '';
$state_id        = isset($postData['state_id'])        ? intval($postData['state_id'])    : 0;
$city_id         = isset($postData['city_id'])         ? intval($postData['city_id'])     : 0;
$area_id         = isset($postData['area_id'])         ? intval($postData['area_id'])     : 0;
$site_id         = isset($postData['site_id'])         ? intval($postData['site_id'])     : 0;
$budget_min      = isset($postData['budget_min'])      ? trim($postData['budget_min'])    : '';
$budget_max      = isset($postData['budget_max'])      ? trim($postData['budget_max'])    : '';

if ($company_id <= 0)  { sendResponse('reception', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('reception', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
    sendResponse('reception', ['status' => 'error', 'message' => 'Employee is inactive or does not belong to this company'], 403);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'reception', $postData, $type, ['/reception'], [1 => 'add', 2 => 'edit']);

switch ($type) {
    // ── ADD VISITOR (save customer + give token) ──────────────────────────────
    case 1:
        if ($name === '')                          { $code = 400; $response = ['status' => 'error', 'message' => 'Name is required'];                    break; }
        if ($mobile === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number is required'];           break; }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Mobile number must be 10 digits'];     break; }
        if ($whatsapp_number !== '' && !preg_match('/^[0-9]{10}$/', $whatsapp_number)) { $code = 400; $response = ['status' => 'error', 'message' => 'WhatsApp number must be 10 digits']; break; }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))               { $code = 400; $response = ['status' => 'error', 'message' => 'Email is not valid'];                break; }
        if ($site_id <= 0)                         { $code = 400; $response = ['status' => 'error', 'message' => 'Site is required'];                    break; }
        if ($budget_min !== '' && (!is_numeric($budget_min) || $budget_min < 0))       { $code = 400; $response = ['status' => 'error', 'message' => 'Minimum budget is not valid'];       break; }
        if ($budget_max !== '' && (!is_numeric($budget_max) || $budget_max < 0))       { $code = 400; $response = ['status' => 'error', 'message' => 'Maximum budget is not valid'];       break; }
        if ($budget_min !== '' && $budget_max !== '' && floatval($budget_min) > floatval($budget_max)) { $code = 400; $response = ['status' => 'error', 'message' => 'Minimum budget cannot exceed maximum budget']; break; }
        if ($pincode !== '' && !preg_match('/^[0-9]{6}$/', $pincode))                  { $code = 400; $response = ['status' => 'error', 'message' => 'Pincode must be 6 digits'];          break; }

        $siteResult = dbQ($sql, "SELECT id, name, state_id, city_id, area_id FROM tbl_site WHERE id = $site_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 LIMIT 1");
        $site       = $siteResult ? mysqli_fetch_assoc($siteResult) : null;
        if (!$site) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Select an active site'];
            break;
        }

        // If location is not sent then take location of site
        if ($state_id <= 0) { $state_id = (int)$site['state_id']; }
        if ($city_id <= 0)  { $city_id  = (int)$site['city_id']; }
        if ($area_id <= 0)  { $area_id  = (int)$site['area_id']; }

        $locationResult = dbQ($sql, "SELECT a.id
                                     FROM tbl_area a
                                     JOIN tbl_city c ON c.id = a.city_id
                                     JOIN tbl_state st ON st.id = a.state_id
                                     WHERE a.id = $area_id AND a.city_id = $city_id AND a.state_id = $state_id
                                       AND a.is_deleted = 1 AND c.is_deleted = 1 AND st.is_deleted = 1
                                     LIMIT 1");
        if (!$locationResult || mysqli_num_rows($locationResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Choose a matching state, city and area'];
            break;
        }

        $name           = mysqli_real_escape_string($sql, $name);
        $site_name      = mysqli_real_escape_string($sql, $site['name']);
        $whatsapp_value = $whatsapp_number === '' ? 'NULL' : "'$whatsapp_number'";
        $email_value    = $email === ''           ? 'NULL' : "'" . mysqli_real_escape_string($sql, $email) . "'";
        $address_value  = $address === ''         ? 'NULL' : "'" . mysqli_real_escape_string($sql, $address) . "'";
        $pincode_value  = $pincode === ''         ? 'NULL' : "'$pincode'";
        $min_value      = $budget_min === ''      ? 'NULL' : floatval($budget_min);
        $max_value      = $budget_max === ''      ? 'NULL' : floatval($budget_max);

        mysqli_begin_transaction($sql);

        // Lock company, so 2 visitors can not get same token
        $ok = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id FOR UPDATE");

        // Same mobile number = same customer
        $customer_id = 0;
        if ($ok) {
            $ok = dbQ($sql, "SELECT id FROM tbl_customer WHERE company_id = $company_id AND mobile = '$mobile' AND is_deleted = 1 ORDER BY id DESC LIMIT 1 FOR UPDATE");
            if ($ok) {
                $customer    = mysqli_fetch_assoc($ok);
                $customer_id = $customer ? (int)$customer['id'] : 0;
            }
        }

        if ($ok && $customer_id > 0) {
            $ok = dbQ($sql, "UPDATE tbl_customer
                             SET name            = '$name',
                                 whatsapp_number = $whatsapp_value,
                                 email           = $email_value,
                                 state_id        = $state_id,
                                 city_id         = $city_id,
                                 area_id         = $area_id,
                                 address         = $address_value,
                                 pincode         = $pincode_value,
                                 looking_for     = '$site_name',
                                 budget_min      = $min_value,
                                 budget_max      = $max_value,
                                 assigned_to     = $employee_id,
                                 updated_by      = $employee_id
                             WHERE id = $customer_id AND company_id = $company_id");
        } elseif ($ok) {
            $ok = dbQ($sql, "INSERT INTO tbl_customer
                               (company_id, name, mobile, whatsapp_number, email, customer_type,
                                state_id, city_id, area_id, address, pincode, looking_for,
                                budget_min, budget_max, preferred_location, assigned_to,
                                status, created_by, is_deleted)
                             VALUES
                               ($company_id, '$name', '$mobile', $whatsapp_value, $email_value, 2,
                                $state_id, $city_id, $area_id, $address_value, $pincode_value, '$site_name',
                                $min_value, $max_value, '$site_name', $employee_id,
                                1, $employee_id, 1)");
            if ($ok) {
                $customer_id = mysqli_insert_id($sql);
            }
        }

        // Next token of today: 001, 002, 003 ...
        $token_number = '';
        if ($ok) {
            $ok = dbQ($sql, "SELECT COALESCE(MAX(CAST(token_number AS UNSIGNED)), 0) + 1 AS next_token FROM tbl_walkin WHERE company_id = $company_id AND token_date = '$date'");
            if ($ok) {
                $tokenData    = mysqli_fetch_assoc($ok);
                $token_number = str_pad($tokenData['next_token'], 3, '0', STR_PAD_LEFT);
            }
        }

        if ($ok) {
            $ok = dbQ($sql, "INSERT INTO tbl_walkin
                               (company_id, customer_id, token_number, token_date, name, mobile, whatsapp_number,
                                email, address, pincode, interest_type, budget_min, budget_max,
                                preferred_area_id, state_id, city_id, visited_site_id, visit_at, visit_source,
                                assigned_to, remarks, status, created_by, is_deleted)
                             VALUES
                               ($company_id, $customer_id, '$token_number', '$date', '$name', '$mobile', $whatsapp_value,
                                $email_value, $address_value, $pincode_value, 1, $min_value, $max_value,
                                $area_id, $state_id, $city_id, $site_id, NOW(), 1,
                                $employee_id, 'Reception visitor', 1, $employee_id, 1)");
        }

        if ($ok) {
            $new_id = mysqli_insert_id($sql);
            mysqli_commit($sql);

            $code     = 201;
            $response = [
                'status'  => 'success',
                'message' => 'Visitor registered',
                'data'    => [
                    'id'           => $new_id,
                    'customer_id'  => $customer_id,
                    'token_number' => $token_number,
                    'token_date'   => $date,
                    'site_id'      => $site_id,
                    'site_name'    => $site['name'],
                    'visit_at'     => $c_date,
                    'status'       => 1,
                ],
            ];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to save visitor details'];
        }
        break;

    // ── MARK VISITOR AS GUIDED ────────────────────────────────────────────────
    case 2:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Visitor ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_walkin
                             SET status     = 2,
                                 assigned_to = $employee_id,
                                 guided_at  = COALESCE(guided_at, NOW()),
                                 updated_by = $employee_id,
                                 updated_at = NOW()
                             WHERE id = $id AND company_id = $company_id AND is_deleted = 1 AND status IN (1, 2)");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to mark visitor as guided'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'Visitor is no longer waiting'];
        } else {
            $result   = dbQ($sql, "SELECT id, visited_site_id, customer_id, token_number FROM tbl_walkin WHERE id = $id AND company_id = $company_id");
            $response = ['status' => 'success', 'message' => 'Visitor marked as guided', 'data' => mysqli_fetch_assoc($result)];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $result = dbQ($sql, "SELECT w.id, w.customer_id, w.token_number, w.token_date, w.name, w.mobile, w.whatsapp_number, w.email,
                                    w.address, w.pincode, w.state_id, w.city_id, w.preferred_area_id AS area_id,
                                    w.budget_min, w.budget_max, w.visited_site_id, w.visit_at, w.guided_at, w.status,
                                    s.name AS site_name, st.name AS state_name, ci.name AS city_name, a.name AS area_name,
                                    e.full_name AS assigned_name
                             FROM tbl_walkin w
                             LEFT JOIN tbl_site s ON s.id = w.visited_site_id
                             LEFT JOIN tbl_state st ON st.id = w.state_id
                             LEFT JOIN tbl_city ci ON ci.id = w.city_id
                             LEFT JOIN tbl_area a ON a.id = w.preferred_area_id
                             LEFT JOIN tbl_employee e ON e.id = w.assigned_to
                             WHERE w.company_id = $company_id AND w.is_deleted = 1 AND w.token_number IS NOT NULL
                             ORDER BY w.token_date DESC, CAST(w.token_number AS UNSIGNED) DESC, w.id DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load reception visitors'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('reception', "Invalid request type: $type");
}

sendResponse('reception', $response, $code);
?>
