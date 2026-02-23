<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

if($role === "admin"){

    $sql = "SELECT
                t.task_id,
                t.title,
                t.description,
                t.priority,
                t.status,
                t.deadline,
                u.full_name
            FROM tasks t
            JOIN users u ON t.assigned_to = u.user_id
            ORDER BY t.deadline ASC";

    $stmt = $conn->prepare($sql);

}else{

    $sql = "SELECT
                t.task_id,
                t.title,
                t.description,
                t.priority,
                t.status,
                t.deadline,
                u.full_name
            FROM tasks t
            JOIN users u ON t.assigned_to = u.user_id
            WHERE t.assigned_to = ?
            ORDER BY t.deadline ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$tasks = [];

while($row = $result->fetch_assoc()){
    $tasks[] = $row;
}

echo json_encode($tasks);

$conn->close();
?>
