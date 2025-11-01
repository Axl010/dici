<?php 
    include("controladores/filtros.php");
    include("controladores/crud_tareas.php");
    include("header.php");
    echo "<script>console.log(" . json_encode($conteoCambios) . ");</script>";
?>
<section class="col-md-10 mx-auto my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center ml-3">
        <h2 class="mb-4 mb-md-0 h1 text-center fw-bold text-arabito">Tareas</h2>
        <div class="d-flex flex-direction-row col-md-5 mb-5">
            <canvas id="graficoTareas"></canvas>
        </div>
        <div id="leyendaTareas" class="col-md-5" style="font-weight: 500;"></div>
    </div>
    <!-- Leyenda personalizada seleccionable -->
</section>
<section class="content">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="col-md-10 d-flex justify-content-between align-items-center">
                <form method="GET" class="mb-3 d-flex gap-2 align-items-center">
                    <label for="sucursal" class="mb-2">Sucursal:</label>
                    <select name="sucursal" id="sucursal" class="form-select" onChange="this.form.submit()">
                        <option value="">Resumen</option>
                        <?php  
                            foreach($sucursales as $id => $nombre){
                                $selected = ($id == $sucursalSeleccionada) ? "selected" : "";
                                echo "<option value='$id' $selected>$nombre</option>";
                            }
                        ?>
                    </select>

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
                    <a href="transferencias.php" role="button" class="btn btn-danger">Transferencias</a>
                </form>
            </div>        
            <div class="card my-2">
                <div class="container-fluid my-3">
                    <div class="table-responsive">
                        <table id="table" class="table table-hover nowrap custom-table" cellspacing="0" style="width:100%">
                            <thead class="table-danger">
                                <tr>
                                    <th class="text-center"><?= $mostrarTareasIndividuales ? 'Código Alterno' : 'Sucursal' ?></th>
                                    <th class="text-center">Cantidad (+)</th>
                                    <th class="text-center">Cantidad (-)</th>
                                    <th class="text-center">Descripción</th>
                                    <th class="text-center">Alterno</th>
                                    <th class="text-center">Código Barra</th>
                                    <th class="text-center">Precio (+)</th>
                                    <th class="text-center">Precio (-)</th>
                                    <th class="text-center">Nuevos</th>
                                    <th class="text-center">Cambios</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($mostrarTareasIndividuales) { ?>
                                    <!-- Mostrar tareas individuales -->
                                    <?php foreach ($listaCambios as $cambio) { ?>
                                        <tr class='text-center'>
                                            <td><?= $cambio['codigo_proveedor'] ?></td>
                                            <td><?= $cambio['cantidad_aumento'] ?></td>
                                            <td><?= $cambio['cantidad_decremento'] ?></td>
                                            <td><?= $cambio['descripcion'] ?></td>
                                            <td><?= $cambio['alterno'] ?></td>
                                            <td><?= $cambio['codigo_barras'] ?></td>
                                            <td><?= $cambio['precio_aumento'] ?></td>
                                            <td><?= $cambio['precio_decremento'] ?></td>
                                            <td><?= $cambio['nuevos'] ?></td>
                                            <td><strong><?= array_sum(array_diff_key($cambio, ['codigo_proveedor' => ''])) ?></strong></td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <!-- Mostrar resumen por sucursal -->
                                    <?php foreach ($conteoCambios as $idSucursal => $cambios){ 
                                        $totalCambios = array_sum($cambios);
                                    ?>
                                        <tr class='text-center'>
                                            <td><?= isset($sucursales[$idSucursal]) ? $sucursales[$idSucursal] : 'Sucursal Desconocida' ?></td>
                                            <td><?= $cambios['cambio_cantidad_aumento'] ?></td>
                                            <td><?= $cambios['cambio_cantidad_decremento'] ?></td>
                                            <td><?= $cambios['cambio_descripcion'] ?></td>
                                            <td><?= $cambios['cambio_codigo_proveedor'] ?></td>
                                            <td><?= $cambios['cambio_codigo_barras'] ?></td>
                                            <td><?= $cambios['cambio_precio_aumento'] ?></td>
                                            <td><?= $cambios['cambio_precio_decremento'] ?></td>
                                            <td><?= $cambios['nuevos'] ?></td>
                                            <td><strong><?= $totalCambios ?></strong></td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Datos desde PHP
        const sucursales = <?= json_encode($sucursales) ?>; // Ahora se mantiene como objeto asociativo
        const conteoCambios = <?= json_encode($conteoCambios) ?>;

        let totalTareas = 0;
        let tareasPorSucursal = [];
        let etiquetasSucursales = []; // Para asegurar que los nombres de las sucursales coincidan con los datos

        Object.keys(conteoCambios).forEach(idSucursal => {
            let totalPorSucursal = Object.values(conteoCambios[idSucursal]).reduce((a, b) => a + b, 0);
            tareasPorSucursal.push(totalPorSucursal);
            etiquetasSucursales.push(sucursales[idSucursal]); // Se obtiene el nombre correcto de la sucursal
            totalTareas += totalPorSucursal;
        });

        // Calcular porcentaje evitando división por cero
        let porcentajes = totalTareas > 0 
            ? tareasPorSucursal.map(t => ((t / totalTareas) * 100).toFixed(2)) 
            : tareasPorSucursal.map(() => "0.00");

        // Lista extendida de colores
        const colores = [
            "#FF6384", "#36A2EB", "#FFCE56", "#4CAF50", "#FF9800",
            "#9C27B0", "#F44336", "#3F51B5", "#009688", "#795548",
            "#8BC34A", "#CDDC39", "#FFC107", "#FF5722", "#E91E63",
            "#2196F3", "#00BCD4", "#4E342E", "#607D8B", "#9E9E9E",
            "#673AB7", "#AED581", "#FF7043", "#BDBDBD", "#1DE9B6",
            "#FF5252", "#8E24AA", "#5D4037", "#C0CA33", "#81C784"
        ];

        // Crear leyenda HTML
        const leyendaContainer = document.getElementById("leyendaTareas");
        leyendaContainer.innerHTML = etiquetasSucursales.map((label, i) => 
            `<div>
                <span style="display:inline-block;width:12px;height:12px;background-color:${colores[i]};margin-right:5px;border-radius:2px;"></span>
                ${label}: <strong class="text-danger">${tareasPorSucursal[i]}</strong> cambios (<strong class="text-primary">${porcentajes[i]}%</strong>)
            </div>`
        ).join("");

        // Configuración del gráfico
        const ctx = document.getElementById("graficoTareas").getContext("2d");
        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: etiquetasSucursales, // Ahora están correctamente alineadas con los datos
                datasets: [{
                    data: tareasPorSucursal,
                    backgroundColor: colores.slice(0, etiquetasSucursales.length),
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (tooltipItem) {
                                return `${tooltipItem.label}: ${tareasPorSucursal[tooltipItem.dataIndex]} cambios (${porcentajes[tooltipItem.dataIndex]}%)`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
<?php include("footer.php") ?>