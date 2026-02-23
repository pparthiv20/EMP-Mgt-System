<?php
header("Content-Type: application/json");
require_once "db.php";

/* EMPLOYEE COUNT */
$empQuery = $conn->query(
    "SELECT COUNT(*) as total FROM users WHERE role='employee'"
);
$employees = $empQuery->fetch_assoc()['total'];

/* TASK COUNTS */
$statusQuery = $conn->query("
    SELECT status, COUNT(*) as count
    FROM tasks
    GROUP BY status
");

$stats = [
    "completed" => 0,
    "pending" => 0,
    "progress" => 0,
    "overdue" => 0
];

while($row = $statusQuery->fetch_assoc()){
    $stats[$row['status']] = (int)$row['count'];
}

$totalTasks = array_sum($stats);

/* OVERDUE TASK LIST */
$overdueQuery = $conn->query("
    SELECT t.title,t.description,t.deadline,t.priority,
           u.full_name
    FROM tasks t
    JOIN users u ON t.assigned_to=u.user_id
    WHERE t.status='overdue'
    ORDER BY t.deadline ASC
");

$overdueTasks = [];

while($row = $overdueQuery->fetch_assoc()){
    $overdueTasks[] = $row;
}

echo json_encode([
    "employees"=>$employees,
    "totalTasks"=>$totalTasks,
    "stats"=>$stats,
    "overdue"=>$overdueTasks
]);

$conn->close();
?>
