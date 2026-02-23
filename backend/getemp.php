<?php
header("Content-Type: application/json");
require_once "db.php";

$sql = "SELECT user_id,full_name,email,department,employee_code,role,status 
        FROM users
        ORDER BY role DESC, full_name ASC";

$result = $conn->query($sql);

$employees = [];

while($row = $result->fetch_assoc()){
    $employees[] = $row;
}

echo json_encode($employees);

$conn->close();
?>
