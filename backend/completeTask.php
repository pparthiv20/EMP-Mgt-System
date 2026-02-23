<?php
header("Content-Type: application/json");
session_start();

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}
// session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Not logged in"]);
    exit;
}

$task_id = $_POST['task_id'] ?? 0;
$user_id = $_SESSION['user_id'];

/* employee can update ONLY own task */
$stmt = $conn->prepare(
    "UPDATE tasks 
     SET status='completed'
     WHERE task_id=? AND assigned_to=?"
);

$stmt->bind_param("ii", $task_id, $user_id);

if($stmt->execute() && $stmt->affected_rows > 0){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error"]);
}

$conn->close();
?>
