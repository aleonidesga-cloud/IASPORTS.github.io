<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../modelo/iasports.php';
$bd = new IASports();

$accion = $_POST['accion'] ?? "";

switch($accion){

    /* ====================================
                DIETAS
    ==================================== */
    case "agregar_dieta":
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $calorias = $_POST['calorias'];

        echo $bd->agregarDieta($nombre, $descripcion, $calorias)
            ? "Dieta registrada correctamente."
            : "Error al registrar dieta.";
        break;

    /* ====================================
                EJERCICIOS
    ==================================== */
    case "agregar_ejercicio":
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $categoria = $_POST['categoria'];
        $calorias = $_POST['calorias'];
        $duracion = $_POST['duracion'];

        echo $bd->agregarEjercicio($nombre, $descripcion, $categoria, $calorias, $duracion)
            ? "Ejercicio agregado correctamente."
            : "Error al agregar ejercicio.";
        break;

    /* ====================================
                PROGRESO
    ==================================== */
    case "agregar_progreso":
    $usuario_id = $_POST['usuario_id'];
    $peso = $_POST['peso'];
    $imc = $_POST['imc'];
    $grasa = $_POST['grasa_corporal'];
    $cintura = $_POST['medida_cintura'];

    echo $bd->registrarProgreso($usuario_id, $peso, $imc, $grasa, $cintura)
        ? "Progreso registrado."
        : "Error al registrar progreso.";
    break;


    /* ====================================
                MEMBRESIAS
    ==================================== */
    case "agregar_membresia":
    $tipo = $_POST['tipo'];
    $precio = $_POST['precio'];
    $duracion = $_POST['duracion'];

    echo $bd->agregarMembresia($tipo, $precio, $duracion)
        ? "Membresía creada correctamente."
        : "Error al crear membresía.";
    break;

}
?>

