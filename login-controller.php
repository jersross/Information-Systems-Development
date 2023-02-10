<?php
require_once "user_data.php";
ini_set('display_errors', 1);
require_once "config.php";
//new stuff
if(isset($_POST['credential'])){
    //$token = $gClient ->fetchAccessTokenWithAuthCode($_POST['credential']);
    $CLIENT_ID = '';
    $client_id = '1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com';
    $gClient = new Google_Client(['1049588999197-7ogdact8t9k91da1q3s5k27mqn9jrip9.apps.googleusercontent.com' =>$CLIENT_ID]);
    $token = $_POST['credential'];
    $payload = $gClient->verifyIdToken($token);
    if ($payload){
        $userid = $payload['sub'];
        $_SESSION['user_token'] = $userid;
    }
    echo $token;
    //$token = $gClient->getAccessToken();
    //echo $token;
    //$_SESSION['id'] = $token['id'];
    //$_SESSION['sess'] = $token['session'];
    //$_SESSION['email'] = $token['email'];
    //echo $_SESSION['id'];
}
//     $gClient->setAccessToken($_SESSION['user_token']);
//     //$_SESSION['user_token'] = $token;
//     //get data from google
//     $google_oauth = new Google_Service_Oauth2($gClient);
//     //$google_account_info = get(userinfo_v2_me($google_oauth));
//     $google_account_info = $google_oauth->userinfo->get();
//     $userinfo = array(
//         'email' => $google_account_info['email'],
//         'first_name' => $google_account_info['givenName'],
//         'last_name' => $google_account_info['familyName'],
//         'gender' => $google_account_info['gender'],
//         'picture' => $google_account_info['picture'],
//         'verifiedEmail' => $google_account_info['verifiedEmail'],
//         'token' => $google_account_info['id'],
//     );
//     //check if user exists in db
//     $useremail = $userinfo['email'];
//     $sql = "SELECT * FROM user WHERE email = '$useremail'";
//     $result = mysqli_query($conn, $sql);
//     if(mysqli_num_rows($result) > 0){
//         //user exists
//         $userinfo = mysqli_fetch_assoc($result);
//         $token = $userinfo['token'];
//     } else{
//         //user doesn't exist
//         //setting insert variables
//         $user_email = $userinfo['email'];
//         $user_fname = $userinfo['first_name'];
//         $user_lname = $userinfo['last_name'];
//         $user_gender = $userinfo['gender'];
//         $user_picture = $userinfo['picture'];
//         $user_veremail = $userinfo['verifiedEmail'];
//         $user_token = $userinfo['token'];
//         $sql = "INSERT INTO user (email, first_name, last_name, gender, picture, verifiedEmail, token) VALUES ('$user_email','$user_fname','$user_lname','$user_gender','$user_picture','$user_veremail','$user_token')";
//         $result = mysqli_query($conn, $sql);
//         if ($result){
//             $token = $userinfo['token'];
//         }else {
//             echo "User is not created";
//             die();
//         }
//     }
//     $_SESSION['user_token'] = $token;
// }   else{
   
//     //save user data into session
//     if (!isset($_SESSION['user_token'])){
//         header('Location: home.php'); 
//         die();
//     }
//     //checking is user exists in db
//     //setting session variable
//     $session_token = $_SESSION['user_token'];
//     $sql = "SELECT * FROM user WHERE token = '$session_token'"; 
//     $result = mysqli_query($conn, $sql); 
//     if (mysqli_num_rows($result) > 0) {
//         //user exits
//         $userinfo = mysqli_fetch_assoc($result);
//         header("Location: home.php"); 
//     }
// }
?>


//for setcookie change to:
$_SESSION['id'] = $info['id']; 
$_SESSION['sess'] = $info['session'];
$_SESSION['email'] = $info['email'];