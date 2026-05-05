<!DOCTYPE html>
<html>
<head>
    <title>PHP String Manipulation</title>
</head>
<body>

<?php
$string = "Hello World";
echo"original string:" . $string . "<br>";
// Length
echo "Length:" . strlen($string) . "<br>";
// Reverse
echo "Reversed:" . strrev($string) . "<br>";
//Substring
echo "Substring(0-5):" . substr($string, 0, 5);
?>


</body>
</html>