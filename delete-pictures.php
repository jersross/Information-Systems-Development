<?php
require_once "user_data.php";
require_once "config.php";
require_once "login_check.php"; 
$listing_id = $_GET['name'];
$sql = "SELECT * from listing_image WHERE listingid='$listing_id'";
$image_query = mysqli_query($conn, $sql);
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
    <div class="container-fluid">
        <form action = "" method = "POST" autocomplete = "">
            <?php
            if (mysqli_num_rows($image_query) > 0 ){
                $i = 0; 
                while ($row = mysqli_fetch_assoc($image_query)){ 
                    $image = $row['image_file'];
                    $i += 1; 
                    ?>
                    <div class="row justify-content-center">
                        <div class = "col-sm-1">
                            <input type = "checkbox" id ="<?php echo $i;?>" name = "delete_images[]" value = "<?php echo $image;?>" />
                        </div>
                        <div class = "col-sm-3 form">
                            <h3><?php echo $row['image_file'];?></h4>
                            <img class = "img-fluid delete_image" src ="<?php echo 'uploads/'.$image;?>"/>
                        </div>
                    </div>
            <?php
                }
            ?>
            <div class="row justify-content-center">
                <div class = "col-sm-4">
                    <input class="form-control button" type = "submit" name="delete_pictures" value="Delete these pictures">
                </div> 
            </div>
            <?php
            }
        ?>
        </form>

    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>

<?php
if (isset($_POST['delete_picture'])){
    // foreach($_POST['delete_images']['tmp_name'] as $key){
    //     $image_file = $_POST['delete_images']['tmp_name'][$key]; 
    //     $delete_sql = "DELETE FROM listing_image WHERE image_file = '$image_File'";
    //     $img_query = mysqli_query($conn, $delete_sql); 
    //     if(mysqli_num_rows($img_query)>0){
    //         echo "Image: ".$image_file."has been deleted.";
    //     }else{
    //         echo "Image: ".$image_file."has not been deleted.";
    //     }
    
    // }
    foreach($_POST['delete_images']['tmp_name'] as $key){
        echo $key; 
    }
    $sql1 = "UPDATE image_file SET listing_image = '' WHERE image_file in ";
    $sql1 .= "('".implode("','",array_values($_POST['delete_images']))."')";
    mysqli_query($conn, $sql1);
}

?>