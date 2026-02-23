<?php
header("Content-Type: application/json");
require_once "db.php";

/* total tasks */
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM tasks");
$total = $totalQuery->fetch_assoc()['total'];

/* completed tasks */
$completedQuery = $conn->query(
    "SELECT COUNT(*) as completed 
     FROM tasks 
     WHERE status='completed'"
);
$completed = $completedQuery->fetch_assoc()['completed'];

$percent = 0;

if($total > 0){
    $percent = round(($completed / $total) * 100);
}

echo json_encode([
    "total"=>$total,
    "completed"=>$completed,
    "percent"=>$percent
]);

$conn->close();
?>
