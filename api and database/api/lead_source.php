<?php
// v1_api/lead_source.php
require_once 'dbconnection.php';

$postData = json_decode(file_get_contents('php://input'), true);
logRequest('lead_source', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('lead_source', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('lead_source', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type        = isset($postData['type'])        ? intval($postData['type'])        : 0;
$company_id  = isset($postData['company_id'])  ? intval($postData['company_id'])  : 0;
$employee_id = isset($postData['employee_id']) ? intval($postData['employee_id']) : 0;
$id          = isset($postData['id'])          ? intval($postData['id'])          : 0;
$name        = isset($postData['name'])        ? trim($postData['name'])          : '';
$status      = isset($postData['status'])      ? intval($postData['status'])      : 1;

if ($company_id <= 0)  { sendResponse('lead_source', ['status' => 'error', 'message' => 'Company ID is required'], 401); }
if ($employee_id <= 0) { sendResponse('lead_source', ['status' => 'error', 'message' => 'Employee ID is required'], 401); }

$employee = getActiveEmployee($sql, $company_id, $employee_id);
if (!$employee) {
    sendResponse('lead_source', ['status' => 'error', 'message' => 'Employee or company is inactive. Sign in again.'], 401);
}

$permission = getPermission($sql, $employee, 'lead_sources');

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 1 && !$permission['can_add'])  { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to add sources'];  break; }
        if ($type == 2 && !$permission['can_edit']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to edit sources']; break; }
        if ($type == 2 && $id <= 0)                 { $code = 400; $response = ['status' => 'error', 'message' => 'Source ID is required'];                      break; }
        if ($name === '')                           { $code = 400; $response = ['status' => 'error', 'message' => 'Source name is required'];                    break; }
        if (mb_strlen($name) > 60)                  { $code = 400; $response = ['status' => 'error', 'message' => 'Source name can be maximum 60 characters'];   break; }
        if ($status != 1 && $status != 2)           { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                        break; }

        $name = mysqli_real_escape_string($sql, $name);

        $duplicateResult = dbQ($sql, "SELECT id FROM tbl_lead_source WHERE company_id = $company_id AND name = '$name' AND is_deleted IN (0, 1) AND id <> $id LIMIT 1");
        if ($duplicateResult && mysqli_num_rows($duplicateResult) > 0) {
            $code     = 409;
            $response = ['status' => 'error', 'message' => 'A source with this name already exists'];
            break;
        }

        if ($type == 1) {
            $query = "INSERT INTO tbl_lead_source
                        (company_id, name, status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$name', $status, $employee_id, 1)";

            if (dbQ($sql, $query)) {
                $response = ['status' => 'success', 'message' => 'Source added', 'data' => ['id' => mysqli_insert_id($sql)]];
            } else {
                $code     = 500;
                $response = ['status' => 'error', 'message' => 'Unable to add source'];
            }
            break;
        }

        $checkResult = dbQ($sql, "SELECT id FROM tbl_lead_source WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)");
        if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Company source not found'];
            break;
        }

        $query = "UPDATE tbl_lead_source
                  SET name       = '$name',
                      status     = $status,
                      updated_by = $employee_id
                  WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)";

        if (dbQ($sql, $query)) {
            $response = ['status' => 'success', 'message' => 'Source updated'];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to update source'];
        }
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        if (!$permission['can_view']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to view lead sources']; break; }

        $result = dbQ($sql, "SELECT id, company_id, name, status, created_at, updated_at
                             FROM tbl_lead_source
                             WHERE (company_id = $company_id OR company_id IS NULL) AND is_deleted IN (0, 1)
                             ORDER BY company_id IS NULL, name");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            $response = [
                'status'     => 'success',
                'data'       => $rows,
                'total'      => count($rows),
                'can_add'    => $permission['can_add'],
                'can_edit'   => $permission['can_edit'],
                'can_delete' => $permission['can_delete'],
            ];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load sources'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0)                   { $code = 400; $response = ['status' => 'error', 'message' => 'Source ID is required'];                        break; }
        if (!$permission['can_delete']) { $code = 403; $response = ['status' => 'error', 'message' => 'You do not have permission to delete sources']; break; }

        $result = dbQ($sql, "UPDATE tbl_lead_source SET is_deleted = 2, updated_by = $employee_id WHERE id = $id AND company_id = $company_id AND is_deleted IN (0, 1)");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete source'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Company source not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Source deleted'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('lead_source', "Invalid request type: $type");
}

sendResponse('lead_source', $response, $code);
?>
