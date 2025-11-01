<?php
    // Filtrar por Fecha
    $query_transferencias_sql = "SELECT id, estado, id_origen, id_destino, created_at FROM pedidos WHERE 1=1 AND estado = 2";
    $params = [];

    if(!empty($fechaInicio)) {
        $query_transferencias_sql .= " AND DATE(created_at) >= :fechaInicio";
        $params[':fechaInicio'] = $fechaInicio;
    }
    if(!empty($fechaFin)) {
        $query_transferencias_sql .= " AND DATE(created_at) <= :fechaFin";
        $params[':fechaFin'] = $fechaFin;
    }

    $query_transferencias = $conexion->prepare($query_transferencias_sql);

    foreach($params as $key => $value) {
        $query_transferencias->bindValue($key, $value);
    }
    $query_transferencias->execute();
    $lista_transferencias = $query_transferencias->fetchAll(PDO::FETCH_ASSOC);  

    // Obtener montos por pedido
    $queryMontos = $conexion->query("SELECT id_pedido, SUM(monto) AS total_monto FROM items_pedidos GROUP BY id_pedido");
    $montosPorPedido = [];
    while ($row = $queryMontos->fetch(PDO::FETCH_ASSOC)) {
        $montosPorPedido[$row['id_pedido']] = $row['total_monto'];
    }

    // Resumen de transferencias por sucursal
    $transferenciasPorSucursal = [];

    foreach ($sucursales as $idSucursal => $nombre) {
        $transferenciasPorSucursal[$idSucursal] = [
            'nombre' => $nombre,
            'envios' => 0,
            'recibidos' => 0,
            'recibidos_proveedor' => 0,
            'recibidos_valencia' => 0,
            'recibidos_sucursales' => 0,
            'envios_sucursales' => 0,
            'monto_total' => 0,
        ];
    }

    foreach ($lista_transferencias as $t) {
        $idPedido = $t['id'];
        $origen = $t['id_origen'];
        $destino = $t['id_destino'];
        $monto = isset($montosPorPedido[$idPedido]) ? $montosPorPedido[$idPedido] : 0;

        // Envíos
        if (isset($transferenciasPorSucursal[$origen])){
            $transferenciasPorSucursal[$origen]['envios']++;
            $transferenciasPorSucursal[$origen]['monto_total'] += $monto;
            if($destino != 13) {
                $transferenciasPorSucursal[$origen]['envios_sucursales']++;
            }
        }
        // Recibidos
        if (isset($transferenciasPorSucursal[$destino])) {
            $transferenciasPorSucursal[$destino]['recibidos']++;
            if ($origen != 13 && $origen != 17) {
                $transferenciasPorSucursal[$destino]['recibidos_sucursales']++;
            }
        }
        // Recibidos por proveedor
        if ($origen == 13 && isset($transferenciasPorSucursal[$destino])) {
            $transferenciasPorSucursal[$destino]['recibidos_proveedor']++;
        }
        // Recibidos Galpón Valencia
        if ($origen == 17 && isset($transferenciasPorSucursal[$destino])) {
            $transferenciasPorSucursal[$destino]['recibidos_valencia']++;
        }
    }
?>