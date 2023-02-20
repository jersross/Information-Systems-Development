<?php
$conn = mysqli_connect("db.luddy.indiana.edu","i494f22_team38","my+sql=i494f22_team38","i494f22_team38");
//check connection
if ($conn === false){
    die("ERROR: Could not connect. ". mysqli_connect_error());
}

//include autoload
//require_once 'vendor/vendor/composer/876c60f7/googleapis-google-api-php-client-services-d8ffb97/autoload.php';


// database config, mostly done already
//define('DB_HOST', 'db.luddy.indiana.edu');
//define('DB_USERNAME', 'i494f22_team38');
//define('DB_PASSWORD', 'my+sql=i494f22_team38');
//define('DB_NAME', 'i494f22_team38');
//define('DB_USER_TBL', 'user');



//Google API config - wont work until we download google api
//define('GOOGLE_CLIENT_ID', '1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com');
//define('GOOGLE_CLIENT_SECRET', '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');
//define('GOOGLE_REDIRECT_URL', 'https://cgi.luddy.indiana.edu/~team38/login-user.php');

//starting session

//including google api client libary -> may need to change this
require_once  'google-api-php-client/vendor/autoload.php';
require_once 'google-api-php-client/src/Client.php';
session_start();
if (isset($_SESSION['user_token'])){
    $user_full_name = $_SESSION['user_full_name'];
    $user_fname = $_SESSION['user_fname'];
    $user_lname = $_SESSION['user_lname'];
    $user_email = $_SESSION['user_email'];
    $user_verify = $_SESSION['user_verify'];
    $user_picture = $_SESSION['user_picture'];
    $user_oauth = $_SESSION['user_token'];
    $profile_url = $_SESSION['profile_url'];
}



//Call google API
//$gClient = new Google_Client();
//$gClient-> setApplicationName('B-Town Student Housing');
//$gClient -> setAuthConfig('client_secret.json');
//$gClient -> setClientId('1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com');
//$gClient -> setClientSecret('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');
//$gClient -> setRedirectUri('https://cgi.luddy.indiana.edu/~team38/login-controller.php');
//$gClient -> addScope("https://www.googleapis.com/auth/plus.login https://www.googleapis.com/auth/userinfo.email");
//$gClient -> addScope("https://www.googleapis.com/auth/userinfo.profile");

//$login_url = createAuthUrl($gClient);
//session_start()
?>