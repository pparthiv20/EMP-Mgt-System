<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

$task_id   = $_POST['task_id'];
$title     = $_POST['title'];
$desc      = $_POST['description'];
$priority  = $_POST['priority'];
$status    = $_POST['status'];
$deadline  = $_POST['deadline'];

$stmt = $conn->prepare(
"UPDATE tasks
 SET title=?, description=?, priority=?, status=?, deadline=?
 WHERE task_id=?"
);

$stmt->bind_param(
"sssssi",
$title,
$desc,
$priority,
$status,
$deadline,
$task_id
);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error"]);
}

$conn->close();
?>
