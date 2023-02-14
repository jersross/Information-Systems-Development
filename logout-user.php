<?php
require_once "user_data.php";
require_once "login-controller.php";
session_start();
session_unset('user_token');
//session_unset('userData');
session_destroy();
header('location: home.php');
?>