<!DOCTYPE html>
<html>
<head>
    <title>PHP POST Form</title>
</head>
<body>
<form method="POST"action="">
 Name: <input type="text" name="name"><br><br>
 age: <input type="number" name="age"><br><br>
 <input type="submit" value="submit"><br><br>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = $_POST['name'];
$age = $_POST['age'];
 
echo"Name: " . $name . "<br>";
echo"age: " . $age;
}

?>
</body>
</html>