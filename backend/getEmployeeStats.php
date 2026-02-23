<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error"]);
    exit;
}

$user_id = $_SESSION['user_id'];

/* count tasks for this employee */
$sql = "
SELECT
    COUNT(*) AS total,
    SUM(status='completed') AS completed,
    SUM(status='pending') AS pending,
    SUM(status='overdue') AS overdue
FROM tasks
WHERE assigned_to = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

echo json_encode($result);

$conn->close();
?>
