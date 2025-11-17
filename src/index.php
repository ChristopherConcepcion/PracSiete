<?php
$servername = "db";   // nombre del servicio MySQL en docker-compose
$username = "root";
$password = "example";
$database = "testdb";

$conn = new mysqli($servername, $username, $password, $database);

echo "<h1>Hola mundo desde PHP con Docker!</h1>";

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
} else {
    echo "<p>Conexión a MySQL exitosa!</p>";
}
?>
