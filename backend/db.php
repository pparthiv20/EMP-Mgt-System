<?php
$conn = new mysqli("localhost","root","","uxinter");
if($conn->connect_error){
    die("DB Connection Failed");
}
?>
