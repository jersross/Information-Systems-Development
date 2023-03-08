<?php
require_once "user_data.php";
require_once "config.php";
if (isset($_POST['delete_listing'])){
    $listing_id = $_POST['listing_id'];
    $delete_sql = "DELETE FROM listing_image WHERE listingid='$listing_id'";
    $img_query = mysqli_query($conn, $delete_sql); 
    $sql = "DELETE FROM listing WHERE id='$listing_id'";
    $delete_result = mysqli_query($conn, $sql);
    if ($delete_result){
        echo "This listing has been deleted";
        header("Location: realtor-profile.php"); 
    }
}else{
    $listing_id = $_POST['listing_id'];
    header("Location: individual-listing.php?name=".$listing_id); 
}
?>