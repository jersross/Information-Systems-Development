<?php
require_once "user_data.php";
require_once "config.php";
require_once "login_check.php";

$sql="SELECT * FROM user WHERE email = '$user_email'";
            $result=mysqli_query($conn,$sql);
            if ($result){
                $assoc_user = mysqli_fetch_assoc($result);
                $userid = $assoc_user['id'];
                $userimage = $assoc_user['picture'];
                $sql2 = "SELECT * FROM realtor WHERE userid = '$userid'";
                $result2 = mysqli_query($conn, $sql2); 
                $assoc_realtor = mysqli_fetch_assoc($result2);
                $r_company = $assoc_realtor['company'];
                $r_address = $assoc_realtor['p_address'];
                $r_address2 = $assoc_realtor['s_address'];
                $r_city = $assoc_realtor['city'];
                $r_state = $assoc_realtor['state'];
                $r_zip = $assoc_realtor['zip'];
                $r_phone = $assoc_realtor['phone'];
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
<body class="body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
        <a class="btn active" href="edit-realtor.php"> Edit Profile </a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Login</a>
            <a class = "btn btn" href = "register-user.php">Register Here!</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "container-fluid mt-5">
        <div class = "row justify-content-center mt-4">
            <div class = "col-8 form">
                <div class= "heading"><h3 class="text-center">Edit Your Realtor Profile!</h3></div>
            </div>
        </div>
        <form action ="edit_realtor_controller.php" method = "POST" autocomplete="" enctype="multipart/form-data">
            <input type="hidden" name ="realtor_id" value="<?php echo $userid;?>">
            <div class="container form justify-content-center mt-4">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Primary Street Address Address: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_primary" placeholder = "Enter your primary street address here" value="<?php echo $r_address; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Secondary Street Address Address: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_secondary" placeholder = "Enter your secondary street address here" value="<?php echo $r_address2; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">City: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_city" placeholder = "Enter the name of city that your company is located in" value="<?php echo $r_city; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">State: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_state" placeholder = "Enter the name of the state here" value="<?php echo $r_state; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Zip: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "number" name = "realtor_zip" placeholder = "Enter the name of your zip here" value="<?php echo $r_zip; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Phone: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "number" name = "realtor_phone" min ="1000000000" max ="10000000000" placeholder = "Enter your phone number here. ex) 0001112233" value="<?php echo $r_phone; ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Company: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type = "text" name = "realtor_company" placeholder = "Enter your company here" value="<?php echo $r_company; ?>" required>
                    </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="edit_realtor" Value="Finish Editing Profile">
                    </div>
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="delete_realtor" Value="Delete Profile">
                    </div>
                </div>
            </div>
        </form>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
