<?php
require_once "config.php";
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
    $sql1 = "UPDATE listing_image SET image_file = '' WHERE image_file in ";
    $sql1 .= "('".implode("','",array_values($_POST['delete_images']))."')";
    mysqli_query($conn, $sql1);
}
if (isset($_POST['edit_home_image'])){
    echo "post works";
    $listing_id = $_POST['listing_id'];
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
        $sql_home = "UPDATE listing_image SET home_image = '$home_img' WHERE listingid = '$listing_id'"; 
        $home_query = mysqli_query($conn, $sql_home);
        if ($home_query){
            echo "image saved successfully";
            echo '<scipt> alert ("listing images uploaded successfully!")</script>';
            echo '<script>window.location.href="individual-listing.php?name='.$listing_id.'";</script>';
        } else {
            echo "This image type is not allowed"; 
            header ("Location: individual-listing.php?name=".$listing_id);
        }
    } else{
        echo "This image type is not allowed"; 
        header ("Location: individual-listing.php?name=".$listing_id);
    }
}
if (isset($_POST['nevermind'])){
    $listing_id = $_POST['listing_id'];
    header("Location: individual-listing.php?name=".$listing_id);
}


if(isset($_POST['add_images'])){
    $listing_id = $_POST['listing_id'];
    $uploadFolder = 'uploads/';
    $home_sql = "SELECT * from listing_image WHERE listingid = '$listing_id'";
    $home_img_query = mysqli_query($conn, $home_sql);
    if ($home_img_query){
        $fetch_home = mysqli_fetch_assoc($home_img_query);
        $home_img = $fetch_home['home_image'];
    //allowed  picture types
        $extension = array('jpeg','jpg','png','pdf');
        foreach($_FILES['image']['tmp_name'] as $key => $value){
            $imageName = basename($_FILES['image']['name'][$key]);
            //echo $imageName;
            $imageTmpName = $_FILES['image']['tmp_name'][$key];
            $imgs_FilePath = $uploadFolder.$imageName;
            $img_type = pathinfo($imgs_FilePath, PATHINFO_EXTENSION);
            if (in_array($img_type, $extension)){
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
                        header ("Location: individual-listing.php?name=".$listing_id);
                    }
                }
            } else{
                echo "Image type not allowed";
                header ("Location: individual-listing.php?name=".$listing_id);
            }
    }
}
}
if (isset($_POST['nevermind'])){
    $listing_id = $_POST['listing_id'];
    header("Location: individual-listing.php".$listing_id);
}

?>