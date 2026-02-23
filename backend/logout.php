<?php
session_start();

/* remove all session data */
$_SESSION = [];

/* destroy session */
session_destroy();

/* optional: delete session cookie */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

echo json_encode([
    "status" => "success"
]);
?>