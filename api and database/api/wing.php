<?php
// v1_api/wing.php
require_once 'dbconnection.php';

// 1 = A, 2 = B ... 26 = Z, 27 = AA, 28 = AB
function wingCode($number) {
    $wing_code = '';
    while ($number > 0) {
        $number--;
        $wing_code = chr(65 + ($number % 26)) . $wing_code;
        $number    = intdiv($number, 26);
    }
    return $wing_code;
}

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('wing', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('wing', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('wing', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type            = isset($postData['type'])            ? intval($postData['type'])            : 0;
$id              = isset($postData['id'])              ? intval($postData['id'])              : 0;
$company_id      = isset($postData['company_id'])      ? intval($postData['company_id'])      : 0;
$employee_id     = isset($postData['employee_id'])     ? intval($postData['employee_id'])     : 0;
$site_id         = isset($postData['site_id'])         ? intval($postData['site_id'])         : 0;
$wing_name       = isset($postData['name'])            ? trim($postData['name'])              : '';
$total_floors    = isset($postData['total_floors'])    ? intval($postData['total_floors'])    : 0;
$units_per_floor = isset($postData['units_per_floor']) ? intval($postData['units_per_floor']) : 0;
$has_lift        = isset($postData['has_lift'])        ? intval($postData['has_lift'])        : 0;
$status          = isset($postData['status'])          ? intval($postData['status'])          : 1;

if ($company_id <= 0) {
    sendResponse('wing', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
    sendResponse('wing', ['status' => 'error', 'message' => 'Active company not found'], 403);
}

$created_value = $employee_id > 0 ? $employee_id : 'NULL';

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'wing', $postData, $type, ['/wings', '/projects'], [1 => 'add', 2 => 'edit', 4 => 'delete', 5 => 'add']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)           { $code = 400; $response = ['status' => 'error', 'message' => 'Wing ID is required'];                     break; }
        if ($site_id <= 0)                    { $code = 400; $response = ['status' => 'error', 'message' => 'Site is required'];                        break; }
        if ($wing_name === '')                { $code = 400; $response = ['status' => 'error', 'message' => 'Wing name is required'];                   break; }
        if (mb_strlen($wing_name) > 100)      { $code = 400; $response = ['status' => 'error', 'message' => 'Wing name can be maximum 100 characters']; break; }
        if ($total_floors < 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'Total floors is not valid'];               break; }
        if ($units_per_floor < 0)             { $code = 400; $response = ['status' => 'error', 'message' => 'Units per floor is not valid'];            break; }
        if ($has_lift != 0 && $has_lift != 1) { $code = 400; $response = ['status' => 'error', 'message' => 'Lift value is not valid'];                 break; }
        if ($status != 1 && $status != 2)     { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                     break; }

        $siteResult = dbQ($sql, "SELECT id FROM tbl_site WHERE id = $site_id AND company_id = $company_id AND is_deleted = 1");
        if (!$siteResult || mysqli_num_rows($siteResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Site not found for this company'];
            break;
        }

        $wing_name = mysqli_real_escape_string($sql, $wing_name);

        if ($type == 1) {
            $query = "INSERT INTO tbl_wing
                        (company_id, site_id, name, total_floors, units_per_floor,
                         has_lift, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $site_id, '$wing_name', $total_floors, $units_per_floor,
                         $has_lift, $status, $created_value, 1)";
        } else {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_wing WHERE id = $id AND company_id = $company_id AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Wing not found'];
                break;
            }

            $updated_clause = $employee_id > 0 ? ", updated_by = $employee_id" : '';

            $query = "UPDATE tbl_wing
                      SET site_id         = $site_id,
                          name            = '$wing_name',
                          total_floors    = $total_floors,
                          units_per_floor = $units_per_floor,
                          has_lift        = $has_lift,
                          status          = $status,
                          updated_at      = NOW()
                          $updated_clause
                      WHERE id = $id AND company_id = $company_id AND is_deleted = 1";
        }

        if (dbQ($sql, $query)) {
            if ($type == 1) {
                $id = mysqli_insert_id($sql);
            }

            $result = dbQ($sql, "SELECT id, company_id, site_id, name, total_floors, units_per_floor, has_lift, status,
                                        created_by, updated_by, created_at, updated_at, is_deleted
                                 FROM tbl_wing
                                 WHERE id = $id AND company_id = $company_id");

            $code     = $type == 1 ? 201 : 200;
            $response = [
                'status'  => 'success',
                'message' => $type == 1 ? 'Wing added' : 'Wing updated',
                'data'    => mysqli_fetch_assoc($result),
            ];
        } else {
            if (mysqli_errno($sql) == 1062) {
                $code     = 409;
                $response = ['status' => 'error', 'message' => 'Wing already exists'];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Could not save wing'];
            }
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $result = dbQ($sql, "SELECT w.id, w.company_id, w.site_id, w.name, w.total_floors, w.units_per_floor, w.has_lift, w.status,
                                    w.created_by, w.updated_by, w.created_at, w.updated_at, w.is_deleted, s.name AS site_name
                             FROM tbl_wing w
                             JOIN tbl_site s ON s.id = w.site_id
                             WHERE w.company_id = $company_id AND w.is_deleted = 1
                             ORDER BY s.name, w.name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Could not load wings'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Wing ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_wing SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND company_id = $company_id AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Could not delete wing'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Wing not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Wing soft deleted'];
        }
        break;

    // ── GENERATE WINGS AND FLATS ──────────────────────────────────────────────
    case 5:
        $total_wings     = isset($postData['total_wings'])     ? intval($postData['total_wings'])     : 0;
        $flats_per_floor = isset($postData['flats_per_floor']) ? intval($postData['flats_per_floor']) : 0;
        $bhk             = isset($postData['bhk'])             ? intval($postData['bhk'])             : 0;
        $sqft            = isset($postData['sqft'])            ? floatval($postData['sqft'])          : 0;
        $property_type   = isset($postData['property_type'])   ? intval($postData['property_type'])   : 0;
        $total_flats     = $total_wings * $total_floors * $flats_per_floor;

        if ($site_id <= 0)                                    { $code = 400; $response = ['status' => 'error', 'message' => 'Site is required'];                         break; }
        if ($total_wings < 1 || $total_wings > 200)           { $code = 400; $response = ['status' => 'error', 'message' => 'Total wings must be 1 to 200'];             break; }
        if ($total_floors < 1 || $total_floors > 200)         { $code = 400; $response = ['status' => 'error', 'message' => 'Total floors must be 1 to 200'];            break; }
        if ($flats_per_floor < 1 || $flats_per_floor > 200)   { $code = 400; $response = ['status' => 'error', 'message' => 'Flats per floor must be 1 to 200'];         break; }
        if ($total_flats > 100000)                            { $code = 400; $response = ['status' => 'error', 'message' => 'Maximum 100,000 flats can be generated'];   break; }
        if ($property_type < 1 || $property_type > 4)         { $code = 400; $response = ['status' => 'error', 'message' => 'Property type is not valid'];               break; }
        if ($bhk < 0)                                         { $code = 400; $response = ['status' => 'error', 'message' => 'BHK is not valid'];                         break; }
        if ($sqft <= 0)                                       { $code = 400; $response = ['status' => 'error', 'message' => 'SQFT must be greater than 0'];              break; }

        $siteResult = dbQ($sql, "SELECT id, property_type FROM tbl_site WHERE id = $site_id AND company_id = $company_id AND is_deleted = 1");
        $site       = $siteResult ? mysqli_fetch_assoc($siteResult) : null;
        if (!$site) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Site not found for this company'];
            break;
        }
        if ($site['property_type'] !== null && $site['property_type'] != $property_type) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Selected type does not match the site type'];
            break;
        }

        // Wing names which are already used in this site
        $used_names = [];
        $result = dbQ($sql, "SELECT name FROM tbl_wing WHERE site_id = $site_id AND is_deleted = 1");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $used_names[] = strtoupper(trim($row['name']));
            }
        }

        // Take next free names: A, B, C ...
        $new_names = [];
        $number    = 1;
        while (count($new_names) < $total_wings) {
            $wing_code = wingCode($number);
            if (!in_array($wing_code, $used_names)) {
                $new_names[] = $wing_code;
            }
            $number++;
        }

        mysqli_begin_transaction($sql);

        $ok       = true;
        $wing_ids = [];
        foreach ($new_names as $new_name) {
            $ok = dbQ($sql, "INSERT INTO tbl_wing
                               (company_id, site_id, name, total_floors, units_per_floor,
                                has_lift, status, created_by, is_deleted)
                             VALUES
                               ($company_id, $site_id, '$new_name', $total_floors, $flats_per_floor,
                                1, 1, $created_value, 1)");
            if (!$ok) { break; }

            $wing_id    = mysqli_insert_id($sql);
            $wing_ids[] = $wing_id;

            // Flat number = floor + flat: 101, 102 ... 201, 202
            $flats = [];
            for ($floor = 1; $floor <= $total_floors; $floor++) {
                for ($flat = 1; $flat <= $flats_per_floor; $flat++) {
                    $flat_no = sprintf('%d%02d', $floor, $flat);
                    $flats[] = "($company_id, $site_id, $wing_id, '$new_name', $floor, '$flat_no', $property_type, $bhk, $sqft, 1, $created_value, 1)";
                }
            }

            // 500 flats in 1 query, so big site is also fast
            foreach (array_chunk($flats, 500) as $flat_rows) {
                $ok = dbQ($sql, "INSERT INTO tbl_house_detail
                                   (company_id, site_id, wing_id, wing_name, floor_no, flat_no,
                                    property_type, bhk, sqft, status, created_by, is_deleted)
                                 VALUES " . implode(",\n", $flat_rows));
                if (!$ok) { break 2; }
            }
        }

        if ($ok) {
            mysqli_commit($sql);
            $code     = 201;
            $response = [
                'status'  => 'success',
                'message' => 'Wings and house details generated',
                'data'    => ['wing_ids' => $wing_ids, 'wing_count' => count($wing_ids), 'flat_count' => $total_flats],
            ];
        } else {
            mysqli_rollback($sql);
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Could not generate wings and house details. Check that the house details database migration is applied and that unused wing names are available.'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('wing', "Invalid request type: $type");
}

sendResponse('wing', $response, $code);
?>
