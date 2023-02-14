<?php
require_once "config.php"; 
function getOAuthCredentialsFile(){
    $oauth_creds = "client_secret.json";
    if (file_exists($oauth_creds)){
        return $oauth_creds;
    } 
    return false;
}

?>