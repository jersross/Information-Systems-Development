<?php
require_once "config.php"; 
if (!isset($_SESSION['user_token'])){
    echo '<scipt> alert ("Please login to access this page!")</script>';
    header('Location: login-user.php'); 
}
?>