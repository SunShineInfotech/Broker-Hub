<?php
// v1_api/house_detail.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('house_detail', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('house_detail', ['status' => 'error', 'message' => 'No data received'], 400);
}

$type       = isset($postData['type'])       ? intval($postData['type'])       : 0;
$company_id = isset($postData['company_id']) ? intval($postData['company_id']) : 0;
$id         = isset($postData['id'])         ? intval($postData['id'])         : 0;
$site_id    = isset($postData['site_id'])    ? intval($postData['site_id'])    : 0;
$wing_id    = isset($postData['wing_id'])    ? intval($postData['wing_id'])    : 0;

if ($company_id <= 0) {
    sendResponse('house_detail', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'house_detail', $postData, $type, ['/units']);

switch ($type) {
    // ── UPDATE ────────────────────────────────────────────────────────────────
    case 2:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Flat ID is required']; break; }

        $checkResult = dbQ($sql, "SELECT bhk, sqft, property_type, status, booked_by_customer_id
                                  FROM tbl_house_detail
                                  WHERE id = $id AND company_id = $company_id AND is_deleted = 1");
        $oldData = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
        if (!$oldData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Flat not found'];
            break;
        }

        // If value is not sent then old value stays
        $bhk           = array_key_exists('bhk', $postData)           ? intval($postData['bhk'])           : (int)$oldData['bhk'];
        $sqft          = array_key_exists('sqft', $postData)          ? floatval($postData['sqft'])        : (float)$oldData['sqft'];
        $property_type = array_key_exists('property_type', $postData) ? intval($postData['property_type']) : (int)$oldData['property_type'];
        $status        = array_key_exists('status', $postData)        ? intval($postData['status'])        : (int)$oldData['status'];

        if ($property_type < 1 || $property_type > 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Property type is not valid'];    break; }
        if ($bhk < 0)                                 { $code = 400; $response = ['status' => 'error', 'message' => 'BHK is not valid'];              break; }
        if ($sqft <= 0)                               { $code = 400; $response = ['status' => 'error', 'message' => 'SQFT must be greater than 0'];   break; }
        if ($status != 1 && $status != 2)             { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];           break; }

        if ((int)$oldData['booked_by_customer_id'] > 0 && $status == 1) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'A booked unit cannot be marked available until its booking is cancelled'];
            break;
        }

        $query = "UPDATE tbl_house_detail
                  SET bhk           = $bhk,
                      sqft          = $sqft,
                      property_type = $property_type,
                      status        = $status,
                      updated_at    = NOW()
                  WHERE id = $id AND company_id = $company_id AND is_deleted = 1";

        if (dbQ($sql, $query)) {
            $response = ['status' => 'success', 'message' => 'House details updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update flat'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $where = "company_id = $company_id AND is_deleted = 1";
        if ($site_id > 0) { $where .= " AND site_id = $site_id"; }
        if ($wing_id > 0) { $where .= " AND wing_id = $wing_id"; }

        $result = dbQ($sql, "SELECT id, company_id, site_id, wing_id, wing_name, floor_no, flat_no, property_type, bhk, sqft, status, booked_by_customer_id
                             FROM tbl_house_detail
                             WHERE $where
                             ORDER BY site_id, wing_name, floor_no, flat_no");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load house details'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Flat ID is required']; break; }

        $checkResult = dbQ($sql, "SELECT booked_by_customer_id FROM tbl_house_detail WHERE id = $id AND company_id = $company_id AND is_deleted = 1 LIMIT 1");
        $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
        if (!$oldData) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Flat not found'];
            break;
        }
        if (!empty($oldData['booked_by_customer_id'])) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'A booked unit cannot be deleted'];
            break;
        }

        if (dbQ($sql, "UPDATE tbl_house_detail SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND company_id = $company_id AND is_deleted = 1")) {
            $response = ['status' => 'success', 'message' => 'Flat deleted'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete flat'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('house_detail', "Invalid request type: $type");
}

sendResponse('house_detail', $response, $code);
?>
