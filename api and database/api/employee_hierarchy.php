<?php
/** Active employee IDs visible to an employee: self plus reporting descendants. */
function employeeHierarchyIds(mysqli $db, int $companyId, int $actorId): array {
    $result = mysqli_query($db, "SELECT id, reporting_to FROM tbl_employee WHERE company_id=$companyId AND status=1 AND is_deleted=1");
    if (!$result) return [$actorId];
    $children = [];
    while ($row = mysqli_fetch_assoc($result)) $children[(int)($row['reporting_to'] ?? 0)][] = (int)$row['id'];
    $visible = [$actorId => true]; $queue = [$actorId];
    while ($queue) {
        $parent = array_shift($queue);
        foreach ($children[$parent] ?? [] as $child) if (!isset($visible[$child])) { $visible[$child] = true; $queue[] = $child; }
    }
    return array_map('intval', array_keys($visible));
}
function employeeHierarchySql(mysqli $db, int $companyId, int $actorId, string $field='employee_id', int $selected=0): string {
    $ids = employeeHierarchyIds($db, $companyId, $actorId);
    if ($selected > 0) $ids = in_array($selected, $ids, true) ? [$selected] : [];
    return $ids ? "$field IN (".implode(',', $ids).")" : '1=0';
}
function employeeHierarchyList(mysqli $db, int $companyId, int $actorId): array {
    $ids = employeeHierarchyIds($db, $companyId, $actorId); $in = implode(',', $ids);
    $result = mysqli_query($db, "SELECT e.id,e.full_name,e.designation,e.reporting_to,r.name AS role_name FROM tbl_employee e LEFT JOIN tbl_role r ON r.id=e.role_id WHERE e.company_id=$companyId AND e.id IN ($in) ORDER BY e.full_name");
    $rows=[]; if ($result) while ($row=mysqli_fetch_assoc($result)) $rows[]=$row; return $rows;
}
