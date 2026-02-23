<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status" => "error",
        "message" => "Not logged in"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

/* get last login from DB */
$stmt = $conn->prepare("
    SELECT last_login
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "name"   => $_SESSION['name'],
    "role"   => $_SESSION['role'],
    "last_login" => $user['last_login']
]);

$conn->close();
?>