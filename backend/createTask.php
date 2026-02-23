<?php
header("Content-Type: application/json");
// session_start();
session_start();

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}
require_once "db.php";

/* check login */
if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Not logged in"]);
    exit;
}

$assigned_by = $_SESSION['user_id'];

$title       = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$assigned_to = $_POST['assigned_to'] ?? '';
$priority    = $_POST['priority'] ?? 'medium';
$status      = $_POST['status'] ?? 'pending';
$deadline    = $_POST['deadline'] ?? '';

if($title=="" || $assigned_to=="" || $deadline==""){
    echo json_encode([
        "status"=>"error",
        "message"=>"Required fields missing"
    ]);
    exit;
}

/* insert task */
$sql = "INSERT INTO tasks
(title, description, assigned_to, assigned_by, priority, status, assigned_date, deadline)
VALUES (?, ?, ?, ?, ?, ?, CURDATE(), ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssiisss",
    $title,
    $description,
    $assigned_to,
    $assigned_by,
    $priority,
    $status,
    $deadline
);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error","message"=>"Insert failed"]);
}

$conn->close();
?>
