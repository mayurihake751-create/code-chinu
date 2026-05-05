<!DOCTYPE html>
<html>
<head>
    <title>PHP Array Display</title>
</head>
<body>

<?php
$fruits = array("Papaya","Apple","Banana","Mango","Orange");
//Display using loop
echo "Fruits List:<br><br>";
foreach ($fruits as $fruit) {
 echo $fruit . "<br>";
}
?>
</body>
</html>