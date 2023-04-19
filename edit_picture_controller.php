<?php
require_once "user_data.php";
require_once "config.php";
require_once "login_check.php"; 
//ini_set('display_errors', 1);
//$listing_id = $_GET['name'];
if (isset($_POST['delete_pictures'])){
    $listing_id = $_POST['listing_id'];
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
            <form action = "edit_picture_controller_backend.php" method = "POST" autocomplete = "">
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
                        <input class="form-control button" type = "submit" name="delete_picture" value="Delete these pictures">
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
<?php }
// if (isset($_POST['delete_picture'])){
//     // foreach($_POST['delete_images']['tmp_name'] as $key){
//     //     $image_file = $_POST['delete_images']['tmp_name'][$key]; 
//     //     $delete_sql = "DELETE FROM listing_image WHERE image_file = '$image_File'";
//     //     $img_query = mysqli_query($conn, $delete_sql); 
//     //     if(mysqli_num_rows($img_query)>0){
//     //         echo "Image: ".$image_file."has been deleted.";
//     //     }else{
//     //         echo "Image: ".$image_file."has not been deleted.";
//     //     }
    
//     // }
//     foreach($_POST['delete_images']['tmp_name'] as $key){
//         echo $key; 
//     }
//     $sql1 = "UPDATE image_file SET listing_image = '' WHERE image_file in ";
//     $sql1 .= "('".implode("','",array_values($_POST['delete_images']))."')";
//     mysqli_query($conn, $sql1);
// }




