<?php
$conn = mysqli_connect("db.luddy.indiana.edu","i494f22_team38","my+sql=i494f22_team38","i494f22_team38");
//check connection
if ($conn === false){
    die("ERROR: Could not connect. ". mysqli_connect_error());
}

// database config, mostly done already
define('DB_HOST', 'db.luddy.indiana.edu');
define('DB_USERNAME', 'i494f22_team38');
define('DB_PASSWORD', 'my+sql=i494f22_team38');
define('DB_NAME', 'i494f22_team38');
define('DB_USER_TBL', 'user');



//Google API config - wont work until we download google api
define('GOOGLE_CLIENT_ID', '1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URL', 'https://cgi.luddy.indiana.edu/~team38/home.php');

//starting session
if(!session_id()){
    session_start();
}
//including google api client libary -> may need to change this
//require_once 'google-api-php-client/Google_Client.php';
//require_once 'google-api-php-client/contrib/Google_Oauth2Service.php';
require_once 'vendor/vendor/autoload.php';
//vendor/vendor/composer/876c60f7/googleapis-google-api-php-client-services-d8ffb97/autoload.php

//Call google API
$gClient = new Google_Client();
setApplicationName($gClient,'B-Town Student Housing');
setClientID($gClient, '1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com');
setClientSecret($gClient, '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');
setRedirectUri($gClient, 'https://cgi.luddy.indiana.edu/~team38/home.php');
addScope($gClient, "email");
addScope($gClient, "profile");

$google_oauthV2 = new Google_Oauth2Service($gClient); 
?>