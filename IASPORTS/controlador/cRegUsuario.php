<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("../modelo/iasports.php");

$bd = new iasports();

$nombre        = trim($_POST['nombre']);
$usuario       = trim($_POST['usuario']);
$correo        = trim($_POST['correo']);
$password_plain = $_POST['password'];
$confirmar      = $_POST['confirmar'];
$edad          = intval($_POST['edad']);
$sexo          = $_POST['sexo'];
$altura        = floatval($_POST['altura']);
$peso          = floatval($_POST['peso']);
$objetivo      = $_POST['objetivo'];

// Validar contraseñas
if($password_plain !== $confirmar){
    die("Las contraseñas no coinciden.");
}

// Encriptar contraseña
$password = password_hash($password_plain, PASSWORD_DEFAULT);

// Insertar usuario
if($bd->altaSocio($nombre, $usuario, $correo, $password, $edad, $sexo, $altura, $peso, $objetivo)){
    echo "<h2>Registro exitoso</h2>";
    echo "<p>Ya puedes <a href='../index.html'>iniciar sesión</a></p>";
}
