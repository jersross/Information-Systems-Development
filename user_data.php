<?php
require "connection.php";
if(isset($_SESSION['login_id'])){
    header('Location: user_profile.php');
    exit;
}

require 'google-api/vendor/autoload.php';
//creating new google client instance
$client = new Google_Client();
//Our client ID
$client = setClientID('1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com');
//Enter our client secret here 
$client = setClientSecret('secret client');
//Redirect URL
$client = setRedirectUri('https://cgi.luddy.indiana.edu/~team38/user_profile.php');
// if isset(!userid) 
// header(location: user-type.php)
// if userid == IU housing -> insert into on-campus.php 
?>
