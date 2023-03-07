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
//setting variables for ENTIRE website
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
    $main_sql = "SELECT * FROM user WHERE email='$user_email'";
    $user_result1 = mysqli_query($conn, $main_sql);
    if (mysqli_num_rows($user_result1)>0){
        $fetch_Users1 = mysqli_fetch_assoc($user_result1);
        //setting extra user variables, then the logic will set realtor variables if the user is a realtor
        $MAIN_userid = $fetch_Users1['id']; 
        $MAIN_usertype = $fetch_Users1['user_type']; 
        if ($MAIN_usertype == "REALTOR"){
            $SQL = "SELECT * FROM realtor WHERE userid = '$MAIN_userid'"; 
            $realtor_result1 = mysqli_query($conn, $SQL);
            if(mysqli_num_rows($realtor_result1)>0){
                //setting assoc variable
                //to test if user is realtor, call (if(isset($main_realtor_id))){logic}.... this will test if the realtor id is assigned.
                //meaining, if the realtorid variable is not assigned, the user is not a realtor. 
                $main_fetch_realtor = mysqli_fetch_assoc($realtor_result1);
                //setting realtor variables
                $main_realtor_id = $main_fetch_realtor['userid'];  
                $main_realtor_address1 = $main_fetch_realtor['p_address'];
                $main_realtor_address2 = $main_fetch_realtor['s_address'];
                $main_realtor_city = $main_fetch_realtor['city'];
                $main_realtor_state = $main_fetch_realtor['state'];
                $main_realtor_phone = $main_fetch_realtor['phone'];
                $main_realtor_company = $main_fetch_realtor['company'];
                $main_realtor_active = $main_fetch_realtor['active'];
                $main_realtor_code = $main_fetch_code['code'];
                // adding function that returns true if realtor is active
                function is_user_active($realtor){
                    return (int)$realtor['active'] === 1;
                }
            }
        }
    }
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