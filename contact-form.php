<?php
require_once "user_data.php"; /* Don't need to double check this file */
require_once "config.php";
require_once "login-controller.php";
$user_fname = $_SESSION['user_fname'];
$user_profile = $_SESSION['profile_url'];
$listing_id = $_GET['name'];
$sql = "SELECT * FROM listing WHERE id = '$listing_id'";
$result = mysqli_query($conn,$sql);
if ($result){
    $fetch = mysqli_fetch_assoc($result);
    $realtor_id = $fetch['realtorid'];
    $listing_name = $fetch['listingname'];
    $listing_price = $fetch['price'];
    $listing_bedrooms = $fetch['bedrooms'];
    $listing_bathrooms = $fetch['bathrooms'];
    $listing_squareft = $fetch['squareft'];
    $listing_description = $fetch['description'];
    $listing_address1 = $fetch['address1'];
    $listing_address2 = $fetch['address2'];
    $listing_state = $fetch['state'];
    $listing_city = $fetch['city'];
    $listing_zip = $fetch['zip'];
    $listing_type = $fetch['listingtype'];
    $sql_realtor_email = "SELECT * FROM user WHERE id = $realtor_id";
    $email_query = mysqli_query($conn,$sql_realtor_email);
        if($email_query){
            $email_fetch = mysqli_fetch_assoc($email_query);
            $realtor_email = $email_fetch['email'];
        }
}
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
        <a class = "btn btn" href= "home.php">Home</a>
        <a class = "btn btn" href= "map.php">Map</a>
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
                <div class= "heading"><h3 class="text-center">Contact a Realtor!</h3></div>
            </div>
        </div>
        <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center mt-4">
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
                        <h4 class="listing_desc form-control text-center">Realtor email: </h4>
                    </div>
                    <div class="col-9">
                        <!-- Realtor email should autofill from the listing page -->
                        <div class="form-control"><?php echo $realtor_email; ?></div>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Message: </h4>
                    </div>
                    <div class="col-9">
                        <!-- Message should be an automated prompt -->
                        <input class="form-control" type = "text" name = "contact_message" value = "Hi, I'm interested in this property.">
                     </div>
                </div>
                <div class = "row justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" name="submit_email" Value="Send Email">
                    </div>
                </div>
            </div>
        </form>
        <?php     
            if(isset($_POST['submit_email'])) {
                $form_email = $_POST['realtor_email'];
                $form_message = $_POST['contact_message'];
                $subject = 'Student wants to contact you!';
                $student_subject = 'Email to realtor confirmed';
                $student_message = 'Your email to the realtor was sent!';
                // email header
                $header = "From:" . $user_email;
                // email needs to send to both student and realtor
              mail($realtor_email, $subject, $form_message, $header);
              mail($user_email, $student_subject, $student_message, $header);
              header("Location:<a href=individual-listing.php?name=<?php echo $listing_id;?>");
            }
        ?>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>