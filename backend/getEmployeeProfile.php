<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

/* DEBUG — remove later */
if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "error" => "SESSION NOT FOUND"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT
        full_name,
        email,
        employee_code,
        department,
        role
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if($row = $result->fetch_assoc()){
    echo json_encode($row);
}else{
    echo json_encode([
        "error"=>"USER NOT FOUND",
        "user_id"=>$user_id
    ]);
}

$conn->close();
?>