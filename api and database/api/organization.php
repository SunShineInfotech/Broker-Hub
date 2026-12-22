<?php
require_once __DIR__ . '/dbconnection.php';
require_once __DIR__ . '/employee_hierarchy.php';
function organizationRespond($data,$code=200){http_response_code($code);logResponse('organization',$data);echo json_encode($data,JSON_UNESCAPED_UNICODE);mysqli_close($GLOBALS['sql']);exit;}
$p=json_decode(file_get_contents('php://input'),true);logRequest('organization',is_array($p)?$p:[]);if(!is_array($p))organizationRespond(['status'=>'error','message'=>'JSON object required'],400);
$company=(int)($p['company_id']??0);$actor=(int)($p['employee_id']??0);if(!$company||!$actor)organizationRespond(['status'=>'error','message'=>'Employee session required'],401);
$active=mysqli_query($sql,"SELECT id FROM tbl_employee WHERE id=$actor AND company_id=$company AND status=1 AND is_deleted=1 LIMIT 1");if(!$active||!mysqli_num_rows($active))organizationRespond(['status'=>'error','message'=>'Employee or company is inactive'],401);
$q=mysqli_query($sql,"SELECT e.id,e.full_name,e.designation,e.reporting_to,e.mobile,e.photo,r.name AS role_name FROM tbl_employee e LEFT JOIN tbl_role r ON r.id=e.role_id WHERE e.company_id=$company AND e.status=1 AND e.is_deleted=1 ORDER BY e.full_name");if(!$q)organizationRespond(['status'=>'error','message'=>'Unable to load reporting tree'],500);$rows=[];while($r=mysqli_fetch_assoc($q))$rows[]=$r;organizationRespond(['status'=>'success','data'=>$rows,'total'=>count($rows)]);
