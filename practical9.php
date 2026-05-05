<!DOCTYPE html>
<html>
<head>
    <title>Display Date and Time</title>
</head>
<body>

<?php
echo"Welcome <br>";
date_default_timezone_set("Asia/Kolkata"); // Set timezone
echo "Current Date and Time: " . date("d-m-y h:i:s");
?>
</body>
</html>