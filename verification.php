<?php
require_once "user_data.php";
require_once "config.php";
const APP_URL = 'https://cgi.luddy.indiana.edu/~team38';
const SENDER_EMAIL_ADDRESS = 'no-reply@email.com';
$user_fname = $_SESSION['user_fname'];
$user_profile = $_SESSION['profile_url'];

//ini_set('display_errors', 1);
//if(!isset($_SESSION['user_token'])){
//    header("login-user.php");
//}
// turning session into variables
<<<<<<< HEAD
// if (isset($_SESSION['user_token'])){
//     $user_full_name = $_SESSION['user_full_name'];
//     $user_fname = $_SESSION['user_fname'];
//     $user_lname = $_SESSION['user_lname'];
//     $user_email = $_SESSION['user_email'];
//     $user_verify = $_SESSION['user_verify'];
//     $user_picture = $_SESSION['user_picture'];
//     $user_oauth = $_SESSION['user_token'];
// }else{
//     $user_full_name = 'full name';
//     $user_fname = 'first name';
//     $user_lname = 'last name';
//     $user_email = 'email ';
//     $user_verify = '';
//     $user_picture = '';
//     $user_oauth = '';
// }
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
    "SELECT active from realtor WHERE active=== 0";
    "INSERT INTO realtor (activation_code) VALUES ('$activation_code')";
    send_activation_email($user_email, $activation_code);
    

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

=======

if (isset($_SESSION['user_token']))
{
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
                // setting additional realtor variables
                $main_realtor_active = $main_fetch_realtor['active'];
                $main_realtor_code = $main_fetch_realtor['activation_code'];
                // $activation_code = generate_activation_code();
                // send_activation_email($user_email, $activation_code);
                // $sql = "INSERT INTO realtor (activation_code) VALUES ('$activation_code')";
                // $result = mysqli_query($conn,$sql);
                // if ($result){
                //     echo "Code has been sent to email";
                // }
            }
        }
    }
}
else
{
    $user_full_name = 'full name';
    $user_fname = 'first name';
    $user_lname = 'last name';
    $user_email = 'email ';
    $user_verify = '';
    $user_picture = '';
    $user_oauth = '';
}
>>>>>>> d9dc3fe9c3ca6c69b1a7c6dc32f42a744599931e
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
            <a class = "btn btn" href = "logout-user.php">Logout</a> 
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
                <div class= "heading"><h3 class="text-center">Validate Your Realtor Profile!</h3></div>
            </div>
        </div>

        <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center mt-4">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Realtor Email: </h4>
                    </div>
                    <div class="col-9">
                        <div class="form-control"><?php echo $user_email;?></div>
                    </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Authorization Code: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_secondary" placeholder = "Enter verfication code here" required>
                    </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="submit_user" Value="Verify your account now!"></div><!--value was "Finish Registration and Get Verified!" which is same as realtor prof so i changed it-->
                </div>
            </div>
        </div>
        </form>
        <!-- Test -->
        <!-- <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center mt-4">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Realtor Email: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control"
                    </div>
                </div>

    <?php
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
                Hi! Your realtor activation code is:
                $activation_code
                Please write down or copy this code to use in activating your account.
                MESSAGE;
        // email header
        $header = "From:" . SENDER_EMAIL_ADDRESS;

        generate_activation_code();
        //send_activation_email('user_email', 'activation_code');
        // send the email
        mail($user_email, $subject, nl2br($message), $header);
    }

// send_activation_email($user_email,$activation_code);
    if (isset($main_fetch_realtor)){
        $sql3 = "SELECT * FROM user WHERE email = '$user_email'"; 
        $realtor_result2 = mysqli_query($conn, $sql3);
        if(mysqli_num_rows($realtor_result2)>0){
            $fetch_assoc =mysqli_fetch_assoc($realtor_result2);
            $userid = $fetch_assoc['id'];
            echo $userid;  
            // $main_realtor_code = $main_fetch_realtor['activation_code'];
            // $activation_code = generate_activation_code();
            send_activation_email($user_email, $activation_code);
            $sql = "INSERT INTO realtor (activation_code) VALUES ('$activation_code')";
            $result = mysqli_query($conn,$sql);
        }
    }

    // "SELECT active from realtor WHERE active=== 0";
    // Select statement before Insert statement
    // generate_activation_code();
    // send_activation_email($user_email, $activation_code);
        // $sql1 = "SELECT * FROM user WHERE email='$user_email'";
        // $query1 = mysqli_query($conn, $sql1);
        // $SQL = "SELECT * FROM realtor WHERE userid = '$MAIN_userid'"; 
        // $realtor_result = mysqli_query($conn, $SQL);
        // if(mysqli_num_rows($realtor_result)>0){
        
        



// }

// Need to do a statement to match activation code instead of inserting below. Code should be inserted in database upon launching verification page.
if (isset($_POST['submit_user']))
{
    $user_verify = $_POST['user_verify'];
    //generate_activation_code();
    //send_activation_email($user_email, $activation_code);
    //Query
    $sql = "INSERT INTO realtor (activation_code) 
            VALUES ('$activation_code');
            UPDATE realtor
            SET active = 1
            WHERE userid=userid";
    $result = mysqli_query($conn, $sql);
}

 

?>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>