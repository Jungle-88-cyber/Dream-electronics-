<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db = "dream_electronics";
$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

function check_login(){
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php"); exit();
    }
}
function is_admin(){
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}
function check_admin(){
    if(!is_admin()){
        header("Location: dashboard.php"); exit();
    }
}
?>