if (isset($_POST['edit_home'])){
    $listing_id = $_POST['listing_id'];
    $sql = "SELECT * from listing_image WHERE listingid = $listing_id";
    $image_query = mysqli_query($conn, $sql);
    $image_assoc = mysqli_fetch_assoc($image_query); 
    $home_image = $image_assoc['home_image'];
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
            <a class="btn btn" href="home.php"> Home </a>
            <a class = "btn btn" href= "map.php">Map </a>
            <a class = "btn active" href = "add_listing.php">Add a Listing!</a>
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
        <div class = "container-fluid mt-5">
            <div class ="row justify-content-center mt-4">
                <div class = "col-8 form">
                    <div class="heading"><h3 class="text-center">Edit Your Listing's Home Picture</h3></div>
                </div>
            </div>
            <form action = "edit_picture_controller_backend.php" method = "POST" autocomplete = "" enctype="multipart/form-data">
                <div class="row justify-content-center mt-3">
                    <div class = "col-5 form">
                        <input type="hidden" name = "listing_id" value="<?php echo $listing_id;?>">
                        <div class = "row  justify-content-center">
                            <div class="col-3 label">
                                <h4 class="listing_desc form-control text-center">Change Home Image</h4>
                            </div>
                            <div class="col-9 form-group">
                                <input class="form-control button" type = "file" name="home_image">
                            </div>
                        </div>
                        <div class = "row  justify-content-center">
                        <div class="col-9 form-group">
                            <input class="form-control button" type = "submit" name="edit_home_image" Value="Change Home Picture!">
                        </div>
                        <div class="col-9 form-group">
                            <input class="form-control button" type = "submit" name="nevermind" Value="Go back">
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

<?php
}
// if (isset($_POST['edit_home_image'])){
//     echo "post works";
//     $listing_id = $_POST['listing_id'];
//     $uploadFolder = 'uploads/';
//     //allowed  picture types
//     $extension = array('jpeg','jpg','png','pdf');
//     //setting home image
//     $home_img = basename($_FILES['home_image']['name']); 
//     $home_tmp = $_FILES['home_image']['tmp_name'];
//     $home_FilePath = $uploadFolder.$home_img;
//     $home_type = pathinfo($home_FilePath, PATHINFO_EXTENSION);
//     if (in_array($home_type, $extension)){
//         $move_home = move_uploaded_file($home_tmp, $home_FilePath);
//         //changing file permissions below
//         $change_permission1 = 'uploads/'.$home_img;
//         chmod($change_permission1, 0477);
//         $sql_home = "UPDATE listing_image SET home_image = '$home_img' WHERE listingid = '$listing_id'"; 
//         $home_query = mysqli_query($conn, $sql_home);
//         if ($home_query){
//             echo "image saved successfully";
//             echo '<scipt> alert ("listing images uploaded successfully!")</script>';
//             echo '<script>window.location.href="individual-listing.php?name='.$listing_id.'";</script>';
//         }
// }
// }
// if (isset($_POST['nevermind'])){
//     $listing_id = $_POST['listing_id'];
//     header("Location: individual-listing.php?name=".$listing_id);
// }
// }
if (isset($_POST['add_pictures'])){
    $listing_id = $_POST['listing_id'];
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
            <a class="btn btn" href="home.php"> Home </a>
            <a class = "btn btn" href= "map.php">Map </a>
            <a class = "btn active" href = "add_listing.php">Add a Listing!</a>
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
        <div class = "container-fluid mt-5">
            <div class ="row justify-content-center mt-4">
                <div class = "col-5  form">
                    <div class="heading"><h3 class="text-center">Add More Pictures To Your Listing!</h3></div>
                </div>
            </div>
            <div class="row justify-content-center mt-3">
                <div class = "col-5 form">
                    <form action = "edit_picture_controller_backend.php" method = "POST" autocomplete = "" enctype="multipart/form-data">
                        <input type="hidden" name = "listing_id" value="<?php echo $listing_id;?>">
                        <div class = "row  justify-content-center">
                            <div class="col-3 label">
                                <h4 class="listing_desc form-control text-center">Add Images</h4>
                            </div>
                            <div class="col-9 form-group">
                                <input class="form-control button" type = "file" multiple name="image[]">
                            </div>
                        </div>
                        <div class = "row  justify-content-center">
                        <div class="col-9 form-group">
                            <input class="form-control button" type = "submit" name="add_images" Value="Add Pictures!!">
                        </div>
                        <div class="col-9 form-group">
                            <input class="form-control button" type = "submit" name="nevermind" Value="Go Back">
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>

<?php
}
// if(isset($_POST['add_images'])){
//     $listing_id = $_POST['listing_id'];
//     $uploadFolder = 'uploads/';
//     $home_sql = "SELECT * from listing_image WHERE listindid = '$listing_id'";
//     $home_img_query = mysqli_query($conn, $home_sql);
//     if ($home_img_query){
//         $fetch_home = mysqli_fetch_assoc($home_img_query);
//         $home_img = $fetch_home['home_image'];
//     //allowed  picture types
//         $extension = array('jpeg','jpg','png','pdf');
//         foreach($_FILES['image']['tmp_name'] as $key => $value){
//             $imageName = basename($_FILES['image']['name'][$key]);
//             //echo $imageName;
//             $imageTmpName = $_FILES['image']['tmp_name'][$key];
//             $imgs_FilePath = $uploadFolder.$imageName;
//             $img_type = pathinfo($imgs_FilePath, PATHINFO_EXTENSION);
//             if (in_array($img_type, $extension)){
//                 $result = move_uploaded_file($imageTmpName, $imgs_FilePath);
//                 //echo "result not working";
//                 if ($result){
//                     echo "move_uploaded_file success";
//                     $sql = "INSERT INTO listing_image (listingid, home_image, image_file) VALUES ('$listing_id','$home_img','$imageName')";
//                     //changing permisions after database insert
//                     $change_permission = 'uploads/'.$imageName;
//                     chmod($change_permission, 0744);
//                     echo "chmod works ";
//                     $query = mysqli_query($conn, $sql);
//                     if ($query){
//                         echo "image saved successfully";
//                         echo '<scipt> alert ("listing images uploaded successfully!")</script>';
//                         echo '<script>window.location.href="realtor-profile.php";</script>';
//                     }else{
//                         echo "error in saving multiple images";
//                     }

//                 }
//             } else{
//                 echo "home image did not upload";
//             }
//     }
// }
// }
// if (isset($_POST['nevermind'])){
//     $listing_id = $_POST['listing_id'];
//     header("Location: individual-listing.php".$listing_id);
// }

// }
?>