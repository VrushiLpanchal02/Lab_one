<?php
require_once "car.php";
require_once "connect.php";

// Create a new Car object
$myCar = new Car("Toyota", "Corolla", 2022);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab One</title>
</head>
<body>

<h1>Lab One - PHP & Database</h1>

<p><?php echo $myCar->getCarInfo(); ?></p>

<!--
Reflection:
I found creating the Car class and using objects in PHP fairly easy
because it followed basic programming concepts. The more challenging
part was setting up the PDO database connection and properly handling
errors using try/catch blocks.
-->

</body>
</html>
