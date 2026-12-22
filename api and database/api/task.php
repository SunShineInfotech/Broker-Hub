<?php
require_once __DIR__ . '/dbconnection.php';
require_once __DIR__ . '/employee_hierarchy.php';

function taskRespond($data, $code = 200) {
    http_response_code($code);
    logResponse('task', $data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    mysqli_close($GLOBALS['sql']);
    exit;
}
function taskInt($value) { return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0; }
function taskRows($sql, $query) { $result = mysqli_query($sql, $query); if (!$result) return false; $rows=[]; while($row=mysqli_fetch_assoc($result)) $rows[]=$row; return $rows; }
function taskFiles() {
    if (!isset($_FILES['attachments']) || !is_array($_FILES['attachments']['name'])) return [];
    $files=[]; $count=count($_FILES['attachments']['name']);
    if ($count > 10) taskRespond(['status'=>'error','message'=>'You can attach up to 10 files'],400);
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'];
    for($i=0;$i<$count;$i++) {
        if ($_FILES['attachments']['error'][$i]===UPLOAD_ERR_NO_FILE) continue;
        if ($_FILES['attachments']['error'][$i]!==UPLOAD_ERR_OK || $_FILES['attachments']['size'][$i]<=0 || $_FILES['attachments']['size'][$i]>10*1024*1024) taskRespond(['status'=>'error','message'=>'Each task attachment must be 10 MB or smaller'],400);
        $tmp=$_FILES['attachments']['tmp_name'][$i]; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($allowed[$mime]) || ($mime!=='application/pdf' && @getimagesize($tmp)===false)) taskRespond(['status'=>'error','message'=>'Attachments may only be JPG, PNG, WEBP, or PDF files'],400);
        $original=basename((string)$_FILES['attachments']['name'][$i]);
        $files[]=['tmp'=>$tmp,'mime'=>$mime,'extension'=>$allowed[$mime],'original'=>mb_substr($original,0,180)];
    }
    return $files;
}
function taskSaveFiles($files,$companyId,$taskId,$employeeId,$sql) {
    if (!$files) return [];
    $directory=apiUploadDirectory('tasks');
    if (!is_dir($directory) && !mkdir($directory,0755,true) && !is_dir($directory)) throw new RuntimeException('Unable to prepare task attachment storage');
    $saved=[];
    foreach($files as $file) {
        $name='t'.$taskId.'_e'.$employeeId.'_'.date('ymdHis').'_'.bin2hex(random_bytes(3)).'.'.$file['extension'];
        if (!move_uploaded_file($file['tmp'],$directory.'/'.$name)) throw new RuntimeException('Unable to save task attachment');
        $saved[]=$directory.'/'.$name;
        $stmt=mysqli_prepare($sql,'INSERT INTO tbl_task_attachment(company_id,task_id,employee_id,file_name,original_name,mime_type) VALUES(?,?,?,?,?,?)');
        if (!$stmt) throw new RuntimeException(mysqli_error($sql));
        mysqli_stmt_bind_param($stmt,'iiisss',$companyId,$taskId,$employeeId,$name,$file['original'],$file['mime']);
        if (!mysqli_stmt_execute($stmt)) throw new RuntimeException(mysqli_stmt_error($stmt));
    }
    return $saved;
}
function taskActiveEmployee($sql,$employeeId,$companyId) {
    $query=mysqli_query($sql,"SELECT id,company_id,role_id,is_owner FROM tbl_employee WHERE id=$employeeId AND company_id=$companyId AND status=1 AND is_deleted=1 LIMIT 1");
    return $query?mysqli_fetch_assoc($query):null;
}

$post=isset($_POST['type'])?$_POST:json_decode(file_get_contents('php://input'),true);
logRequest('task',is_array($post)?$post:[]);
if(!is_array($post))taskRespond(['status'=>'error','message'=>'JSON object or multipart form data required'],400);
$type=(int)($post['type']??0);$companyId=taskInt($post['company_id']??null);$actorId=taskInt($post['employee_id']??null);$taskId=taskInt($post['id']??null);
if(!$companyId||!$actorId)taskRespond(['status'=>'error','message'=>'Valid employee and company session required'],401);
$actor=taskActiveEmployee($sql,$actorId,$companyId);
$companyQuery=mysqli_query($sql,"SELECT id FROM tbl_company WHERE id=$companyId AND status=1 AND is_deleted=1 LIMIT 1");
if(!$actor||!$companyQuery||!mysqli_num_rows($companyQuery))taskRespond(['status'=>'error','message'=>'Employee or company is inactive. Sign in again.'],401);
$roleId=(int)$actor['role_id'];$isOwner=(int)$actor['is_owner']===1;
$permissionQuery=mysqli_query($sql,"SELECT can_view,can_add,can_edit,can_delete FROM tbl_role_permission WHERE role_id=$roleId AND module='tasks' LIMIT 1");
$permission=$permissionQuery?mysqli_fetch_assoc($permissionQuery):null;
$canView=$isOwner||(int)($permission['can_view']??0)===1;
$canAdd=$isOwner||(int)($permission['can_add']??0)===1;
$canEdit=$isOwner||(int)($permission['can_edit']??0)===1;
$canDelete=$isOwner||(int)($permission['can_delete']??0)===1;

