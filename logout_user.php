<?php
require_once "user_data.php";
session_start();
$_SESSION = array();
session_unset();
session_destroy();
header('location: home.php');
?>