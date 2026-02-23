<?php
$marca = $_GET['marca'];
$modelo = $_GET['modelo'];
$año = $_GET['año'];
$cilindrada = $_GET['cilindrada'];

require_once __DIR__ . '/Class/motocicleta.php';

$moto = new Motocicleta($marca, $modelo, $año, $cilindrada);
echo $moto->obtenerInformacion() . "\n";
$moto->hacerCaballito(); // No se puede porque está apagada
$moto->encender();
$moto->hacerCaballito();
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
        <h1 class="fw-bold">Datos de la motocicleta</h1>
        <?php
        echo $moto->obtenerInformacion() . "\n";
        $moto->hacerCaballito();
        $moto->encender();
        $moto->hacerCaballito();
        ?>
    </div>
</body>
</html>