if($type===5){
    $employees=employeeHierarchyList($sql,$companyId,$actorId);
    $sites=taskRows($sql,"SELECT id,name FROM tbl_site WHERE company_id=$companyId AND status=1 AND is_deleted=1 ORDER BY name");
    if($employees===false||$sites===false){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to load task form data'],500);}
    taskRespond(['status'=>'success','data'=>['employees'=>$employees,'sites'=>$sites],'can_add'=>$canAdd,'can_view_all'=>$canView,'employees'=>employeeHierarchyList($sql,$companyId,$actorId)]);
}

if($type===1||$type===2){
    if($type===1&&!$canAdd)taskRespond(['status'=>'error','message'=>'You do not have permission to add tasks'],403);
    if($type===2&&!$canEdit)taskRespond(['status'=>'error','message'=>'You do not have permission to edit task details'],403);
    if($type===2&&!$taskId)taskRespond(['status'=>'error','message'=>'Valid task id required'],400);
    $title=trim((string)($post['title']??''));$description=trim((string)($post['description']??''));$taskType=trim((string)($post['task_type']??''));
    $assignedTo=taskInt($post['assigned_to']??null);$siteId=taskInt($post['site_id']??null);$priority=(int)($post['priority']??2);$dueAt=str_replace('T',' ',trim((string)($post['due_at']??'')));
    if($title===''||mb_strlen($title)>200||!$assignedTo||!in_array($priority,[1,2,3],true)||strlen($dueAt)<16||strtotime($dueAt)===false)taskRespond(['status'=>'error','message'=>'Title, assignee, priority, and due date are required'],400);
    $assignee=taskActiveEmployee($sql,$assignedTo,$companyId);if(!in_array($assignedTo,employeeHierarchyIds($sql,$companyId,$actorId),true))taskRespond(['status'=>'error','message'=>'Assigned employee is outside your reporting team'],403);if(!$assignee)taskRespond(['status'=>'error','message'=>'Choose an active employee from this company'],400);
    if($siteId){$siteQuery=mysqli_query($sql,"SELECT id FROM tbl_site WHERE id=$siteId AND company_id=$companyId AND status=1 AND is_deleted=1 LIMIT 1");if(!$siteQuery||!mysqli_num_rows($siteQuery))taskRespond(['status'=>'error','message'=>'Choose an active site from this company'],400);}
    $files=taskFiles();$title=mysqli_real_escape_string($sql,$title);$description=mysqli_real_escape_string($sql,$description);$taskType=mysqli_real_escape_string($sql,$taskType);$dueAt=mysqli_real_escape_string($sql,$dueAt);
    if($type===1){
        $siteSql=$siteId?:'NULL';$taskTypeSql=$taskType!==''?"'$taskType'":'NULL';
        $query="INSERT INTO tbl_task(company_id,title,description,task_type,assigned_to,site_id,priority,due_at,task_status,status,created_by,is_deleted) VALUES($companyId,'$title','$description',$taskTypeSql,$assignedTo,$siteSql,$priority,'$dueAt',1,1,$actorId,1)";
        if(!mysqli_query($sql,$query)){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to create task'],500);}
        $taskId=mysqli_insert_id($sql);
    }else{
        $existingQuery=mysqli_query($sql,"SELECT created_by FROM tbl_task WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1) LIMIT 1");$existing=$existingQuery?mysqli_fetch_assoc($existingQuery):null;
        if(!$existing)taskRespond(['status'=>'error','message'=>'Task not found'],404);
        if((int)$existing['created_by']!==$actorId)taskRespond(['status'=>'error','message'=>'Only the task creator can edit task details'],403);
        $siteSql=$siteId?:'NULL';$taskTypeSql=$taskType!==''?"'$taskType'":'NULL';
        if(!mysqli_query($sql,"UPDATE tbl_task SET title='$title',description='$description',task_type=$taskTypeSql,assigned_to=$assignedTo,site_id=$siteSql,priority=$priority,due_at='$dueAt',updated_by=$actorId WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1)")){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to update task'],500);}
    }
    try{taskSaveFiles($files,$companyId,$taskId,$actorId,$sql);}catch(Throwable $error){logError('task',$error->getMessage());taskRespond(['status'=>'error','message'=>'Task saved, but an attachment could not be saved'],500);}
    taskRespond(['status'=>'success','message'=>$type===1?'Task added':'Task updated','data'=>['id'=>$taskId]]);
}

if($type===3){
    $scope=(string)($post['scope']??'mine');$query="SELECT t.*,a.full_name AS assignee_name,c.full_name AS creator_name,s.name AS site_name FROM tbl_task t JOIN tbl_employee a ON a.id=t.assigned_to LEFT JOIN tbl_employee c ON c.id=t.created_by LEFT JOIN tbl_site s ON s.id=t.site_id WHERE t.company_id=$companyId AND t.is_deleted IN (0,1)";
    if($scope==='work')$query.=" AND t.assigned_to=$actorId";elseif($scope==='mine')$query.=" AND t.created_by=$actorId";elseif($scope==='all'){$selected=taskInt($post['filter_employee_id']??null);$team=employeeHierarchyIds($sql,$companyId,$actorId);if($selected&&!in_array($selected,$team,true))taskRespond(['status'=>'error','message'=>'Employee is outside your reporting team'],403);$ids=$selected?[$selected]:$team;$in=implode(',',array_map('intval',$ids));$query.=" AND (t.assigned_to IN ($in) OR t.created_by IN ($in))";}else taskRespond(['status'=>'error','message'=>'Unknown task list scope'],400);
    $query.=' ORDER BY t.due_at ASC,t.created_at DESC';$rows=taskRows($sql,$query);
    if($rows===false){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to load tasks'],500);}
    taskRespond(['status'=>'success','data'=>$rows,'total'=>count($rows),'can_add'=>$canAdd,'can_edit'=>$canEdit,'can_delete'=>$canDelete,'can_view_all'=>$canView,'employees'=>employeeHierarchyList($sql,$companyId,$actorId)]);
}

if($type===4){
    if(!$taskId)taskRespond(['status'=>'error','message'=>'Valid task id required'],400);
    $query=mysqli_query($sql,"SELECT created_by FROM tbl_task WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1) LIMIT 1");$row=$query?mysqli_fetch_assoc($query):null;
    if(!$row)taskRespond(['status'=>'error','message'=>'Task not found'],404);
    if(!$canDelete&&(int)$row['created_by']!==$actorId)taskRespond(['status'=>'error','message'=>'Only the task creator or an authorized manager can delete it'],403);
    if(!mysqli_query($sql,"UPDATE tbl_task SET is_deleted=2,updated_by=$actorId WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1)")){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to delete task'],500);}
    taskRespond(['status'=>'success','message'=>'Task deleted']);
}

if($type===6){
    if(!$taskId)taskRespond(['status'=>'error','message'=>'Valid task id required'],400);
    $result=mysqli_query($sql,"SELECT t.*,a.full_name AS assignee_name,c.full_name AS creator_name,s.name AS site_name FROM tbl_task t JOIN tbl_employee a ON a.id=t.assigned_to LEFT JOIN tbl_employee c ON c.id=t.created_by LEFT JOIN tbl_site s ON s.id=t.site_id WHERE t.id=$taskId AND t.company_id=$companyId AND t.is_deleted IN (0,1) LIMIT 1");$task=$result?mysqli_fetch_assoc($result):null;
    if(!$task)taskRespond(['status'=>'error','message'=>'Task not found'],404);
    $visibleTeam=employeeHierarchyIds($sql,$companyId,$actorId);if(!in_array((int)$task['assigned_to'],$visibleTeam,true)&&!in_array((int)$task['created_by'],$visibleTeam,true))taskRespond(['status'=>'error','message'=>'Task is outside your reporting team'],403);
    $isAssignee=(int)$task['assigned_to']===$actorId;$isCreator=(int)$task['created_by']===$actorId;
    if(!$isAssignee&&!$isCreator&&!$canView)taskRespond(['status'=>'error','message'=>'You do not have permission to view this task'],403);
    $comments=taskRows($sql,"SELECT c.id,c.body,c.created_at,c.employee_id,e.full_name FROM tbl_task_comment c JOIN tbl_employee e ON e.id=c.employee_id WHERE c.company_id=$companyId AND c.task_id=$taskId AND c.is_deleted IN (0,1) ORDER BY c.created_at ASC");
    $attachments=taskRows($sql,"SELECT id,file_name,original_name,mime_type,employee_id,created_at FROM tbl_task_attachment WHERE company_id=$companyId AND task_id=$taskId AND is_deleted IN (0,1) ORDER BY id");
    if (is_array($attachments)) foreach ($attachments as &$attachment) $attachment['file_url'] = apiUploadUrl('tasks', $attachment['file_name'] ?? ''); unset($attachment);
    $history=taskRows($sql,"SELECT h.old_status,h.new_status,h.created_at,e.full_name FROM tbl_task_status_history h JOIN tbl_employee e ON e.id=h.employee_id WHERE h.company_id=$companyId AND h.task_id=$taskId ORDER BY h.created_at ASC");
    taskRespond(['status'=>'success','data'=>['task'=>$task,'comments'=>$comments?:[],'attachments'=>$attachments?:[],'history'=>$history?:[],'can_manage'=>$isAssignee,'is_creator'=>$isCreator]]);
}

if($type===7){
    if(!$taskId)taskRespond(['status'=>'error','message'=>'Valid task id required'],400);
    $taskQuery=mysqli_query($sql,"SELECT assigned_to FROM tbl_task WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1) LIMIT 1");$task=$taskQuery?mysqli_fetch_assoc($taskQuery):null;
    if(!$task)taskRespond(['status'=>'error','message'=>'Task not found'],404);
    if((int)$task['assigned_to']!==$actorId)taskRespond(['status'=>'error','message'=>'Only the assigned employee can reply to this task'],403);
    $body=trim((string)($post['body']??''));if($body===''||mb_strlen($body)>10000)taskRespond(['status'=>'error','message'=>'Reply is required and must be under 10,000 characters'],400);
    $files=taskFiles();$body=mysqli_real_escape_string($sql,$body);
    if(!mysqli_query($sql,"INSERT INTO tbl_task_comment(company_id,task_id,employee_id,body) VALUES($companyId,$taskId,$actorId,'$body')")){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to save task reply'],500);}
    try{taskSaveFiles($files,$companyId,$taskId,$actorId,$sql);}catch(Throwable $error){logError('task',$error->getMessage());taskRespond(['status'=>'error','message'=>'Reply saved, but an attachment could not be saved'],500);}
    taskRespond(['status'=>'success','message'=>'Reply added']);
}

if($type===8){
    if(!$taskId)taskRespond(['status'=>'error','message'=>'Valid task id required'],400);
    $newStatus=(int)($post['task_status']??0);if(!in_array($newStatus,[1,2,3,4],true))taskRespond(['status'=>'error','message'=>'Status must be Open, In progress, Completed, or Cancelled'],400);
    $query=mysqli_query($sql,"SELECT assigned_to,task_status FROM tbl_task WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1) LIMIT 1");$task=$query?mysqli_fetch_assoc($query):null;
    if(!$task)taskRespond(['status'=>'error','message'=>'Task not found'],404);
    if((int)$task['assigned_to']!==$actorId)taskRespond(['status'=>'error','message'=>'Only the assigned employee can change task status'],403);
    $oldStatus=(int)$task['task_status'];if($oldStatus===$newStatus)taskRespond(['status'=>'error','message'=>'Task already has that status'],409);
    $startedSql=$newStatus===2?'started_at=COALESCE(started_at,NOW()),':'';$completedSql=$newStatus===3?'completed_at=NOW()':($newStatus===1?'completed_at=NULL':'');
    if(!mysqli_query($sql,"UPDATE tbl_task SET task_status=$newStatus,$startedSql$completedSql updated_by=$actorId WHERE id=$taskId AND company_id=$companyId AND is_deleted IN (0,1)")){logError('task',mysqli_error($sql));taskRespond(['status'=>'error','message'=>'Unable to update task status'],500);}
    mysqli_query($sql,"INSERT INTO tbl_task_status_history(company_id,task_id,employee_id,old_status,new_status) VALUES($companyId,$taskId,$actorId,$oldStatus,$newStatus)");
    taskRespond(['status'=>'success','message'=>'Task status updated']);
}

taskRespond(['status'=>'error','message'=>'Unsupported task API operation'],400);
?>
