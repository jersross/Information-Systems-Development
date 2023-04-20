<?php
//require_once "user_data.php";
//ini_set('display_errors', 1);
require_once "config.php";
require_once "login-controller-base.php";
//$main_realtor_id = $main_fetch_realtor['userid'];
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
                $main_realtor_id = $main_fetch_realtor['userid'];
                $_SESSION['profile_url'] = "realtor-profile.php";
                //$sql5 = "SELECT active FROM realtor WHERE userid = '$main_realtor_id'"; /* Putting quotes around this variable lets any realtor (verified or not) have access to home page. Without the quotes, it doesn't let verified realtor to home page */
                //$sql5 = "SELECT * FROM realtor WHERE userid = '$main_realtor_id'";
                //$result = mysqli_query($conn, $sql5);
                //$row = mysqli_fetch_assoc($result);
                //$realtor_restriction = intval($row['active']);
                //$realtor_restriction = $row['active'];
                //var_dump($realtor_restriction == 0);
                $main_realtor_active1 = intval(trim($main_realtor_active));
                echo $main_realtor_active1; 
                if($main_realtor_active1 === 1){
                    //header("Location: verification.php");
                    header("Location: home.php");
                } else{
                    //header("Location: home.php");
                    header("Location: verification.php");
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
    }
?>
