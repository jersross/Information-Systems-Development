<?php
require_once "user_data.php";
require_once "config.php";
require_once "login-controller.php";
//ini_set('display_errors', 1);
//if(!isset($_SESSION['user_token'])){
//    header("login-user.php");
//}
// turning session into variables
$user_full_name = $_SESSION['user_full_name'];
$user_fname = $_SESSION['user_fname'];
$user_lname = $_SESSION['user_lname'];
$user_email = $_SESSION['user_email'];
$user_verify = $_SESSION['user_verify'];
$user_picture = $_SESSION['user_picture'];
$user_oauth = $_SESSION['user_token'];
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
        <a class = "btn btn" href= "map.php">Profile Creation</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites</a>
            <a class = "btn btn" href = "user_profile.php">Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "container-fluid container-profile">
        <div class = "form">
            <div class = "row justify-content-center">
                <div class><?php echo "<h1> Welcome ".$user_full_name."</h3>";?></div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-8 form-control mb-1"><h4 class="text-center">Finish Creating Your Profile</h4></div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-8 form-control mb-1"><h6>First name: <?php echo $user_fname;?></h6></div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-8 form-control mb-1"><h6>Last name: <?php echo $user_lname;?></h6></div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-8 form-control mb-1"><h6>Email: <?php echo $user_email;?></h6></div>
            </div>
            <form action= "" method = "POST" autocomplete = "">
                <div class="row justify-content-center">
                    <div class = "col-8 form-control">
                        <input type = "radio" id="man" name = "gender" value = "MAN">
                        <label for ="man">Man</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-8 form-control mb-1">
                        <input type = "radio" id="woman" name = "gender" value = "WOMAN" required>
                        <label for ="woman">Woman</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-8 form-control mb-1">
                        <input type = "radio" id="other" name = "gender" value = "OTHER">
                        <label for ="other">Other</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-8 form-control mb-1">
                        <input type = "radio" id="NA" name = "gender" value = "NA">
                        <label for ="NA">Prefer not to answer</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-8 form-control mb-1">
                        <input type = "radio" id="student" name = "user_type" value = "STUDENT" required>
                        <label for ="student">Student</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-8 form-control mb-1">
                        <input type = "radio" id="realtor" name = "user_type" value = "REALTOR">
                        <label for ="realtor">Realtor</label><br>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class = "col-6 form-control mb-1 justify content-center"> 
                        <input class="btn" type = "submit" name ="submit" value="Register now">
                    </div>
                </div>
            </form>
        </div>
    </div>
        <?php
            if(isset($_POST['submit'])){
                $user_gender = $_POST['gender'];
                $user_type = $_POST['user_type'];
                $id = '';
                $sql = "INSERT INTO user (oauth_uid, full_name, first_name, last_name, email, gender, verifiedEmail, picture, user_type) VALUES ('$user_oauth','$user_full_name','$user_fname','$user_lname','$user_email','$user_gender','$user_verify','$user_picture','$user_type')";
                $result = mysqli_query($conn, $sql);
                if ($result){
                    echo "Success"; 
                    header("Location: home.php");
                } else{
                    echo "User is not created";
                }
            }
        ?>
        
    





    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>