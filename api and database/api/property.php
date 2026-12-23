<?php
// v1_api/property.php
require_once 'dbconnection.php';

// '1,2,3' → [1, 2, 3]
function propertyIdList($value) {
    $ids = [];
    foreach (explode(',', (string)$value) as $item) {
        if (intval($item) != 0) {
            $ids[] = intval($item);
        }
    }
    return $ids;
}

// 'a.jpg,b.jpg' → ['a.jpg', 'b.jpg']
function propertyImageNames($value) {
    $names = [];
    foreach (explode(',', (string)$value) as $item) {
        $name = apiUploadFilename($item);
        if ($name !== '') {
            $names[] = $name;
        }
    }
    return $names;
}

// Cancel save, delete uploaded images and send error
function propertySaveError($message, $code, $uploaded = []) {
    global $sql;

    // Show useful message for database setup problem
    $db_error = mysqli_error($sql);
    if (stripos($db_error, 'listing_type') !== false && stripos($db_error, 'constraint') !== false) {
        $message = 'The database still restricts property type. Run the property listing type SQL migration.';
    } elseif (stripos($db_error, "doesn't exist") !== false || stripos($db_error, 'unknown column') !== false) {
        $message = 'The property database schema is incomplete. Run the latest property SQL migrations.';
    } elseif (stripos($db_error, 'foreign key constraint fails') !== false) {
        $message = 'A selected company, customer, employee, or location record is no longer valid.';
    }

    mysqli_rollback($sql);
    foreach ($uploaded as $image_name) {
        deleteImage('property_images', $image_name);
    }
    sendResponse('property', ['status' => 'error', 'message' => $message], $code);
}

checkPostSize('property');

// FormData (with images) → $_POST, otherwise JSON
$postData = isset($_POST['type']) ? $_POST : json_decode(file_get_contents('php://input'), true);

// In FormData these lists come as JSON text
if (is_array($postData)) {
    foreach (['amenity_ids', 'preferred_tenant_ids'] as $field) {
        if (isset($postData[$field]) && is_string($postData[$field])) {
            $postData[$field] = json_decode($postData[$field], true);
        }
    }
}
logRequest('property', is_array($postData) ? $postData : []);

if (empty($postData) || !is_array($postData)) {
    sendResponse('property', ['status' => 'error', 'message' => 'No data received'], 400);
}

$bad_field = checkInput($postData);
if ($bad_field != '') {
    sendResponse('property', ['status' => 'error', 'message' => "Script or query is not allowed in $bad_field"], 400);
}

$type                 = isset($postData['type'])                 ? intval($postData['type'])              : 0;
$id                   = isset($postData['id'])                   ? intval($postData['id'])                : 0;
$company_id           = isset($postData['company_id'])           ? intval($postData['company_id'])        : 0;
$employee_id          = isset($postData['employee_id'])          ? intval($postData['employee_id'])       : 0;
$mine                 = isset($postData['mine'])                 ? intval($postData['mine'])              : 0;
$listing_type         = isset($postData['listing_type'])         ? intval($postData['listing_type'])      : 0;   // 1 = sell, 2 = rent, 3 = PG, 4 = other
$category             = isset($postData['category'])             ? intval($postData['category'])          : 0;   // 1 = residential, 2 = commercial, 3 = mixed use, 4 = other
$title                = isset($postData['title'])                ? trim($postData['title'])               : '';
$owner_customer_id    = isset($postData['owner_customer_id'])    ? intval($postData['owner_customer_id']) : 0;
$owner_name           = isset($postData['owner_name'])           ? trim($postData['owner_name'])          : '';
$owner_mobile         = isset($postData['owner_mobile'])         ? preg_replace('/\D/', '', $postData['owner_mobile'])     : '';
$owner_alt_mobile     = isset($postData['owner_alt_mobile'])     ? preg_replace('/\D/', '', $postData['owner_alt_mobile']) : '';
$owner_email          = isset($postData['owner_email'])          ? trim($postData['owner_email'])         : '';
$customer_type        = isset($postData['customer_type'])        ? intval($postData['customer_type'])     : 2;
$state_id             = isset($postData['state_id'])             ? intval($postData['state_id'])          : 0;
$city_id              = isset($postData['city_id'])              ? intval($postData['city_id'])           : 0;
$area_id              = isset($postData['area_id'])              ? intval($postData['area_id'])           : 0;
$price                = isset($postData['price'])                ? floatval($postData['price'])           : 0;
$property_status      = isset($postData['property_status'])      ? intval($postData['property_status'])   : 0;
$status               = isset($postData['status'])               ? intval($postData['status'])            : 1;
$bhk                  = isset($postData['bhk'])                  ? intval($postData['bhk'])               : 0;
$bathrooms            = isset($postData['bathrooms'])            ? intval($postData['bathrooms'])         : 0;
$balconies            = isset($postData['balconies'])            ? intval($postData['balconies'])         : 0;
$amenity_ids          = isset($postData['amenity_ids'])          ? $postData['amenity_ids']               : [];
$preferred_tenant_ids = isset($postData['preferred_tenant_ids']) ? $postData['preferred_tenant_ids']      : [];

