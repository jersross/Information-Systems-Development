<?php
session_start();
require "connection.php";
$email = "";
$fname = "";
$lname = "";
$errors = array();


//if new user button
if(isset($_POST['signup'])){
    $fname = mysqli_real_escape_string($con, $_POST['first_name']);
    $lname = mysqli_real_escape_string($con, $_POST['last_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
    if($password !== $cpassword){
        $errors['password'] = "The passwords do not match";
    }
    $email_check = "SELECT * FROM users WHERE email = '$email'";
    $resp_email = mysqli_query($con, $email_check); 
    if(mysqli_num_rows($resp_email) > 0 ){
        $errors['email'] = "The email that you entered is already being used!";
    }
    if(count($errors) === 0){
        $encode_pass = password_hash($password, PASSWORD_BCRYPT);
        $insert_data = "INSERT INTO users (fname, lname, email, password) VALUES ('$fname','$lname','$email','$encode_pass')";
        $sql_data = mysqli_query($con, $insert_data);
        if ($sql_data){
            echo "You have successfully created a new account"; 
            header ('location: login-user.php');
        }else{
            $errors["db-error"] = "Failed while inserting data into the database";
        }
    }
}

//if user clicks login button
if (isset($_POST['login'])){
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $check_email);
    if(mysqli_num_rows($result) > 0){
        $fetch = mysqli_fetch_assoc($result);
        $fetch_password = $fetch["password"];
        $fetch_id = $fetch["id"];
        if(password_verify($password, $fetch_password)){
            $_SESSION["email"] = $email;
            $_SESSION["password"] = $password;
            $_SESSION["userid"] = $fetch_id;
            $_SESSION['first_name'] = $fetch['fname'];
            $_SESSION['last_name'] = $fetch['lname'];
            if (isset ($_SESSION["userid"])){
                header("Location: private.php");}
        }else {
            $errors['email'] = "Incorrect email or password!";
        }   
    }else{
        $errors['email'] = "It looks like you're not a member yet! Click on the registration link to sign up";
    }
}

?>