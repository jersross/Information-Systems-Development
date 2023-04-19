<?php
ini_set('display_errors', 1);
require_once 'user_data.php';
require_once "config.php";
require_once "login_check.php";
//require_once "edit-listing.php";
if(isset($_POST['edit_listing'])){
    //first pull user from db
    //header("Location: home.php");
    //grabbing id from user table:
    // $user_email = $_SESSION['user_email'];
    // //$sql_grab = "SELECT * FROM user WHERE email = '$user_email'";
    // //$sql_query = mysqli_query($conn, $sql_grab);
    // if($sql_query){
    //     $assoc = mysqli_fetch_assoc($sql_query);
    //     $userid = $assoc['id'];
    //     //$userid= $assoc['id'];
    //     //echo $user_email;
    //     //echo $userid['id'];
    // }
    $listing_id = $_POST['listing_id'];
    $listing_name = $_POST['listing_name'];
    $listing_price = $_POST['listing_price'];
    //echo $listing_name; 
    $listing_beds = $_POST['listing_beds'];
    //echo $listing_beds;
    $listing_baths = $_POST['listing_baths'];
    //echo $listing_baths ;
    $listing_sqft = $_POST['listing_sqft'];
    //echo $listing_sqft;
    $listing_description = "<pre>".$_POST['listing_description']."</pre>";
    //echo $listing_description;
    $listing_type = $_POST['listing_type'];
    $listing_state = "Indiana";
    $listing_city = "Bloomington";
    $listing_zip = $_POST['zip'];
    $listing_address1 = $_POST['address1'];
    $listing_address2 = $_POST['address2'];
    //echo $listing_type ;
    //add initial sql here
    $update_listing = "UPDATE listing SET listingname='$listing_name', price='$listing_price',bedrooms='$listing_beds', bathrooms='$listing_baths', squareft = '$listing_sqft', description = '$listing_description', address1='$listing_address1', address2='$listing_address2', zip='$listing_zip', listingtype='$listing_type' WHERE id='$listing_id'"; 
    $result1 = mysqli_query($conn, $update_listing);
    //add alter home_image sql below
    if ($result1){
        echo '<script> alert ("listing updated successfully!")</script>';
        echo '<script>window.location.href="individual-listing.php?name='.$listing_id.'";</script>';
        // $uploadFolder = 'uploads/';
        // //allowed  picture types
        // $extension = array('jpeg','jpg','png','pdf');
        // //setting home image
        // $home_img = basename($_FILES['home_image']['name']); 
        // $home_tmp = $_FILES['home_image']['tmp_name'];
        // $home_FilePath = $uploadFolder.$home_img;
        // $home_type = pathinfo($home_FilePath, PATHINFO_EXTENSION);
        // if (in_array($home_type, $extension)){
        //     $move_home = move_uploaded_file($home_tmp, $home_FilePath);
        //     $update_home_picture = "UPDATE listing_image SET home_image='$home_img' WHERE listingid = '$listing_id'";
        //     $query_pic = mysqli_query($conn, $update_home_picture);
        //     if ($query_pic){
        //         echo '<script> alert ("listing updated successfully!")</script>';
        //         echo '<script>window.location.href="individual-listing.php?name='.$listing_id.'";</script>';
        //     }
                //echo "home image uploaded";
                // foreach($_FILES['image']['tmp_name'] as $key => $value){
                //     $imageName = basename($_FILES['image']['name'][$key]);
                //     //echo $imageName;
                //     $imageTmpName = $_FILES['image']['tmp_name'][$key];
                //     $imgs_FilePath = $uploadFolder.$imageName;
                //     $result = move_uploaded_file($imageTmpName, $imgs_FilePath);
                //     //echo "result not working";
                //     if ($result){
                //         //echo "move_uploaded_file success";
                //         $sql = "INSERT INTO listing_image (listingid, home_image, image_file) VALUES ('$listing_id','$home_img','$imageName')";
                //         //echo "move uploaded file into db";
                //         $query = mysqli_query($conn, $sql);
                //         if ($query){
                //             echo "image saved successfully";
                //             echo '<scipt> alert ("listing images uploaded successfully!")</script>';
                //             echo '<script>window.location.href="realtor-profile.php";</script>';
                //         }else{
                //             echo "error in saving multiple images";
                //         }
    
                //     }
                // }

        } else{
            echo "home image did not upload";
        }
        }
if (isset($_POST['delete_listing'])){ 
    $listing_id = $_POST['listing_id'];
    $listing_name = $_POST['listing_name'];
    $listing_price = $_POST['listing_price'];
    //echo $listing_name; 
    $listing_beds = $_POST['listing_beds'];
    //echo $listing_beds;
    $listing_baths = $_POST['listing_baths'];
    //echo $listing_baths ;
    $listing_sqft = $_POST['listing_sqft'];
    //echo $listing_sqft;
    $listing_description = "<pre>".$_POST['listing_description']."</pre>";
    //echo $listing_description;
    $listing_type = $_POST['listing_type'];
    $listing_state = "Indiana";
    $listing_city = "Bloomington";
    $listing_zip = $_POST['zip'];
    $listing_address1 = $_POST['address1'];
    $listing_address2 = $_POST['address2'];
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
            <form action = "delete_listing_controller.php" method="POST" autocomplete = "">
                <input type="hidden" name = "listing_id" value="<?php echo $listing_id;?>">
                <div class = "row justify-content-center mt-4">
                    <div class = "col-9 form">
                        <input class="form-control button" type = "submit" name="delete_listing" value="Delete this listing">
                    </div>
                    <div class = "col-9 form">
                        <input class="form-control button" type = "submit" name="dont_delete" value="Go Back">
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

if (isset($_POST['go_back'])){
    $listing_id = $_POST['listing_id'];
    header("Location: individual-listing.php?name=".$listing_id);
}
?>