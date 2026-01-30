<?php
session_start();
include("../modelo/iasports.php");

$bd = new iasports();

$usuarioIngresado = trim($_POST['usuario']);
$passwordIngresado = $_POST['password'];

$sql = "SELECT id,nombre,usuario,password FROM usuarios WHERE usuario=? OR correo=? LIMIT 1";
$stmt = $bd->conn->prepare($sql);
$stmt->bind_param("ss",$usuarioIngresado,$usuarioIngresado);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "
    <script>
        alert('Usuario o correo no encontrado.');
        window.location.href = '../index.html';
    </script>
    ";
    exit;
}

$usuario = $result->fetch_assoc();

if(password_verify($passwordIngresado,$usuario['password'])){
    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['usuario'] = $usuario['usuario'];
    header("Location: ../IaSports.html");
    exit;
}else{
    echo "
    <script>
        alert('Usuario o contraseña incorrecto.');
        window.location.href = '../index.html';
    </script>
    ";
    exit;
}
?>
