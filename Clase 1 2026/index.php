<?php
    // Activamos el almacenamiento en búfer para poder modificar las cabeceras después
    ob_start();

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        try {
            if (isset($_GET['enviar']) && 
            isset($_GET['nombre']) && 
            isset($_GET['edad'])) {
                
                $nombre = $_GET['nombre'];
                $edad = $_GET['edad'];
                $estatura = $_GET['estatura'];

                // 1. Creamos un array con los datos
                $respuesta = array(
                    "estado" => "success",
                    "datos" => array(
                        "nombre" => $nombre,
                        "edad" => $edad,
                        "estatura" => $estatura
                    )
                );

                // 2. Indicamos que la respuesta es JSON
                header('Content-Type: application/json');

                // 3. Convertimos el array a JSON y lo imprimimos
                echo json_encode($respuesta);

                // 4. Terminamos la ejecución aquí para que no se muestre el HTML de abajo
                exit;
            }
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(["estado" => "error", "mensaje" => $e->getMessage()]);
            exit;
        }
    }
    
    // Limpiamos el búfer si no se envió el formulario
    ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body data-bs-theme="dark" class="bg-secondary">
    <div class="container bg-dark rounded p-2 mt-4"> 
        <h1>Formulario de datos</h1>
        <form action="" method="get">
            <div class="mt-2 mb-3">
                <label for="">Digite su nombre</label>
                <input type="text" name="nombre" id="" class="form-control">
            </div>
            <div class="mt-2 mb-3">
                <label for="">Digite su edad</label>
                <input type="text" name="edad" id="" class="form-control">
            </div>
            <div class="mt-2 mb-3">
                <label for="">Digite su estatura</label>
                <input type="text" name="estatura" id="" class="form-control">
            </div>
            <div>
                <button class="btn btn-primary" type="submit" name="enviar">Enviar</button>
                <button class="btn btn-secondary" type="submit">Cancelar</button>
            </div>
        </form>
    </div>
</body>
</html>