<?php
require_once "user_data.php";
require_once "config.php";
session_start();
session_unset('user_token');
session_unset('userData');
revokeToken($gClient);
session_destroy();
header('location: home.php');
?>