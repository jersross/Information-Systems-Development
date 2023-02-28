<?php
require_once "user_data.php";
require_once "config.php";
$listing_id = $_GET['name'];
$sql = "SELECT * FROM listing WHERE id = '$listing_id'";
$result = mysqli_query($conn, $sql);
//setting listing variables
if ($result){
    $fetch = mysqli_fetch_assoc($result);
    $realtor_id = $fetch['realtorid'];
    $listing_name = $fetch['listingname'];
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
        <a class = "btn btn" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
        <a class = "btn" href = "off-campus.php">Off-Campus Listings</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "row justify-content-center mt-4">
        <div class="col-8 form">
            <div class="heading"><h3 class="text-center">Are you sure you want to delete <?php echo $listing_name ?>?</h3></div>
        </div>
    </div>
    <div class="container-fluid">
        <form action = "" method="POST" autocomplete = "">
            <div class="container form justify-content-center mt-4">
                <div class = "row justify-content-center">
                    <div class = "col-9">
                        <input class="form control-button" type = "submit" name="delete_listing" value="Delete this listing">
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
<?php
if (isset($_POST['delete_listing']))
    $sql = "DELETE FROM listing WHERE id='$listing_id'";
    $delete_result = mysqli_query($conn, $sql);
    if ($delete_result){
        echo "This listing has been deleted";
        //header("Location: realtor-profile.php?name=$realtor_id"); 
    }
?>