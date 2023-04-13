<?php
require_once "user_data.php";
require_once "config.php";
require_once "login-controller.php";
const SENDER_EMAIL_ADDRESS = 'BTownStudentHousing@email.com';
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
        <a class = "btn active" href= "create-profile.php">Profile Creation</a>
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
                        <h4 class="listing_desc form-control text-center">Primary Street Address Address: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_primary" placeholder = "Enter your primary street address here" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Secondary Street Address Address: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_secondary" placeholder = "Enter your secondary street address here" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">City: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_city" placeholder = "Enter the name of city that your company is located in" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">State: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_state" placeholder = "Enter the name of the state here" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Zip: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "number" name = "realtor_zip" placeholder = "Enter the name of your zip here" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Phone: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "number" name = "realtor_phone" min ="1000000000" max ="10000000000" placeholder = "Enter your phone number here. ex) 0001112233" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Company: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_company" placeholder = "Enter your company here" required>
                    </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="submit_user" Value="Finish Registration and Get Verified!">
                    </div>
                </div>
            </div>
        </form>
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
            mail($user_email, $subject, ($message), $header);
        }
        // ob_start();
        //change if statements to redirect to verification.php
            if(isset($_POST['submit_user'])){
                $sql1 = "SELECT * FROM user WHERE email='$user_email'";
                $query1 = mysqli_query($conn, $sql1);
                if ($query1){
                    $fetch_assoc =mysqli_fetch_assoc($query1); 
                    $userid = $fetch_assoc['id'];
                    echo $userid; 
                    $r_p_address = $_POST['realtor_primary'];
                    $r_s_address = $_POST['realtor_secondary'];
                    $r_city = $_POST['realtor_city'];
                    $r_state = $_POST['realtor_state'];
                    $r_zip = $_POST['realtor_zip'];
                    $r_phone = $_POST['realtor_phone'];
                    $r_company = $_POST['realtor_company'];
                    $sql = "INSERT INTO realtor (userid, p_address, s_address, city, state, zip, phone, company) VALUES ('$userid','$r_p_address','$r_s_address','$r_city','$r_state','$r_zip','$r_phone','$r_company')";
                    $result = mysqli_query($conn, $sql);
                    if ($result){
                        $sql3 = "SELECT * FROM user WHERE email = '$user_email'"; 
                        $realtor_result2 = mysqli_query($conn, $sql3);
                        if(mysqli_num_rows($realtor_result2)>0){
                            $fetch_assoc =mysqli_fetch_assoc($realtor_result2);
                            $userid = $fetch_assoc['id'];
                            send_activation_email($user_email, $activation_code);
                            $verification_sql = "UPDATE realtor SET activation_code = '$activation_code' WHERE userid = '$userid'";
                            $verification_result = mysqli_query($conn,$verification_sql);
                        }
                        echo "Realtor profile created, now verify your account";
                        echo "<script>window.location.href='verification.php?name=$userid';</script>";
                    }
                }
            }
            //     $user_type = $_POST['user_type'];
            //     $sql = "INSERT INTO user (, full_name, first_name, last_name, email, verifiedEmail, picture, user_type) VALUES ('$user_oauth','$user_full_name','$user_fname','$user_lname','$user_email','$user_verify','$user_picture','$user_type')";
            //     $result = mysqli_query($conn, $sql);
            //     $id = '';
            //     if ($result){
            //         if ($user_type == "REALTOR"){
            //             //setting realtor redirect
            //             //$_SESSION['profile_url'] = "realtor-profile.php"; 
            //             //echo $_SESSION['profile_url']; 
            //             echo "<script>window.location.href='verification.php';</script>";
            //         }      
            //     }
            // }
                //Below updated 2.21 - Blake
                        // if ($result & $_SESSION['profile_url'] == "realtor-profile.php")
                        //     {
                        //         // echo "Your profile has been created!"; 
                        //         header("Location: verification.php");
                        //     }
                        //     elseif ($result & $_SESSION['profile_url'] == "student-profile.php") 
                        //     {
                        //         // echo "Your profile has been created!"; 
                        //         header("Location: home.php");
                        //     }
                        
        // ob_end_flush()       
        ?>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>