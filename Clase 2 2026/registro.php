<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
include "Navbar.php"
?>
<div style="margin-top: 80px;"></div>

<div class="container">
    <div class="row justify-content-center">
        <div class="card rounded-4 w-50">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4">Registro</h4>
                <form action="./verautomovil.php" method="get">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Marca</label>
                        <input type="text" name="marca" class="form-control" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">modelo</label>
                        <input type="text" name="modelo" class="form-control" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Año</label>
                            <input type="text" name="año" class="form-control" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Puertas</label>
                        <input type="number" name="puertas" class="form-control" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de automovil</label>
                        <input type="text" name="tipo" class="form-control" placeholder="">
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <button type="submit" class="btn btn-success">
                            Registrar
                        </button>

                        <button type="reset" class="btn btn-danger">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>

</html>