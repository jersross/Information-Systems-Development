<?php
require_once "user_data.php";
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "css/styles.css"> 
    <link rel="stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>B-Town Student Housing Map</title>
    <script src='assets/js/jquery-1.10.1.min.js'></script>       
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCtIsTS_BPi0sYEK5FqS-1pgN7oL99ZPSU&callback=myMap"></script>
	<script>
		
    var marker;
      function initialize() {
		  
		var infoWindow = new google.maps.InfoWindow;
		
		var mapOptions = {
          mapTypeId: google.maps.MapTypeId.ROADMAP
        } 
		
		var map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
              
		var bounds = new google.maps.LatLngBounds();

		<?php
            $query = mysqli_query($conn,"select * from listing");
			while ($data = mysqli_fetch_array($query)){
                if (!empty($data['lat']) AND !empty($data['lon'])){
                    $listing_id = $data['id'];
                    global $listing_id;
                    $realtor_id = $data['realtorid'];
                    $name = $data['listingname'];
                    $price = $data['price'];
                    $bedrooms = $data['bedrooms'];
                    $bathrooms = $data['bathrooms'];
                    $squareft = $data['squareft'];
                    $description = $data['description'];
                    $address1 = $data['address1'];
                    $address2 = $data['address2'];
                    $state = $data['state'];
                    $city = $data['city'];
                    $zip = $data['zip'];
                    $type = $data['listingtype'];
                    $lat = $data['lat'];
                    $lon = $data['lon'];
                    $sql_images = "SELECT * FROM listing_image WHERE listingid = '$listing_id'";
                    $img_result = mysqli_query($conn, $sql_images);
                    if (mysqli_num_rows($img_result)>0){
                        $fetch_img = mysqli_fetch_assoc($img_result);
                        $home_picture = $fetch_img["home_image"];
                    }
                    $upload = "uploads/$home_picture";
                    $image_style="height:200px; width:auto; justify-content:center;";
                    //$url = $data['url'];
                    $listing_id = $data['id'];
                    $url = "individual-listing.php?name=".$listing_id;
                    //$url = "<a>".$listing_url."</a>";
                    $background = "background-color:#990000; text-align:center;";
                    $textcolor = "color:#EEEDEB; margin-left:5px;";

                    $listing_query = mysqli_query($conn, "SELECT * FROM listing where id='$listing_id'");
                    if (mysqli_num_rows($listing_query)>0 ){
                        while($row = mysqli_fetch_assoc($listing_query)){
                            $realtor_id = $row['realtorid'];
                            $realtor = "SELECT * FROM user WHERE id='$realtor_id'";
                            $realtor_query = mysqli_query($conn, $realtor);
                            while ($realtor_row = mysqli_fetch_assoc($realtor_query)){
                                $realtor_email = $realtor_row['email'];
                                if ($realtor_email !== 'btownstudenthousing@gmail.com'){
                                    echo ("addMarker($lat, $lon, '<div style=$background><img style=$image_style src=$upload><br><b style=$textcolor>$name</b><br><b style=$textcolor>$address1, $address2</b><br><b style=$textcolor>$city, $state, $zip</b><br><b style=$textcolor>$$price/month</b><br><b style=$textcolor>$squareft sq. ft.</b><br><b style=$textcolor>$bedrooms Bed</b><br><b style=$textcolor>$bathrooms Bath</b><br><b style=$textcolor>$type</b><br><b style=$textcolor><a href=$url>Click here to view listing</a></b></div>', 'blue');\n");
                                } else {
                                    echo ("addMarker($lat, $lon, '<div style=$background><img style=$image_style src=$upload><br><b style=$textcolor>$name</b><br><b style=$textcolor>$address1, $address2</b><br><b style=$textcolor>$city, $state, $zip</b><br><b style=$textcolor>$$price/month</b><br><b style=$textcolor>$squareft sq. ft.</b><br><b style=$textcolor>$bedrooms Bed</b><br><b style=$textcolor>$bathrooms Bath</b><br><b style=$textcolor>$type</b><br><b style=$textcolor><a href=$url>Click here to view listing</a></b></div>', 'red');\n");                        
                                }
                            }
                        }
                    }
                }
            }
        ?>
		  
		function addMarker(lat, lng, info, color) {
            let url = "http://maps.google.com/mapfiles/ms/icons/";
            url += color +"-dot.png";
			var location = new google.maps.LatLng(lat, lng);
			bounds.extend(location);
			var marker = new google.maps.Marker({
				map: map,
                position: location,
                icon:{
                    url:url
                }
                // php
                //     $listing_query = mysqli_query($conn, "SELECT * FROM listing where id='$listing_id'");
                //     if (mysqli_num_rows($listing_query)>0 ){
                //         while($row = mysqli_fetch_assoc($listing_query)){
                //             $realtor_id = $row['realtorid'];
                //             $realtor = "SELECT * FROM user WHERE id='$realtor_id'";
                //             $realtor_query = mysqli_query($conn, $realtor);
                //             while ($realtor_row = mysqli_fetch_assoc($realtor_query)){
                //                 $realtor_email = $realtor_row['email'];
                //                 if ($realtor_email !== 'btownstudenthousing@gmail.com'){

                //                     icon:'http://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                //                 php // } else { 
                //                     icon:'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
                //                 php // } 
                //             php // } 
                //         php // } 
                //     php // } 
			});       
			map.fitBounds(bounds);
			bindInfoWindow(marker, map, infoWindow, info);
		 }
		
        function bindInfoWindow(marker, map, infoWindow, html) {
          google.maps.event.addListener(marker, 'click', function() {
            infoWindow.setContent(html);
            infoWindow.open(map, marker);
          });
        }
    }
      google.maps.event.addDomListener(window, 'load', initialize);
    

        

	</script>
</head>
<body onload="initialize()" class= "body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn active" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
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
    <div id="map-canvas" style="width: 1440px; height: 750px;"></div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>