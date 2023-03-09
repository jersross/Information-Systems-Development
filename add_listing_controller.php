<?php
ini_set('display_errors', 1);
require_once 'user_data.php';
require_once "config.php";
if(isset($_POST['submit_listing'])){
    //first pull user from db
    //header("Location: home.php");
    //grabbing id from user table:
    $user_email = $_SESSION['user_email'];
    $sql_grab = "SELECT * FROM user WHERE email = '$user_email'";
    $sql_query = mysqli_query($conn, $sql_grab);
    if($sql_query){
        $assoc = mysqli_fetch_assoc($sql_query);
        $userid = $assoc['id'];
        //$userid= $assoc['id'];
        //echo $user_email;
        //echo $userid['id'];
    }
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
    if (!empty($_POST['latitude']) AND !empty($_POST['longitude'])){
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $sql1 = "INSERT INTO listing (realtorid, listingname, price, bedrooms, bathrooms, squareft, description, address1, address2, state, city, zip, lat, lon, listingtype) VALUES ('$userid','$listing_name', '$listing_price','$listing_beds','$listing_baths', '$listing_sqft','$listing_description','$listing_address1','$listing_address2','$listing_state','$listing_city','$listing_zip','$latitude','$longitude','$listing_type')";
    }else{
        $sql1 = "INSERT INTO listing (realtorid, listingname, price, bedrooms, bathrooms, squareft, description, address1, address2, state, city, zip, listingtype) VALUES ('$userid','$listing_name', '$listing_price','$listing_beds','$listing_baths', '$listing_sqft','$listing_description','$listing_address1','$listing_address2','$listing_state','$listing_city','$listing_zip','$listing_type')";
    }
    
    //echo $listing_type ;
    $result1 = mysqli_query($conn, $sql1);
    if ($result1){
        //echo "result1 works";
        $select_listing = "SELECT * FROM listing WHERE id=(SELECT max(id) FROM listing) and realtorid = '$userid'";
        $result2 = mysqli_query($conn, $select_listing); 
        if(mysqli_num_rows($result2)){
            //echo "result 2 works";
            $fetch_listingid = mysqli_fetch_assoc($result2);
            $listing_id = $fetch_listingid['id'];
            $listing_url = "individual-listing.php?name=".$listing_id; 
            //$add_url = "UPDATE listing SET url='$listing_url' WHERE id='$listing_id'";
            //$url_query = mysqli_query($conn, $add_url);
            //echo $listing_id;
            $uploadFolder = 'uploads/';
            //allowed  picture types
            $extension = array('jpeg','jpg','png','pdf');
            //setting home image
            $home_img = basename($_FILES['home_image']['name']); 
            $home_tmp = $_FILES['home_image']['tmp_name'];
            $home_FilePath = $uploadFolder.$home_img;
            $home_type = pathinfo($home_FilePath, PATHINFO_EXTENSION);
            if (in_array($home_type, $extension)){
                $move_home = move_uploaded_file($home_tmp, $home_FilePath);
                //changing file permissions below
                $change_permission1 = 'uploads/'.$home_img;
                chmod($change_permission1, 0477);
                //echo "home image uploaded";
                foreach($_FILES['image']['tmp_name'] as $key => $value){
                    $imageName = basename($_FILES['image']['name'][$key]);
                    //echo $imageName;
                    $imageTmpName = $_FILES['image']['tmp_name'][$key];
                    $imgs_FilePath = $uploadFolder.$imageName;
                    $result = move_uploaded_file($imageTmpName, $imgs_FilePath);
                    //echo "result not working";
                    if ($result){
                        echo "move_uploaded_file success";
                        $sql = "INSERT INTO listing_image (listingid, home_image, image_file) VALUES ('$listing_id','$home_img','$imageName')";
                        //changing permisions after database insert
                        $change_permission = 'uploads/'.$imageName;
                        chmod($change_permission, 0744);
                        echo "chmod works ";
                        $query = mysqli_query($conn, $sql);
                        if ($query){
                            echo "image saved successfully";
                            echo '<scipt> alert ("listing images uploaded successfully!")</script>';
                            echo '<script>window.location.href="realtor-profile.php";</script>';
                        }else{
                            echo "error in saving multiple images";
                        }
    
                    }
                }
            } else{
                echo "home image did not upload";
            }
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
            //             echo "error in saving images";
            //         }

            //     }
            // }
        }
        
        //save to db
        // $sql = "INSERT INTO listing_image (listingid, image_file) VALUES ('$listing_id','$imageName')";
        // $query = mysqli_query($conn, $sql); 
        // if ($query){
        //     echo "image saved successfully";
        // }else{
        //     echo "error in saving images";
        //     //die();
        // }
        // if ($result){
        //     echo '<scipt> alert ("listing images uploaded successfully!")</script>';
        //     echo '<script>window.location.href="realtor-profile.php";</script>';
        // }
    }
    // $uploadFolder = 'uploads/';
    // foreach($_FILES['images']['temp_name'] as $key =>$image){
    //     $imageTmpName = $_FILES['images']['temp_name'][$key];
    //     $imageName = $_FILES['images']['name'][$key];
    //     $result = move_uploade_file($imageTmpName, $uploadFolder.$imageName);
    // }
    // //save to db
    // $sql = "INSERT INTO listing_image (image_file) AS ('$imageName')";
    // $query = mysqli_query($conn, $sql); 
    // if ($query){
    //     echo "image saved successfully";
    // }else{
    //     echo "error in saving images";
    //     die();
    // }
    // if ($result){
    //     echo '<scipt> alert ("listing images uploaded successfully!")</script>';
    //     echo '<script>window.location.href="realtor-profile.php";</script>';
    // }

}
?>