if ($company_id <= 0) {
    sendResponse('property', ['status' => 'error', 'message' => 'Company ID is required'], 400);
}

$companyResult = dbQ($sql, "SELECT id FROM tbl_company WHERE id = $company_id AND status = 1 AND is_deleted = 1");
if (!$companyResult || mysqli_num_rows($companyResult) == 0) {
    sendResponse('property', ['status' => 'error', 'message' => 'Active company not found'], 403);
}

$code     = 200;
$response = ['status' => 'error', 'message' => 'Invalid request'];

requirePageAction($sql, 'property', $postData, $type, ['/properties', '/company-properties', '/all-properties']);

switch ($type) {
    // ── ADD / UPDATE ──────────────────────────────────────────────────────────
    case 1:
    case 2:
        if ($type == 2 && $id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Property ID is required']; break; }

        $old_images = [];
        if ($type == 2) {
            $checkResult = dbQ($sql, "SELECT image_files FROM tbl_property WHERE id = $id AND company_id = $company_id AND is_deleted = 1");
            $oldData     = $checkResult ? mysqli_fetch_assoc($checkResult) : null;
            if (!$oldData) { $code = 404; $response = ['status' => 'error', 'message' => 'Property not found']; break; }
            $old_images = propertyImageNames($oldData['image_files']);
        }

        if ($employee_id <= 0) { $code = 403; $response = ['status' => 'error', 'message' => 'Employee ID is required']; break; }
        $employeeResult = dbQ($sql, "SELECT id FROM tbl_employee WHERE id = $employee_id AND company_id = $company_id AND status = 1 AND is_deleted = 1");
        if (!$employeeResult || mysqli_num_rows($employeeResult) == 0) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'Active employee session is required'];
            break;
        }

        if ($listing_type < 1 || $listing_type > 4)      { $code = 400; $response = ['status' => 'error', 'message' => 'Property type is required'];                break; }
        if ($category < 1 || $category > 4)              { $code = 400; $response = ['status' => 'error', 'message' => 'Category is required'];                     break; }
        if (mb_strlen($title) > 250)                     { $code = 400; $response = ['status' => 'error', 'message' => 'Title can be maximum 250 characters'];      break; }
        if ($owner_name === '')                          { $code = 400; $response = ['status' => 'error', 'message' => 'Owner name is required'];                   break; }
        if (mb_strlen($owner_name) > 150)                { $code = 400; $response = ['status' => 'error', 'message' => 'Owner name can be maximum 150 characters']; break; }
        if ($owner_mobile === '')                        { $code = 400; $response = ['status' => 'error', 'message' => 'Owner mobile number is required'];          break; }
        if (!preg_match('/^[0-9]{10}$/', $owner_mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Owner mobile number must be 10 digits'];    break; }
        if ($owner_alt_mobile !== '' && !preg_match('/^[0-9]{10}$/', $owner_alt_mobile)) { $code = 400; $response = ['status' => 'error', 'message' => 'Owner alternate mobile number must be 10 digits']; break; }
        if ($owner_email !== '' && !filter_var($owner_email, FILTER_VALIDATE_EMAIL))     { $code = 400; $response = ['status' => 'error', 'message' => 'Owner email is not valid'];                        break; }
        if ($customer_type < 1)                          { $code = 400; $response = ['status' => 'error', 'message' => 'Customer type is not valid'];               break; }
        if ($state_id <= 0)                              { $code = 400; $response = ['status' => 'error', 'message' => 'State is required'];                        break; }
        if ($city_id <= 0)                               { $code = 400; $response = ['status' => 'error', 'message' => 'City is required'];                         break; }
        if ($area_id <= 0)                               { $code = 400; $response = ['status' => 'error', 'message' => 'Area is required'];                         break; }
        if ($price <= 0)                                 { $code = 400; $response = ['status' => 'error', 'message' => 'Price is required'];                        break; }
        if ($property_status < 1 || $property_status > 3) { $code = 400; $response = ['status' => 'error', 'message' => 'Property status is required'];             break; }
        if ($status != 1 && $status != 2)                { $code = 400; $response = ['status' => 'error', 'message' => 'Status is not valid'];                      break; }
        if (!is_array($amenity_ids))                     { $code = 400; $response = ['status' => 'error', 'message' => 'Amenities must be a list'];                 break; }
        if (!is_array($preferred_tenant_ids))            { $code = 400; $response = ['status' => 'error', 'message' => 'Preferred tenants must be a list'];         break; }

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

        // Amenities
        $amenities = [];
        foreach ($amenity_ids as $amenity_id) {
            $amenity_id = intval($amenity_id);
            if ($amenity_id > 0 && !in_array($amenity_id, $amenities)) {
                $amenities[] = $amenity_id;
            }
        }
        $amenity_list = implode(',', $amenities);
        if (!empty($amenities)) {
            $amenityResult = dbQ($sql, "SELECT id FROM tbl_amenity WHERE id IN ($amenity_list) AND status = 1 AND is_deleted = 1");
            if (!$amenityResult || mysqli_num_rows($amenityResult) != count($amenities)) {
                $code     = 400;
                $response = ['status' => 'error', 'message' => 'Choose only active amenities'];
                break;
            }
        }

        // Preferred tenants
        $tenants       = [];
        $tenant_error  = false;
        foreach ($preferred_tenant_ids as $tenant_id) {
            $tenant_id = intval($tenant_id);
            if ($tenant_id < 1 || $tenant_id > 4) {
                $tenant_error = true;
            } elseif (!in_array($tenant_id, $tenants)) {
                $tenants[] = $tenant_id;
            }
        }
        $tenant_list = implode(',', $tenants);
        if ($tenant_error) { $code = 400; $response = ['status' => 'error', 'message' => 'Invalid preferred tenant option']; break; }

        // Image limit = (BHK x 2) + bathrooms + balconies + 1
        $image_files = getUploadFiles('images');
        $image_limit = max(0, $bhk) * 2 + max(0, $bathrooms) + max(0, $balconies) + 1;
        if (count($old_images) + count($image_files) > $image_limit) {
            $code     = 400;
            $response = ['status' => 'error', 'message' => "The image limit for this property is $image_limit based on BHK, bathrooms, and balconies"];
            break;
        }

        // Optional fields
        $text_fields   = ['description', 'society_name', 'address', 'landmark', 'map_link', 'facing', 'available_from', 'video_url'];
        $number_fields = ['site_id', 'unit_id', 'lat', 'lng', 'bhk', 'bathrooms', 'balconies', 'carpet_area', 'builtup_area',
                          'floor_no', 'total_floors', 'property_age_years', 'furnishing', 'price_negotiable', 'deposit', 'maintenance',
                          'ownership_type', 'possession_status', 'loan_available', 'brokerage_pct', 'preferred_tenant', 'lease_months',
                          'is_featured', 'allow_public_share'];
        $default_value = ['is_featured' => '0', 'allow_public_share' => '1', 'price_negotiable' => '0'];

        $optional    = [];
        $wrong_field = '';
        foreach (array_merge($text_fields, $number_fields) as $field) {
            // In update, field which is not sent stays same
            if ($type == 2 && !array_key_exists($field, $postData)) {
                continue;
            }

            $value = isset($postData[$field]) ? $postData[$field] : '';
            $value = is_bool($value) ? (string)intval($value) : trim($value);   // true / false → 1 / 0
            if ($value === '') {
                $optional[$field] = $default_value[$field] ?? 'NULL';
            } elseif (in_array($field, $text_fields)) {
                $optional[$field] = "'" . mysqli_real_escape_string($sql, $value) . "'";
            } elseif (is_numeric($value)) {
                $optional[$field] = 0 + $value;
            } elseif ($wrong_field == '') {
                $wrong_field = ucwords(str_replace('_', ' ', $field));
            }
        }
        if ($wrong_field != '') { $code = 400; $response = ['status' => 'error', 'message' => "$wrong_field must be a number"]; break; }

        // If title is empty then make title: Residential Sell - Owner name
        if ($title === '') {
            $category_names = [1 => 'Residential', 2 => 'Commercial', 3 => 'Mixed use', 4 => 'Other'];
            $listing_names  = [1 => 'Sell', 2 => 'Rent', 3 => 'PG', 4 => 'Other'];
            $title          = $category_names[$category] . ' ' . $listing_names[$listing_type] . ' - ' . $owner_name;
        }

        $title       = mysqli_real_escape_string($sql, $title);
        $owner_name  = mysqli_real_escape_string($sql, $owner_name);
        $alt_value   = $owner_alt_mobile === '' ? 'NULL' : "'$owner_alt_mobile'";
        $email_value = $owner_email === ''      ? 'NULL' : "'" . mysqli_real_escape_string($sql, $owner_email) . "'";
        $save_error  = 'Unable to save property. Check server property logs.';

        mysqli_begin_transaction($sql);

        // ----------------------------------------------- SAVE OWNER IN CUSTOMER
        if ($owner_customer_id > 0) {
            $ownerResult = dbQ($sql, "SELECT id FROM tbl_customer WHERE id = $owner_customer_id AND company_id = $company_id AND status = 1 AND is_deleted = 1 FOR UPDATE");
            if (!$ownerResult)                       { propertySaveError($save_error, 500); }
            if (mysqli_num_rows($ownerResult) == 0)  { propertySaveError('Customer is no longer active', 400); }
        } else {
            // Same mobile number = same customer
            $ownerResult = dbQ($sql, "SELECT id FROM tbl_customer
                                      WHERE company_id = $company_id AND status = 1 AND is_deleted = 1
                                        AND (mobile = '$owner_mobile' OR alt_mobile = '$owner_mobile')
                                      ORDER BY (mobile = '$owner_mobile') DESC, id DESC
                                      LIMIT 1 FOR UPDATE");
            if (!$ownerResult) { propertySaveError($save_error, 500); }
            $ownerData         = mysqli_fetch_assoc($ownerResult);
            $owner_customer_id = $ownerData ? (int)$ownerData['id'] : 0;
        }

        if ($owner_customer_id > 0) {
            $query = "UPDATE tbl_customer
                      SET name          = '$owner_name',
                          mobile        = '$owner_mobile',
                          alt_mobile    = $alt_value,
                          email         = $email_value,
                          customer_type = $customer_type,
                          updated_by    = $employee_id,
                          updated_at    = NOW()
                      WHERE id = $owner_customer_id AND company_id = $company_id AND is_deleted = 1";
            if (!dbQ($sql, $query)) { propertySaveError($save_error, 500); }
        } else {
            $query = "INSERT INTO tbl_customer
                        (company_id, name, mobile, alt_mobile, email, customer_type, status, created_by, is_deleted)
                      VALUES
                        ($company_id, '$owner_name', '$owner_mobile', $alt_value, $email_value, $customer_type, 1, $employee_id, 1)";
            if (!dbQ($sql, $query)) { propertySaveError($save_error, 500); }
            $owner_customer_id = mysqli_insert_id($sql);
        }

        // -------------------------------------------------------- SAVE PROPERTY
        if ($type == 1) {
            $optional_names  = implode(', ', array_keys($optional));
            $optional_values = implode(', ', $optional);

            $query = "INSERT INTO tbl_property
                        (company_id, listing_type, category, title, owner_customer_id, posted_by,
                         state_id, city_id, area_id, price, property_status, status, created_by, is_deleted,
                         amenity_ids, preferred_tenant_ids, image_files,
                         $optional_names)
                      VALUES
                        ($company_id, $listing_type, $category, '$title', $owner_customer_id, $employee_id,
                         $state_id, $city_id, $area_id, $price, $property_status, $status, $employee_id, 1,
                         '$amenity_list', '$tenant_list', '',
                         $optional_values)";
        } else {
            $optional_clause = '';
            foreach ($optional as $field => $value) {
                $optional_clause .= ", $field = $value";
            }

            $query = "UPDATE tbl_property
                      SET listing_type         = $listing_type,
                          category             = $category,
                          title                = '$title',
                          owner_customer_id    = $owner_customer_id,
                          state_id             = $state_id,
                          city_id              = $city_id,
                          area_id              = $area_id,
                          price                = $price,
                          property_status      = $property_status,
                          status               = $status,
                          amenity_ids          = '$amenity_list',
                          preferred_tenant_ids = '$tenant_list',
                          updated_by           = $employee_id,
                          updated_at           = NOW()
                          $optional_clause
                      WHERE id = $id AND company_id = $company_id AND is_deleted = 1";
        }

        if (!dbQ($sql, $query)) { propertySaveError($save_error, 500); }
        if ($type == 1) {
            $id = mysqli_insert_id($sql);
        }

        // ---------------------------------------------------------- SAVE IMAGES
        $uploaded = [];
        foreach ($image_files as $image_file) {
            $upload = uploadImage($image_file, 'property_images', 'comp' . $company_id . '_emp' . $employee_id . '_prop' . $id, 'image');
            if (!$upload['ok']) {
                propertySaveError('Property image: ' . $upload['error'], 400, $uploaded);
            }
            $uploaded[] = $upload['name'];
        }

        if ($type == 2 || !empty($uploaded)) {
            $image_names = mysqli_real_escape_string($sql, implode(',', array_merge($old_images, $uploaded)));
            if (!dbQ($sql, "UPDATE tbl_property SET image_files = '$image_names', updated_by = $employee_id, updated_at = NOW() WHERE id = $id AND company_id = $company_id")) {
                propertySaveError($save_error, 500, $uploaded);
            }
        }

        mysqli_commit($sql);

        $code     = $type == 1 ? 201 : 200;
        $response = [
            'status'  => 'success',
            'message' => $type == 1 ? 'Property added' : 'Property updated',
            'data'    => ['id' => $id],
        ];
        break;

    // ── SELECT ALL ────────────────────────────────────────────────────────────
    case 3:
        $result = dbQ($sql, "SELECT p.id, p.company_id, p.listing_type, p.category, p.title, p.description, p.owner_customer_id, p.posted_by,
                                    p.state_id, p.city_id, p.area_id, p.site_id, p.unit_id, p.society_name, p.address, p.landmark, p.map_link,
                                    p.lat, p.lng, p.bhk, p.bathrooms, p.balconies, p.carpet_area, p.builtup_area, p.floor_no, p.total_floors,
                                    p.facing, p.property_age_years, p.furnishing, p.price, p.price_negotiable, p.deposit, p.maintenance,
                                    p.ownership_type, p.possession_status, p.loan_available, p.brokerage_pct, p.available_from,
                                    p.preferred_tenant, p.preferred_tenant_ids, p.amenity_ids, p.image_files, p.lease_months, p.video_url,
                                    p.property_status, p.is_featured, p.allow_public_share, p.share_token, p.view_count, p.call_count,
                                    p.whatsapp_count, p.share_count, p.last_viewed_at, p.listed_at, p.expires_at, p.status,
                                    p.created_by, p.updated_by, p.created_at, p.updated_at, p.is_deleted,
                                    c.name AS owner_name, c.mobile AS owner_mobile, c.alt_mobile AS owner_alt_mobile,
                                    c.email AS owner_email, c.customer_type AS customer_type,
                                    creator.full_name AS created_by_name, creator.mobile AS created_by_mobile
                             FROM tbl_property p
                             LEFT JOIN tbl_customer c ON c.id = p.owner_customer_id AND c.company_id = p.company_id
                             LEFT JOIN tbl_employee creator ON creator.id = p.created_by AND creator.company_id = p.company_id
                             WHERE p.company_id = $company_id AND p.is_deleted = 1
                               " . ($mine === 1 && $employee_id > 0 ? "AND p.created_by = $employee_id" : "") . "
                             ORDER BY p.updated_at DESC, p.id DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $row['amenities']            = propertyIdList($row['amenity_ids']);
                $row['preferred_tenant_ids'] = propertyIdList($row['preferred_tenant_ids']);
                $row['images']               = [];

                foreach (propertyImageNames($row['image_files']) as $index => $image_name) {
                    $row['images'][] = [
                        'id'         => $index + 1,
                        'image_path' => $image_name,
                        'image_url'  => apiUploadUrl('property_images', $image_name),
                        'created_at' => $row['updated_at'] ?? $row['created_at'],
                    ];
                }
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load properties'];
        }
        break;

    // ── DELETE (soft) ─────────────────────────────────────────────────────────
    case 4:
        if ($id <= 0) { $code = 400; $response = ['status' => 'error', 'message' => 'Property ID is required']; break; }

        $result = dbQ($sql, "UPDATE tbl_property SET is_deleted = 2, updated_at = NOW() WHERE id = $id AND company_id = $company_id AND is_deleted = 1");

        if (!$result) {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to delete property'];
        } elseif (mysqli_affected_rows($sql) == 0) {
            $code     = 404;
            $response = ['status' => 'error', 'message' => 'Property not found'];
        } else {
            $response = ['status' => 'success', 'message' => 'Property deleted'];
        }
        break;

    // ── ALL PROPERTIES: every company, no owner details (needs All Properties page permission) ─────────
    case 7:
        if ($employee_id <= 0) { $code = 401; $response = ['status' => 'error', 'message' => 'Employee ID is required']; break; }

        $pageResult = dbQ($sql, "SELECT e.id
                                 FROM tbl_employee e
                                 JOIN tbl_employee_permission ep ON ep.employee_id = e.id AND ep.module = '/all-properties' AND ep.can_view = 1
                                 JOIN tbl_company_page_permission cp ON cp.company_id = e.company_id AND cp.page_key = '/all-properties' AND cp.is_deleted = 1
                                 WHERE e.id = $employee_id AND e.company_id = $company_id AND e.status = 1 AND e.is_deleted = 1
                                 LIMIT 1");
        if (!$pageResult || mysqli_num_rows($pageResult) == 0) {
            $code     = 403;
            $response = ['status' => 'error', 'message' => 'All Properties permission is not enabled for this employee'];
            break;
        }

        $result = dbQ($sql, "SELECT p.id, p.company_id, p.listing_type, p.category, p.title, p.bhk, p.bathrooms, p.balconies, p.carpet_area,
                                    p.price, p.property_status, p.created_at, p.state_id, p.city_id, p.area_id, p.furnishing,
                                    p.description, p.builtup_area, p.floor_no, p.total_floors, p.facing, p.property_age_years,
                                    p.price_negotiable, p.deposit, p.maintenance, p.loan_available, p.available_from, p.lease_months,
                                    p.amenity_ids, p.image_files,
                                    IF(p.company_id = $company_id, c.name, NULL)         AS owner_name,
                                    IF(p.company_id = $company_id, c.mobile, NULL)       AS owner_mobile,
                                    IF(p.company_id = $company_id, c.alt_mobile, NULL)   AS owner_alt_mobile,
                                    IF(p.company_id = $company_id, p.address, NULL)      AS address,
                                    IF(p.company_id = $company_id, p.society_name, NULL) AS society_name,
                                    IF(p.company_id = $company_id, p.landmark, NULL)     AS landmark,
                                    ar.name AS area_name, ci.name AS city_name, st.name AS state_name, co.firm_name AS company_name,
                                    creator.full_name AS created_by_name, creator.mobile AS created_by_mobile
                             FROM tbl_property p
                             LEFT JOIN tbl_area ar ON ar.id = p.area_id
                             LEFT JOIN tbl_city ci ON ci.id = p.city_id
                             LEFT JOIN tbl_state st ON st.id = p.state_id
                             LEFT JOIN tbl_company co ON co.id = p.company_id
                             LEFT JOIN tbl_customer c ON c.id = p.owner_customer_id AND c.company_id = p.company_id
                             LEFT JOIN tbl_employee creator ON creator.id = p.created_by AND creator.company_id = p.company_id
                             WHERE p.is_deleted = 1 AND (p.status = 1 OR p.company_id = $company_id)
                             ORDER BY (p.company_id = $company_id) DESC, p.created_at DESC, p.id DESC");

        if ($result) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $row['amenities'] = propertyIdList($row['amenity_ids']);
                $row['images']    = array_map(fn($name) => apiUploadUrl('property_images', $name), propertyImageNames($row['image_files']));
                unset($row['amenity_ids'], $row['image_files']);
                $rows[] = $row;
            }
            $response = ['status' => 'success', 'data' => $rows, 'total' => count($rows)];
        } else {
            $code     = 500;
            $response = ['status' => 'error', 'message' => 'Unable to load all properties'];
        }
        break;

    default:
        $code     = 400;
        $response = ['status' => 'error', 'message' => 'Invalid request type'];
        logError('property', "Invalid request type: $type");
}

sendResponse('property', $response, $code);
?>
