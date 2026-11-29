<?php
$host="localhost";
$user="root";
$password="";
$db="academia";

$con=mysqli_connect($host,$user,$password,$db);

if(!$con){
    die("Error de conexión: ".mysqli_connect_error());
}

$nombres = $_POST['nombres'] ?? '';
$direction = $_POST['direction'] ?? '';
$correo = $_POST['correo'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';

$sql = "INSERT INTO datos (nombres, direction, correo, comentarios)
VALUES ('$nombres', '$direction', '$correo', '$comentarios')";

$ejecutar = mysqli_query($con,$sql);

if(!$ejecutar){
    die("Error al insertar: ".mysqli_error($con));
}else{
    echo "Datos enviados correctamente";
}
?>