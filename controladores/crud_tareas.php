<?php
    // Inicializar contadores
    $mostrarTareasIndividuales = !empty($sucursalSeleccionada);
    $listaCambios = [];
    $conteoCambios = [];

    foreach ($lista_tareas as $tarea) {
        $idSucursal = $tarea['id_sucursal'];

        // Decodificar JSON
        $antes = json_decode($tarea['antesproducto'], true);
        $despues = json_decode($tarea['cambiarproducto'], true);

        if (!$despues) {
            continue; // Saltar si cambiarproducto no es un JSON válido
        }

        // Verificar si es un nuevo producto
        if (!isset($despues['id']) || is_null($despues['id'])) {
            $listaCambios[] = [
                'codigo_proveedor' => isset($despues['codigo_proveedor']) ? $despues['codigo_proveedor'] : 'Nuevo Producto',
                'cantidad_aumento' => 0,
                'cantidad_decremento' => 0,
                'descripcion' => 0,
                'alterno' => 0,
                'codigo_barras' => 0,
                'precio_aumento' => 0,
                'precio_decremento' => 0,
                'nuevos' => 1,
            ];
            isset($conteoCambios[$idSucursal]['nuevos']) ? $conteoCambios[$idSucursal]['nuevos']++ : ''; // Contabilizar en "Nuevos"
            continue; // Saltar el procesamiento normal
        }

        if (!$antes) {
            continue;
        }

        if ($mostrarTareasIndividuales) {
            // Guardar cada tarea con sus cambios individuales
            $listaCambios[] = [
                'codigo_proveedor' => isset($despues['codigo_proveedor']) ? $despues['codigo_proveedor'] : 'Código Proveedor Desconocido',
                'cantidad_aumento' => isset($antes['cantidad'], $despues['cantidad']) && floatval($despues['cantidad']) > floatval($antes['cantidad']) ? 1 : 0,
                'cantidad_decremento' => isset($antes['cantidad'], $despues['cantidad']) && floatval($despues['cantidad']) < floatval($antes['cantidad']) ? 1 : 0,
                'descripcion' => isset($antes['descripcion'], $despues['descripcion']) && $antes['descripcion'] !== $despues['descripcion'] ? 1 : 0,
                'alterno' => isset($antes['codigo_proveedor'], $despues['codigo_proveedor']) && $antes['codigo_proveedor'] !== $despues['codigo_proveedor'] ? 1 : 0,
                'codigo_barras' => isset($antes['codigo_barras'], $despues['codigo_barras']) && $antes['codigo_barras'] !== $despues['codigo_barras'] ? 1 : 0,
                'precio_aumento' => isset($antes['precio'], $despues['precio']) && floatval($despues['precio']) > floatval($antes['precio']) ? 1 : 0,
                'precio_decremento' => isset($antes['precio'], $despues['precio']) && floatval($despues['precio']) < floatval($antes['precio']) ? 1 : 0,
                'nuevos' => isset($despues['id']) == 'null' ? 0 : 1,
            ];
        } else {
            // Inicializar los contadores por sucursal si no existen
            if (!isset($conteoCambios[$idSucursal])) {
                $conteoCambios[$idSucursal] = [
                    'cambio_cantidad_aumento' => 0,
                    'cambio_cantidad_decremento' => 0,
                    'cambio_descripcion' => 0,
                    'cambio_codigo_proveedor' => 0,
                    'cambio_codigo_barras' => 0,
                    'cambio_precio_aumento' => 0,
                    'cambio_precio_decremento' => 0,
                    'nuevos' => 0
                ];
            }

            // Comparar valores de cantidad
            if (isset($antes['cantidad'], $despues['cantidad'])) {
                $antesCantidad = floatval($antes['cantidad']);
                $despuesCantidad = floatval($despues['cantidad']);
                if ($despuesCantidad > $antesCantidad) {
                    $conteoCambios[$idSucursal]['cambio_cantidad_aumento']++;
                } elseif ($despuesCantidad < $antesCantidad) {
                    $conteoCambios[$idSucursal]['cambio_cantidad_decremento']++;
                }
            }

            // Comparar valores de precio
            if (isset($antes['precio'], $despues['precio'])) {
                $antesPrecio = floatval($antes['precio']);
                $despuesPrecio = floatval($despues['precio']);
                if ($despuesPrecio > $antesPrecio) {
                    $conteoCambios[$idSucursal]['cambio_precio_aumento']++;
                } elseif ($despuesPrecio < $antesPrecio) {
                    $conteoCambios[$idSucursal]['cambio_precio_decremento']++;
                }
            }

            if (isset($antes['descripcion'], $despues['descripcion']) && $antes['descripcion'] !== $despues['descripcion']) {
                $conteoCambios[$idSucursal]['cambio_descripcion']++;
            }
            if (isset($antes['codigo_alterno'], $despues['codigo_alterno']) && $antes['codigo_alterno'] !== $despues['codigo_alterno']) {
                $conteoCambios[$idSucursal]['cambio_codigo_alterno']++;
            }
            if (isset($antes['codigo_barras'], $despues['codigo_barras']) && $antes['codigo_barras'] !== $despues['codigo_barras']) {
                $conteoCambios[$idSucursal]['cambio_codigo_barras']++;
            }
            if (!isset($despues['id']) || is_null($despues['id'])) {
                $conteoCambios[$idSucursal]['nuevos']++;
            }
        }
    }
?>