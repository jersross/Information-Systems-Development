<?php
require_once "user_data.php"; /* Don't need to double check this file */
require_once "config.php";
require_once "login-controller.php";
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
        <a class = "btn btn" href= "create-profile.php">Profile Creation</a>
        <a class = "btn active" href= "contact-form.php">Contact Form</a>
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
                <div class= "heading"><h3 class="text-center">Finish Creating Your Profile!</h3></div>
            </div>
        </div>
        <!-- <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center mt-4">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">First Name: </h4>
                    </div>
                    <div class="col-9">
                        <div class="form-control"><?php echo $user_fname; ?></div>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Last Name: </h4>
                    </div>
                    <div class="col-9">
                        <div class="form-control"><?php echo $user_lname; ?></div>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Email: </h4>
                    </div>
                    <div class="col-9">
                        <div class="form-control"><?php echo $user_email; ?></div>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">User Type: </h4>
                    </div>
                    <div class="col-9 form-group radio_buttons">
                        <div class="row">
                            <div class="col-3 radio">
                                <input type = "radio" name = "user_type" id="student" value="STUDENT" required>
                                <label for="student">Student</label>
                            </div>
                            <div class="col-3 radio">
                                <input  type = "radio" name = "user_type" id="realtor" value="REALTOR" required>
                                <label for="realtor">Realtor</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="submit_user" Value="Finish Registration!">
                    </div>
                </div>
            </div>
        </form> -->
        <form method="POST" action="contact-form.php">
            <textarea name="message"></textarea>
            <input type="submit">
        </form>
        <?php
            if($_POST["message"]) {
                mail("blakeshannon11@gmail.com", "Here is the subject line",
                $_POST["Realtor Code"]. "From: beshanno@iu.edu");
            }
        ?>


        <?php
        // ob_start();
        // I think there will have to be two INSERT INTO statements, one for user and one for realtor, can possibly use an IF statement regarding user_type (realtor & student)
            if(isset($_POST['submit_user'])){
                $user_type = $_POST['user_type'];
                $sql = "INSERT INTO user (oauth_uid, full_name, first_name, last_name, email, verifiedEmail, picture, user_type) VALUES ('$user_oauth','$user_full_name','$user_fname','$user_lname','$user_email','$user_verify','$user_picture','$user_type')";
                $result = mysqli_query($conn, $sql);
                $id = '';
                if ($result){
                    if ($user_type == "REALTOR"){
                        //setting realtor redirect
                        $_SESSION['profile_url'] = "realtor-profile.php"; 
                        //echo $_SESSION['profile_url']; 
                        echo "<script>window.location.href='create-realtor-profile.php';</script>";
                    }
                    else{
                        //setting student redirect
                        $_SESSION['profile_url'] = "student-profile.php";
                        echo "<script>window.location.href='home.php';</script>";
                    }       
                }
            }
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