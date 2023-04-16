<?php

// Start a session
session_start();

// Connect to the database
$db = new mysqli('localhost', 'username', 'password', 'database_name');

// Check for errors
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to add favorites.";
    exit;
}

// Get the item ID from the URL
$item_id = $_GET['item_id'];

// Insert the favorite into the database
$user_id = $_SESSION['user_id'];
$sql = "INSERT INTO favorite_listings (user_id, item_id) VALUES ('$user_id', '$item_id')";
$result = $db->query($sql);

// Check for errors
if (!$result) {
    echo "Error adding favorite: " . $db->error;
    exit;
}

// Redirect to the favorites page
header('Location: favorites.php');
exit;

?>