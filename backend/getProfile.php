<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

/* check login */
if(!isset($_SESSION['user_id'])){
    echo json_encode(["error"=>"not_logged_in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT full_name,email,employee_code,department,role
        FROM users
        WHERE user_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo json_encode($user);

$conn->close();
?>
