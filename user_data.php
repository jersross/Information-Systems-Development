<?php
session_start();
session_regenerate_id(true);
$conn = mysqli_connect("db.luddy.indiana.edu","i494f22_team38","my+sql=i494f22_team38","i494f22_team38");
//check connection
if ($conn === false){
    die("ERROR: Could not connect. ". mysqli_connect_error());
}

//Notes for all!
//User Data will be used for database related operations (connect, insert and update)
//we still have to download and integrate Google API, which will be done at the end
//we also need to refresh on how to access classes vs functions, we primarily used functions
//-> last semester

//_contstruct () will connect to the MYSQL database
// checkUser() insert or update the user data based on the OAuth provider and ID. 
// checkUser will return the account data of a specif user as an array. 
// everyone should research / review these definitions to ensure the rest of the project goes smoothly. 

class User {
    private $dbHost = db.luddy.indiana.edu;
    private $dbUsername = i494f22_team38;
    private $dbPassword = my+sql=i494f22_team38;
    private $dbName = i494f22_team38;
    private $userTbl = users;
    
    fucntion checkUser($data = array()){
        if(!empty($data)){
            //this checks whether user exists in db
            $provider = $data['oauth_provider'];
            $uid = $data['oauth_uid'];
            $checkQuery = "SELECT * FROM user WHERE oauth_provider = '$provider' AND oauth_uid = '$uid'";
            $sql_check = mysqli_query($conn, $checkQuery);
            if (!array_key_exists('modified',$data)){
                $data['modified'] = date("Y-m-d H:i:s");
            }
            if(num_rows($sql_check) > 0){
                $valSet = '';
                $i = 0;
                foreach($data as $key => $val){
                    $pre =($i >0)?', ':'';
                    $valSet .= $pre.$key."='".mysqli_real_escape_string($conn, $val)."'";
                    $i++
                }
                $whereSql = " WHERE oauth_provider = '$provider' AND oauth_uid ='$uid'";
                //updating user data in db
                $query = "UPDATE user SET '$valSet'.'$whereSQL'";
                $update_query = mysqli_query($conn,$query);
            }else{
                //adding time created into the data array
                if(!array_key_exists('created',$data)){
                    $data['created'] = date("Y-m-d H:i:s");
                }
                //preparing column and value formatting
                $columns = $values = '';
                $i = 0;
                foreach($data as $key => $val){
                    $pre = ($i > 0)?', ':'';
                    $columns .= $pre.$key;
                    $values .= $pre."'".mysqli_real_escape_string($conn,$val)."'";
                    $i++;
                }
                // Getting user data from db
                $result = mysqli_query($conn, $checkQuery);
                $userData = $fetch_assoc($result);
            }
            //returning user data
            return !empty($userData)?$userData:false; 
        }
    }
    }
// I need to add include user library file, get user profile data from google, intitialize user class, get user profile info, insert or update user data to the databse,
// add storing user data in session, render user profile data
// dont need get login url or google login button, we maay need less than i have added so far. 
?>
