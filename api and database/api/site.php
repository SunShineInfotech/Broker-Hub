<?php
// v1_api/site.php
require_once 'dbconnection.php';

// Site images, grouped by site ID
function siteImages($sql, $where) {
    $images = [];
    $result = dbQ($sql, "SELECT id, site_id, image_path, created_at FROM tbl_site_image WHERE $where ORDER BY id");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $image_name = apiUploadFilename($row['image_path']);
            $images[(int)$row['site_id']][] = [
                'id'         => $row['id'],
                'image_path' => $image_name,
                'created_at' => $row['created_at'],
                'image_url'  => apiUploadUrl('site_images', $image_name),
            ];
        }
    }
    return $images;
}

// Cancel save, delete uploaded files and send error
function siteSaveError($message, $code, $uploaded) {
    global $sql;
    mysqli_rollback($sql);
    foreach ($uploaded as $file) {
        deleteImage($file['folder'], $file['name']);
    }
    sendResponse('site', ['status' => 'error', 'message' => $message], $code);
}

checkPostSize('site');

// FormData (with images) → $_POST, otherwise JSON
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);
logRequest('site', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('site', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('site', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type                = isset($postData['type'])                ? intval($postData['type'])                : 0;
$id                  = isset($postData['id'])                  ? intval($postData['id'])                  : 0;
$company_id          = isset($postData['company_id'])          ? intval($postData['company_id'])          : 0;
$employee_id         = isset($postData['employee_id'])         ? intval($postData['employee_id'])         : 0;
$site_name           = isset($postData['name'])                ? trim($postData['name'])                  : '';
$project_type        = isset($postData['project_type'])        ? intval($postData['project_type'])        : 0;
$property_type       = isset($postData['property_type'])       ? intval($postData['property_type'])       : 0;
$state_id            = isset($postData['state_id'])            ? intval($postData['state_id'])            : 0;
$city_id             = isset($postData['city_id'])             ? intval($postData['city_id'])             : 0;
$area_id             = isset($postData['area_id'])             ? intval($postData['area_id'])             : 0;
$possession_date     = isset($postData['possession_date'])     ? trim($postData['possession_date'])       : '';
$site_status         = isset($postData['site_status'])         ? intval($postData['site_status'])         : 2;
$construction_status = isset($postData['construction_status']) ? intval($postData['construction_status']) : 0;
$status              = isset($postData['status'])              ? intval($postData['status'])              : 1;
$site_manager_id     = isset($postData['site_manager_employee_id'])     ? intval($postData['site_manager_employee_id'])     : 0;
$site_sr_engineer_id = isset($postData['site_sr_engineer_employee_id']) ? intval($postData['site_sr_engineer_employee_id']) : 0;
$site_employee_id    = isset($postData['site_employee_id'])             ? intval($postData['site_employee_id'])             : 0;

if ($company_id <= 0) {
    sendResponse('site', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$companyResult = dbQ($sql, "SELECT id, type FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
$company       = $companyResult ? mysqli_fetch_assoc($companyResult) : null;
if (!$company) {
    sendResponse('site', ['status' => 'error', 'message' => 'Active company not found'], 403);
}
$company_type = (int)$company['type'];

$site_fields = "s.id, s.company_id, s.company_type, s.name, s.project_type, s.property_type, s.state_id, s.city_id, s.area_id,
                s.address, s.map_link, s.lat, s.lng, s.total_wings, s.total_units, s.land_area, s.land_area_unit,
                s.launch_date, s.possession_date, s.rera_no, s.description, s.site_status, s.construction_status,
                s.site_manager_employee_id, s.site_sr_engineer_employee_id, s.site_employee_id, s.plot_document,
                s.status, s.created_by, s.updated_by, s.created_at, s.updated_at, s.is_deleted";

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'site', $postData, $type, ['/projects']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'Site ID is required'];                      break; }
        if ($site_name === '')            { $code = 400; $response = ['status' => 'error', 'message' => 'Site name is required'];                    break; }
        if (mb_strlen($site_name) > 200)  { $code = 400; $response = ['status' => 'error', 'message' => 'Site name can be maximum 200 characters']; break; }
        if ($project_type < 1)            { $code = 400; $response = ['status' => 'error', 'message' => 'Project category is required'];             break; }
        if ($property_type < 0 || $property_type > 4) { $code = 400; $response = ['status' => 'error', 'message' => 'Property type is not valid'];   break; }
        if ($state_id <= 0)               { $code = 400; $response = ['status' => 'error', 'message' => 'State is required'];                        break; }
        if ($city_id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'City is required'];                         break; }
        if ($area_id <= 0)                { $code = 400; $response = ['status' => 'error', 'message' => 'Area is required'];                         break; }
        if ($possession_date === '')      { $code = 400; $response = ['status' => 'error', 'message' => 'Possession date is required'];              break; }
        if (!isValidDate($possession_date)) { $code = 400; $response = ['status' => 'error', 'message' => 'Possession date is not valid'];           break; }
        if ($construction_status != 1 && $construction_status != 2) { $code = 400; $response = ['status' => 'error', 'message' => 'Possession status is required']; break; }
        if ($status != 1 && $status != 2) { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                      break; }
        if ($site_manager_id <= 0)        { $code = 400; $response = ['status' => 'error', 'message' => 'Site manager is required'];                 break; }
        if ($site_sr_engineer_id <= 0)    { $code = 400; $response = ['status' => 'error', 'message' => 'Site senior engineer is required'];         break; }
        if ($site_employee_id <= 0)       { $code = 400; $response = ['status' => 'error', 'message' => 'Site employee is required'];                break; }

        $locationResult = dbQ($sql, "SELECT a.id
                                     FROM tbl_area a
                                     JOIN tbl_city c ON c.id = a.city_id
                                     JOIN tbl_state s ON s.id = a.state_id
                                     WHERE a.id = $area_id AND a.city_id = $city_id AND a.state_id = $state_id
                                       AND a.is_deleted = 1 AND c.is_deleted = 1 AND s.is_deleted = 1");
        if (!$locationResult || mysqli_num_rows($locationResult) == 0) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Choose a matching state, city and area'];
            break;
        }

        // Same employee can be selected in all 3 places
        $staff_ids   = array_unique([$site_manager_id, $site_sr_engineer_id, $site_employee_id]);
        $staff_list  = implode(',', $staff_ids);
        $staffResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE company_id = $company_id AND id IN ($staff_list) AND status = 1 AND is_deleted = 1");
        if (!$staffResult || mysqli_num_rows($staffResult) != count($staff_ids)) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'Assigned staff must be active employees of this company'];
            break;
        }

        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT id FROM tbl_site WHERE id = $id AND company_id = $company_id AND is_deleted = 1");
            if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
                $code     = 404;
                $response = ['status' => 'error', 'message' => 'Site not found'];
                break;
            }
        }

        // Maximum 5 images in 1 site
        $image_files = getUploadFiles('site_images');
        $old_images  = 0;
        if ($type == 2 && !empty($image_files)) {
            $countResult = dbQ($sql, "SELECT COUNT(*) AS total FROM tbl_site_image WHERE site_id = $id");
            $countData   = $countResult ? mysqli_fetch_assoc($countResult) : null;
            $old_images  = $countData ? (int)$countData['total'] : 0;
        }
        if ($old_images + count($image_files) > 5) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => 'A site can have a maximum of five images total'];
            break;
        }

        // Optional fields: empty value is saved as NULL
        $values = [];
        foreach (['address', 'map_link', 'lat', 'lng', 'total_wings', 'total_units', 'land_area', 'land_area_unit', 'launch_date', 'rera_no', 'description'] as $field) {
            $value          = isset($postData[$field]) ? trim($postData[$field]) : '';
            $values[$field] = $value === '' ? 'NULL' : "'" . mysqli_real_escape_string($sql, $value) . "'";
        }

        $site_name      = mysqli_real_escape_string($sql, $site_name);
        $property_value = $property_type > 0 ? $property_type : 'NULL';

        if ($type == 1) {
            $created_value = $employee_id > 0 ? $employee_id : 'NULL';

            $query = "INSERT INTO tbl_site
                        (company_id, company_type, name, project_type, property_type,
                         state_id, city_id, area_id, address, map_link, lat, lng,
                         total_wings, total_units, land_area, land_area_unit,
                         launch_date, possession_date, rera_no, description,
                         site_status, construction_status, site_manager_employee_id,
                         site_sr_engineer_employee_id, site_employee_id, status, created_by, is_deleted)
                      VALUES
                        ($company_id, $company_type, '$site_name', $project_type, $property_value,
                         $state_id, $city_id, $area_id, {$values['address']}, {$values['map_link']}, {$values['lat']}, {$values['lng']},
                         {$values['total_wings']}, {$values['total_units']}, {$values['land_area']}, {$values['land_area_unit']},
                         {$values['launch_date']}, '$possession_date', {$values['rera_no']}, {$values['description']},
                         $site_status, $construction_status, $site_manager_id,
                         $site_sr_engineer_id, $site_employee_id, $status, $created_value, 1)";
        } else {
            $updated_clause = $employee_id > 0 ? ", updated_by = $employee_id" : '';

            $query = "UPDATE tbl_site
                      SET company_type                 = $company_type,
                          name                         = '$site_name',
                          project_type                 = $project_type,
                          property_type                = $property_value,
                          state_id                     = $state_id,
                          city_id                      = $city_id,
                          area_id                      = $area_id,
                          address                      = {$values['address']},
                          map_link                     = {$values['map_link']},
                          lat                          = {$values['lat']},
                          lng                          = {$values['lng']},
                          total_wings                  = {$values['total_wings']},
                          total_units                  = {$values['total_units']},
                          land_area                    = {$values['land_area']},
                          land_area_unit               = {$values['land_area_unit']},
                          launch_date                  = {$values['launch_date']},
                          possession_date              = '$possession_date',
                          rera_no                      = {$values['rera_no']},
                          description                  = {$values['description']},
                          site_status                  = $site_status,
                          construction_status          = $construction_status,
                          site_manager_employee_id     = $site_manager_id,
                          site_sr_engineer_employee_id = $site_sr_engineer_id,
                          site_employee_id             = $site_employee_id,
                          status                       = $status,
                          updated_at                   = NOW()
                          $updated_clause
                      WHERE id = $id AND company_id = $company_id AND is_deleted = 1";
        }

        mysqli_begin_transaction($sql);
        $uploaded = [];

        if (!dbQ($sql, $query)) {
            $duplicate = mysqli_errno($sql) == 1062;
            siteSaveError($duplicate ? 'Site already exists' : 'Unable to save site', $duplicate ? 409 : 500, $uploaded);
        }

        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }
        $file_tag = 'comp' . $company_id . '_emp' . $employee_id . '_site' . $id;

        // Plot document: PDF or image
        if (isset($_FILES['plot_document']) && $_FILES['plot_document']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = uploadImage($_FILES['plot_document'], 'site_documents', $file_tag, 'pdf_image');
            if (!$upload['ok']) {
                siteSaveError('Plot document: ' . $upload['error'], 400, $uploaded);
            }
            $uploaded[] = $upload;

            if (!dbQ($sql, "UPDATE tbl_site SET plot_document = '{$upload['name']}' WHERE id = $id AND company_id = $company_id")) {
                siteSaveError('Unable to save plot document', 500, $uploaded);
            }
        }

        // Site images
        foreach ($image_files as $image_file) {
            $upload = uploadImage($image_file, 'site_images', $file_tag, 'image');
            if (!$upload['ok']) {
                siteSaveError('Site image: ' . $upload['error'], 400, $uploaded);
            }
            $uploaded[] = $upload;

            if (!dbQ($sql, "INSERT INTO tbl_site_image (site_id, image_path) VALUES ($id, '{$upload['name']}')")) {
                siteSaveError('Unable to save site image', 500, $uploaded);
            }
        }

        mysqli_commit($sql);

        $result = dbQ($sql, "SELECT $site_fields FROM tbl_site s WHERE s.id = $id AND s.company_id = $company_id");
        $row    = mysqli_fetch_assoc($result);
        $images = siteImages($sql, "site_id = $id");

        $row['plot_document']     = apiUploadFilename($row['plot_document']);
        $row['plot_document_url'] = apiUploadUrl('site_documents', $row['plot_document']);
        $row['images']            = $images[$id] ?? [];

        $code     = $type == 1 ? 201 : 200;
        $response = [
            'status'  => 'success',
            'message' => $type == 1 ? 'Site added' : 'Site updated',
            'data'    => $row,
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $result = dbQ($sql, "SELECT $site_fields,
                                    st.name AS state_name, ci.name AS city_name, a.name AS area_name,
                                    creator.full_name AS created_by_name, creator.mobile AS created_by_mobile
                             FROM tbl_site s
                             LEFT JOIN tbl_state st ON st.id = s.state_id
                             LEFT JOIN tbl_city ci ON ci.id = s.city_id
                             LEFT JOIN tbl_area a ON a.id = s.area_id
                             LEFT JOIN tbl_employee creator ON creator.id = s.created_by AND creator.company_id = s.company_id
                             WHERE s.company_id = $company_id AND s.is_deleted = 1
                             ORDER BY s.name");

        if ($result) {
            $images = siteImages($sql, "site_id IN (SELECT id FROM tbl_site WHERE company_id = $company_id AND is_deleted = 1)");

            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $row['plot_document']     = apiUploadFilename($row['plot_document']);
                $row['plot_document_url'] = apiUploadUrl('site_documents', $row['plot_document']);
                $row['images']            = $images[(int)$row['id']] ?? [];
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to fetch sites'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Site ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_site SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND company_id = $company_id AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete site'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Site not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Site soft deleted'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('site', "Invalid request type: $type");
}

sendResponse('site', $response, $code);
?>
