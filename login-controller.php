<?php
//require_once "user_data.php";
//ini_set('display_errors', 1);
require_once "config.php";
require_once "login-controller-base.php";
$main_realtor_id = $main_fetch_realtor['userid'];
//new stuff
if (!$oauth_credentials = getOAuthCredentialsFile()){
    echo "missing Oauth2 credentials file";
    //return;
}
$redirect_uri = "https://cgi.luddy.indiana.edu/~team38/login-controller.php";
$gClient = new Google\Client();
$gClient ->setAuthConfig($oauth_credentials);
$gClient -> setRedirectUri($redirect_uri);
$service = $gClient->getOAuth2Service();
//if(isset($_POST['credential'])){
if(isset($_POST['credential'])){
    $id_token = $_POST['credential'];
    //$token = $gClient->fetchAccessTokenWithAuthCode($_POST['credential']);
    $payload = $gClient->verifyIdToken($id_token);
    if($payload){
        //setting variables from google taken & getting ready for sql insert
        $user_uid = $payload['sub'];
        $_SESSION['user_full_name'] = $payload['name'];
        $_SESSION['user_fname'] = $payload['given_name'];
        $_SESSION['user_lname'] = $payload['family_name'];
        $_SESSION['user_email'] = $payload['email'];
        $_SESSION['user_verify'] = $payload['email_verified'];
        $_SESSION['user_picture'] = $payload['picture'];
        $_SESSION['user_token'] = $user_uid;
        //$user_email = $_SESSION['user_email'];
        //checking if user exists in db using user_email
        $user_email = $_SESSION['user_email'];
        $sql = "SELECT * FROM user WHERE email = '$user_email'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result)> 0){
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_token'] = $user['oauth_uid'];
            $_SESSION['user_type'] = $user['user_type'];
            if ($_SESSION['user_type']=="REALTOR"){
                $_SESSION['profile_url'] = "realtor-profile.php";
                $sql5 = "SELECT active FROM realtor Where userid = '$main_realtor_id'";
                $realtor_restriction = mysqli_query($conn, $sql5);
                if($realtor_restriction){
                    $email_fetch =  mysqli_fetch_assoc($realtor_restriction);
                    $fetch_email = $email_fetch['active'];
                    if($fetch_email == 0){
                        header("Location: verification.php");
                    }
                    else{
                        header("Location: home.php");
                    }
                }
                    
                }
            else{
                $_SESSION['profile_url'] = "student-profile.php";
                header("Location: home.php");
            }    
            }
        else{
            //flow for redirecting user to create profile
            header("Location: create-profile.php");
        }    
        } 
            
        //header("Location: home.php"); 
    }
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
//         // make flow chart for db - brainstorm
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

//USE THIS CODE
// $sql = "INSERT INTO user (oauth_uid, full_name, first_name, last_name, email, verfiedEmail, picture) VALUES ('$user_uid','$user_full_name','$user_fname','$user_lname','$user_email','$user_verify','$user_picture')";
//             $result = mysqli_query($conn,$sql);
//             if ($result){
//                 header("Location: create-profile.php");
//             } else{
//                 echo "User is not created";
//                 die();
//             }
?>
