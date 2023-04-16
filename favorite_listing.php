<?php

// Start a session

// Get the item ID from the URL
$listingid = $_GET['listingid'];

// Insert the favorite into the database
$userid = $_SESSION['userid'];
$sql = "INSERT INTO favorite_listings (userid, listingid) VALUES ('$userid', '$listingid')";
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