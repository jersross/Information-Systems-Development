<?php
ini_set('display_errors', 1);
require_once 'user_data.php';
require_once "config.php";

if(isset($_POST['edit_realtor'])){
    $userid = $_POST['realtor_id'];
    $r_company = $_POST['realtor_company'];
    $r_address = $_POST['realtor_primary'];
    $r_address2 = $_POST['realtor_secondary'];
    $r_city = $_POST['realtor_city'];
    $r_state = $_POST['realtor_state'];
    $r_zip = $_POST['realtor_zip'];
    $r_phone = $_POST['realtor_phone'];
    $update_realtor ="UPDATE realtor SET p_address='$r_address', s_address='$r_address2', city='$r_city', state='$r_state', zip='$r_zip', phone='$r_phone', company='$r_company' WHERE userid='$userid'";
    $result=mysqli_query($conn, $update_realtor);
    echo "Your profile has been edited";
    header("Location:realtor-profile.php");
}

if(isset($_POST['delete_realtor'])){
    $userid = $_POST['realtor_id'];
    $sql = "DELETE FROM listing-images WHERE realtorid='$userid'";
    $delete_profile = mysqli_query($conn, $sql);
    $sql2 = "DELETE FROM listing WHERE realtorid='$userid'";
    $delete_profile2 = mysqli_query($conn, $sql2);
    $sql3 = "DELETE FROM realtor WHERE userid='$userid'";
    $delete_profile3 = mysqli_query($conn, $sql3);
    $sql4 = "DELETE FROM user WHERE id='$userid'";
    $delete_profile4 = mysqli_query($conn, $sql4);
    if ($delete_profile4){
        echo "This profile has been deleted";
        header("Location: logout-user.php"); 
    }
}
?>