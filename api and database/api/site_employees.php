<?php
require_once __DIR__ . '/dbconnection.php';
function siteEmployeesRespond($data,$code=200){http_response_code($code);logResponse('site_employees',$data);echo json_encode($data,JSON_UNESCAPED_UNICODE);mysqli_close($GLOBALS['sql']);exit;}
$p=json_decode(file_get_contents('php://input'),true);logRequest('site_employees',is_array($p)?$p:[]);$company=filter_var($p['company_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$company)siteEmployeesRespond(['status'=>'error','message'=>'Valid company_id is required'],400);
$co=mysqli_query($sql,"SELECT id FROM tbl_company WHERE id=$company AND status=1 AND is_deleted=1");if(!$co||!mysqli_num_rows($co))siteEmployeesRespond(['status'=>'error','message'=>'Active company not found'],403);
$q=mysqli_query($sql,"SELECT id,full_name,designation FROM tbl_employee WHERE company_id=$company AND status=1 AND is_deleted=1 ORDER BY full_name");if(!$q){logError('site_employees',mysqli_error($sql));siteEmployeesRespond(['status'=>'error','message'=>'Unable to fetch company employees'],500);}$rows=[];while($r=mysqli_fetch_assoc($q))$rows[]=$r;siteEmployeesRespond(['status'=>'success','data'=>$rows,'total'=>count($rows)]);
?>
