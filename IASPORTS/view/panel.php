<?php
session_start();
if(!isset($_SESSION['id'])){
    header("Location: index.html");
    exit;
}
echo "<h1>Bienvenido, ".$_SESSION['nombre']."</h1>";
echo "<p>Usuario: ".$_SESSION['usuario']."</p>";
echo '<a href="logout.php">Cerrar sesión</a>';
?>
