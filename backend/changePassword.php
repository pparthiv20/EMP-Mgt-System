<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$current = $_POST['current_password'] ?? "";
$new     = $_POST['new_password'] ?? "";
$confirm = $_POST['confirm_password'] ?? "";

if($new !== $confirm){
    echo json_encode(["status"=>"error","message"=>"Passwords do not match"]);
    exit;
}

/* get current password */
$stmt = $conn->prepare("SELECT password FROM users WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if($current !== $result['password']){
    echo json_encode(["status"=>"error","message"=>"Wrong current password"]);
    exit;
}

/* update password */
$update = $conn->prepare(
    "UPDATE users SET password=? WHERE user_id=?"
);
$update->bind_param("si",$new,$user_id);

if($update->execute()){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error","message"=>"Update failed"]);
}

$conn->close();
?>