<?php
require_once __DIR__ . '/dbconnection.php';

function bookingRespond($data,$code=200){
    http_response_code($code);
    logResponse('booking',$data);
    echo json_encode($data,JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}

$post=json_decode(file_get_contents('php://input'),true);
if(!is_array($post))bookingRespond(['status'=>'error','message'=>'JSON object required'],400);
$loggedPost=$post;
unset($loggedPost['mobile'],$loggedPost['email'],$loggedPost['name']);
logRequest('booking',$loggedPost);

$company=filter_var($post['company_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$employee=filter_var($post['employee_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$houseId=filter_var($post['house_detail_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$name=trim((string)($post['name']??''));
$mobile=preg_replace('/\D/','',(string)($post['mobile']??''));
$email=trim((string)($post['email']??''));
if(!$company||!$employee||!$houseId)bookingRespond(['status'=>'error','message'=>'Company, employee and unit are required'],400);
if($name===''||mb_strlen($name)>150||!preg_match('/^[0-9]{10}$/',$mobile))bookingRespond(['status'=>'error','message'=>'Enter the customer name and a valid 10 digit mobile number'],400);
if($email!==''&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>150))bookingRespond(['status'=>'error','message'=>'Enter a valid email address'],400);

$companyCheck=mysqli_query($sql,"SELECT id FROM tbl_company WHERE id=$company AND status=1 AND is_deleted=1 LIMIT 1");
if(!$companyCheck||!mysqli_num_rows($companyCheck))bookingRespond(['status'=>'error','message'=>'Active company not found'],403);
$employeeCheck=mysqli_query($sql,"SELECT id FROM tbl_employee WHERE id=$employee AND company_id=$company AND status=1 AND is_deleted=1 LIMIT 1");
if(!$employeeCheck||!mysqli_num_rows($employeeCheck))bookingRespond(['status'=>'error','message'=>'Active employee session required'],401);

$columnCheck=mysqli_query($sql,"SHOW COLUMNS FROM tbl_house_detail LIKE 'booked_by_customer_id'");
if(!$columnCheck||!mysqli_num_rows($columnCheck))bookingRespond(['status'=>'error','message'=>'Booking database update is required. Run booking_customer_house.sql first.'],500);

mysqli_begin_transaction($sql);
try{
    $houseStmt=mysqli_prepare($sql,"SELECT h.id,h.site_id,h.wing_id,h.wing_name,h.floor_no,h.flat_no,h.status,s.name AS site_name,s.state_id,s.city_id,s.area_id FROM tbl_house_detail h INNER JOIN tbl_site s ON s.id=h.site_id AND s.company_id=h.company_id WHERE h.id=? AND h.company_id=? AND h.is_deleted=1 AND s.is_deleted=1 FOR UPDATE");
    if(!$houseStmt)throw new RuntimeException('Unable to check unit availability');
    mysqli_stmt_bind_param($houseStmt,'ii',$houseId,$company);
    if(!mysqli_stmt_execute($houseStmt))throw new RuntimeException('Unable to check unit availability');
    $house=mysqli_fetch_assoc(mysqli_stmt_get_result($houseStmt));
    mysqli_stmt_close($houseStmt);
    if(!$house)throw new DomainException('Unit not found in this company');
    if((int)$house['status']!==1)throw new DomainException('This unit is no longer available');

    $safeMobile=mysqli_real_escape_string($sql,$mobile);
    $customerQuery=mysqli_query($sql,"SELECT id FROM tbl_customer WHERE company_id=$company AND mobile='$safeMobile' AND is_deleted=1 ORDER BY id DESC LIMIT 1 FOR UPDATE");
    if(!$customerQuery)throw new RuntimeException('Unable to check customer details');
    $existing=mysqli_fetch_assoc($customerQuery);
    $customerId=$existing?(int)$existing['id']:0;
    $emailValue=$email===''?null:$email;
    $lookingFor=trim($house['site_name'].' · '.$house['wing_name'].'-'.$house['flat_no']);
    $notes='Booked unit '.$lookingFor.' on '.date('Y-m-d H:i:s');

    if($customerId){
        $updateCustomer=mysqli_prepare($sql,"UPDATE tbl_customer SET name=?,email=COALESCE(?,email),status=1,assigned_to=?,updated_by=?,updated_at=NOW() WHERE id=? AND company_id=? AND is_deleted=1");
        if(!$updateCustomer)throw new RuntimeException('Unable to update customer');
        mysqli_stmt_bind_param($updateCustomer,'ssiiii',$name,$emailValue,$employee,$employee,$customerId,$company);
        if(!mysqli_stmt_execute($updateCustomer))throw new RuntimeException('Unable to update customer');
        mysqli_stmt_close($updateCustomer);
    }else{
        $stateId=$house['state_id']===null?null:(int)$house['state_id'];
        $cityId=$house['city_id']===null?null:(int)$house['city_id'];
        $areaId=$house['area_id']===null?null:(int)$house['area_id'];
        $insertCustomer=mysqli_prepare($sql,"INSERT INTO tbl_customer(company_id,name,mobile,email,customer_type,state_id,city_id,area_id,looking_for,assigned_to,notes,status,created_by,is_deleted) VALUES(?,?,?,?,2,?,?,?,?,?,?,1,?,1)");
        if(!$insertCustomer)throw new RuntimeException('Unable to save customer');
        mysqli_stmt_bind_param($insertCustomer,'isssiiisisi',$company,$name,$mobile,$emailValue,$stateId,$cityId,$areaId,$lookingFor,$employee,$notes,$employee);
        if(!mysqli_stmt_execute($insertCustomer))throw new RuntimeException('Unable to save customer');
        $customerId=(int)mysqli_insert_id($sql);
        mysqli_stmt_close($insertCustomer);
    }

    $bookStmt=mysqli_prepare($sql,"UPDATE tbl_house_detail SET status=2,booked_by_customer_id=?,updated_by=?,updated_at=NOW() WHERE id=? AND company_id=? AND status=1 AND is_deleted=1");
    if(!$bookStmt)throw new RuntimeException('Unable to book this unit');
    mysqli_stmt_bind_param($bookStmt,'iiii',$customerId,$employee,$houseId,$company);
    if(!mysqli_stmt_execute($bookStmt)||mysqli_stmt_affected_rows($bookStmt)!==1)throw new DomainException('This unit was booked by someone else. Refresh availability and try again.');
    mysqli_stmt_close($bookStmt);
    mysqli_commit($sql);
    logMessage('booking','Booking confirmed. employee_id='.$employee.' house_detail_id='.$houseId.' customer_id='.$customerId,'INFO');
    bookingRespond(['status'=>'success','message'=>'Unit booked and customer saved','data'=>['customer_id'=>$customerId,'house_detail_id'=>$houseId,'site_id'=>(int)$house['site_id'],'wing_id'=>(int)$house['wing_id'],'flat_no'=>$house['flat_no'],'unit_status'=>2]]);
}catch(DomainException $e){
    mysqli_rollback($sql);
    bookingRespond(['status'=>'error','message'=>$e->getMessage()],409);
}catch(Throwable $e){
    mysqli_rollback($sql);
    logError('booking',$e->getMessage());
    bookingRespond(['status'=>'error','message'=>'Unable to complete booking. No customer or unit changes were saved.'],500);
}
?>
