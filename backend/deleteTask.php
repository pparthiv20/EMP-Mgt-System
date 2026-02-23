<?php
header("Content-Type: application/json");
// session_start();
session_start();

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}
require_once "db.php";

/* security check */
if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>"error",
        "message"=>"Not logged in"
    ]);
    exit;
}

$task_id = $_POST['task_id'] ?? '';

if($task_id == ""){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid task"
    ]);
    exit;
}

/* delete query */
$stmt = $conn->prepare("DELETE FROM tasks WHERE task_id=?");
$stmt->bind_param("i", $task_id);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode([
        "status"=>"error",
        "message"=>"Delete failed"
    ]);
}

$conn->close();
?>
