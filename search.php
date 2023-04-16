<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>
<body>
    <h1>Thank You</h1>
    <p>Here is the information you have submitted:</p>
    <ol>
        <li><em>Name:</em> <?php echo $_POST["bedroom"]?></li>
        <li><em>Email:</em> <?php echo $_POST["bathroom"]?></li>
        <li><em>Subject:</em> <?php echo $_POST["type"]?></li>
        <li><em>Message:</em> <?php echo $_POST["location"]?></li>
		<li><em>Message:</em> <?php echo $_POST["max_rent"]?></li>

    </ol>
</body>
</html>