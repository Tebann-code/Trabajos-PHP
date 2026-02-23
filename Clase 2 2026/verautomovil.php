<?php
$marca = $_GET['marca'];
$modelo = $_GET['modelo'];
$año = $_GET['año'];
$puertas = $_GET['puertas'];
$tipo = $_GET['tipo'];

require_once __DIR__ . '/Class/automovil.php';

$auto = new Automovil($marca, $modelo, $año, $puertas, $tipo);

echo $auto->obtenerInformacion() . "\n";
$auto->encender();
$auto->abrirMaletero();
$auto->apagar();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
</head>
<body>
    <?php include 'Navbar.php'
    ?>
    <div class="container text-center bg-success mt-5 rounded-4 text-light py-2" style="max-width: 500px;">
        <h1 class="fw-bold">Datos del automovil</h1>
        <?php
        echo $auto->obtenerInformacion() . "\n";
        $auto->encender();
        $auto->abrirMaletero();
        $auto->apagar();
        ?>
    </div>
</body>
</html>