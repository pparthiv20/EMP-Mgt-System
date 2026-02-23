<?php
header("Content-Type: application/json");
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Not logged in"]);
    exit;
}
if($_SESSION['role'] !== 'admin'){
    echo json_encode(["status"=>"error","message"=>"Access denied"]);
    exit;
}

/* get form values */
$name   = $_POST['full_name'] ?? '';
$email  = $_POST['email'] ?? '';
$pass   = $_POST['password'] ?? '';
$dept   = $_POST['department'] ?? '';
$role   = $_POST['role'] ?? 'employee';
$status = $_POST['status'] ?? 'active';

if($name=="" || $email=="" || $pass==""){
    echo json_encode(["status"=>"error","message"=>"Missing fields"]);
    exit;
}

/* INSERT employee FIRST */
$stmt = $conn->prepare(
"INSERT INTO users
(full_name, email, password, department, role, status)
VALUES (?,?,?,?,?,?)"
);

$stmt->bind_param(
"ssssss",
$name,
$email,
$pass,
$dept,
$role,
$status
);

if(!$stmt->execute()){
    echo json_encode([
        "status"=>"error",
        "message"=>$stmt->error
    ]);
    exit;
}

/* ✅ GET AUTO INCREMENT ID */
$newId = $conn->insert_id;

/* ✅ GENERATE EMP CODE */
$empCode = "EMP" . str_pad($newId, 3, "0", STR_PAD_LEFT);

/* ✅ UPDATE RECORD WITH CODE */
$update = $conn->prepare(
"UPDATE users SET employee_code=? WHERE user_id=?"
);
$update->bind_param("si", $empCode, $newId);
$update->execute();

echo json_encode(["status"=>"success"]);
// echo json_encode($_POST);
exit;
$conn->close();
?>
