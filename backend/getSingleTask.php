<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

$task_id = $_GET['task_id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM tasks WHERE task_id=?");
$stmt->bind_param("i",$task_id);
$stmt->execute();

$result = $stmt->get_result();
echo json_encode($result->fetch_assoc());

$conn->close();
?>
