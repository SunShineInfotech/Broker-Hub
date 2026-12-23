<?php
// v1_api/employee_hierarchy.php

/** Employee own ID + all employees who report to him (all levels) */
function employeeHierarchyIds($db, $companyId, $actorId) {
    $result = dbQ($db, "SELECT id, reporting_to FROM tbl_employee WHERE company_id = $companyId AND status = 1 AND is_deleted = 1");

    if (!$result) {
        return [(int)$actorId];
    }

    // Group employees by their manager
    $children = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $manager_id = (int)($row['reporting_to'] ?? 0);
        $children[$manager_id][] = (int)$row['id'];
    }

    // Start from own ID and add team level by level
    $ids = [(int)$actorId];
    for ($i = 0; $i < count($ids); $i++) {
        foreach ($children[$ids[$i]] ?? [] as $child_id) {
            if (!in_array($child_id, $ids, true)) {
                $ids[] = $child_id;
            }
        }
    }

    return $ids;
}

/** WHERE condition for team records */
function employeeHierarchySql($db, $companyId, $actorId, $field = 'employee_id', $selected = 0) {
    $ids = employeeHierarchyIds($db, $companyId, $actorId);

    if ($selected > 0) {
        if (!in_array((int)$selected, $ids, true)) {
            return '1=0';
        }
        return "$field IN ($selected)";
    }

    return "$field IN (" . implode(',', $ids) . ")";
}

/** Team employee list for dropdown */
function employeeHierarchyList($db, $companyId, $actorId) {
    $ids = implode(',', employeeHierarchyIds($db, $companyId, $actorId));

    $result = dbQ($db, "SELECT e.id, e.full_name, e.designation, e.reporting_to, r.name AS role_name
                        FROM tbl_employee e
                        LEFT JOIN tbl_role r ON r.id = e.role_id
                        WHERE e.company_id = $companyId AND e.id IN ($ids)
                        ORDER BY e.full_name");
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}
?>
