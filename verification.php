<?php
require_once "user_data.php";
require_once "config.php";
require_once "login-controller.php";
const APP_URL = 'https://cgi.luddy.indiana.edu/~team38';
const SENDER_EMAIL_ADDRESS = 'no-reply@email.com';

//ini_set('display_errors', 1);
//if(!isset($_SESSION['user_token'])){
//    header("login-user.php");
//}
// turning session into variables
if (isset($_SESSION['user_token'])){
    $user_full_name = $_SESSION['user_full_name'];
    $user_fname = $_SESSION['user_fname'];
    $user_lname = $_SESSION['user_lname'];
    $user_email = $_SESSION['user_email'];
    $user_verify = $_SESSION['user_verify'];
    $user_picture = $_SESSION['user_picture'];
    $user_oauth = $_SESSION['user_token'];
}else{
    $user_full_name = 'full name';
    $user_fname = 'first name';
    $user_lname = 'last name';
    $user_email = 'email ';
    $user_verify = '';
    $user_picture = '';
    $user_oauth = '';
}
function generate_activation_code()
{
    return bin2hex(random_bytes(16));
}
$activation_code = generate_activation_code();


function send_activation_email($user_email, $activation_code)
{
    // create the activation link
    $activation_link = APP_URL . "/verficiation.php?email=$user_email&activation_code=$activation_code";

    // set email subject & body
    $subject = 'Please activate your account';
    $message = <<<MESSAGE
            Hi,
            Please click the following link to activate your account:
            $activation_link
            MESSAGE;
    // email header
    $header = "From:" . SENDER_EMAIL_ADDRESS;

    // send the email
    mail($user_email, $subject, nl2br($message), $header);

}
function activate_user(int $main_realtor_id)
{
    $sql = 'UPDATE realtor
            SET active = 1,
            WHERE userid=userid';
}
if (isset($main_fetch_realtor)){
    generate_activation_code();
    $sql2 = "SELECT active from realtor WHERE active === 0";
    $query2 = mysqli_query($conn, $sql2);
    if ($query2){
    $sql3 = "INSERT INTO realtor (activation_code) VALUES ('$activation_code')";
    $query3 = mysqli_query($conn, $sql3);
        if ($query3){
        send_activation_email($user_email, $activation_code);
    }
    }
}
 
// test
/* $sql_active = "SELECT * FROM user WHERE email='$user_email'"; 
$active_query = mysqli_query($conn, $sql_active);
if (mysqli_($active_query)>0){

} else{

}
$sql2 = "SELECT * FROM user WHERE email='$user_email'";
$sql3 = "SELECT active FROM realtor";
$mysqli->multi_query($active);
$sql2 = "SELECT * FROM user WHERE email='$user_email'";
$query2 = mysqli_query($conn, $sql2);
if ($query2){
    $fetch_assoc =mysqli_fetch_assoc($query1); 
    $userid = $fetch_assoc['id'];
    echo $userid;
        if $sql3 = "SELECT * FROM realtor WHERE active ===0";

} */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "css/styles.css"> 
    <link rel="stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>B-Town Student Housing Home Page</title>
</head>
<body class= "body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn btn" href= "map.php">Map</a>
        <a class = "btn active" href= "verification.php">Realtor Verification</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "container-fluid mt-5">
        <div class = "row justify-content-right">
            <div class="col-2 form">
                <div class="form-control"><img src ='<?php echo $user_picture; ?>' alt = "profile image"></div>
            </div>
            <div class="col-4 offset-sm-2 form">
                <div class="welcome"><?php echo "<h1 class='text-center'> Welcome ".$user_full_name."</h1>";?></div>
            </div>
        </div>
        <div class = "row justify-content-center mt-4">
            <div class = "col-8 form">
                <div class= "heading"><h3 class="text-center">Finish Creating Your Realtor Profile!</h3></div>
            </div>
        </div>
        <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center mt-4">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Realtor Email: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_primary" placeholder = "Enter your email here" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Authorization Code: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_secondary" placeholder = "Enter your code here" required>
                    </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="submit_user" Value="Finish Registration and Get Verified!">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>