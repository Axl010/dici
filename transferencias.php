<?php 
    include("controladores/filtros.php");
    include("controladores/crud_transferencias.php");
    include("header.php");
?>
<section class="col-md-10 mx-auto my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center ml-3">
        <h2 class="mb-4 mb-md-0 h1 text-center fw-bold text-arabito">Transferencias</h2>
        <div class="d-flex flex-direction-row col-md-10 mb-5">
            <canvas id="graficoTareas"></canvas>
        </div>
    </div>
</section>
<section class="content">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="col-md-10 d-flex justify-content-between align-items-center">
                <form method="GET" class="mb-3 d-flex gap-2 align-items-center">
                    <label for="fecha_inicio" class="mb-2">Desde:</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" 
                    value="<?= isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '' ?>"
                    min="<?= $fechaAntigua ?>"
                    max="<?= date('Y-m-d'); ?>">

                    <label for="fecha_fin" class="mb-2">Hasta:</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" 
                    value="<?= isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '' ?>" 
                    min="<?= $fechaAntigua ?>"
                    max="<?= date('Y-m-d'); ?>">

                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="index.php" role="button" class="btn btn-danger">Tareas</a>
                </form>
            </div>        
            <div class="card my-2">
                <div class="container-fluid my-3">
                    <div class="table-responsive">
                        <table id="table" class="table table-hover nowrap custom-table" cellspacing="0" style="width:100%">
                            <thead class="table-danger">
                                <tr>
                                    <th class="text-center">Sucursales</th>
                                    <th class="text-center">Envios a Sucursales</th>
                                    <th class="text-center">Recibidos por sucursales</th>
                                    <th class="text-center">Recibidos por proveedor</th>
                                    <th class="text-center">Recibidos Galpon Valencia</th>
                                    <th class="text-center">Recibidos</th>
                                    <th class="text-center">Enviados</th>
                                    <th class="text-center">Monto Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transferenciasPorSucursal as $sucursal): ?>
                                <tr>
                                    <td class="text-center"><?= ucfirst($sucursal['nombre']) ?></td>
                                    <td class="text-center"><?= $sucursal['envios_sucursales'] ?></td>
                                    <td class="text-center"><?= $sucursal['recibidos_sucursales'] ?></td>
                                    <td class="text-center"><?= $sucursal['recibidos_proveedor'] ?></td>
                                    <td class="text-center"><?= $sucursal['recibidos_valencia'] ?></td>
                                    <td class="text-center"><?= $sucursal['recibidos'] ?></td>
                                    <td class="text-center"><?= $sucursal['envios'] ?></td>
                                    <td class="text-center"><?= number_format($sucursal['monto_total'], 2, ',', '.') ?></td>
                                </tr>
                                <?php endforeach?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>