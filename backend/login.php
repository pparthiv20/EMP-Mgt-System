<?php
header("Content-Type: application/json");
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();
session_regenerate_id(true);
session_start();

require_once "db.php";   // database connection

// get POST data
$email = isset($_POST['email']) ? trim($_POST['email']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";

// validation
if($email === "" || $password === ""){
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required."
    ]);
    exit;
}

/*
   USERS TABLE EXPECTED:
   id | full_name | email | password | role
*/

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows === 1){

    $user = $result->fetch_assoc();

    // SIMPLE password check (for learning project)
    // later use password_hash()
    if($password === $user['password']){

        // create session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['full_name'];

        // update last login
        $update = $conn->prepare(
            "UPDATE users SET last_login = NOW() WHERE user_id = ?"
        );
        $update->bind_param("i", $user['user_id']);
        $update->execute();

        echo json_encode([
            "status" => "success",
            "role" => $user['role']
        ]);

    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Invalid password."
        ]);
    }

}else{
    echo json_encode([
        "status" => "error",
        "message" => "User not found."
    ]);
}

$stmt->close();
$conn->close();
?>
