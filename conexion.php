<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nombre_de_tu_base";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>