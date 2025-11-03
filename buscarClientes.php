<?php
require './ClassCliente.php';
require 'vendor/autoload.php';


// Variables
$servername = "localhost";
$username = "php";
$password = "1234";
$dbname = "pruebas";
$busqueda = $_POST["ftext"];
$tipoBusqueda = $_POST["opcion"];


// Establecer conexión con la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

echo "Vamos a buscar...";

// Verificar la conexión
if ($conn->connect_error) {
  die("Error de conexión: ".$conn->connect_error);
}


$buscador = new Cliente("prueba","1","1","1","1");



if ($buscador->buscar($busqueda,$tipoBusqueda,$conn) == 0) {
    echo "<p>Es una pena, pero no hemos encontrado ningún Cliente con tu búsqueda</p>";
}

$conn->close();



?>