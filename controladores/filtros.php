<?php
    include("database/conexion.php");
    $objeto = new Conexion();
    $conexion = $objeto->Conectar();
    
    // Obtener la sucursal seleccionada
    $sucursalSeleccionada = isset($_GET['sucursal']) ? $_GET['sucursal'] : '';

    // Obtener los filtros de fecha
    $fechaInicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
    $fechaFin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';

    // Construir la consulta con filtros
    $query = "SELECT * FROM tareas_sucursales WHERE 1=1";
    if (!empty($sucursalSeleccionada)) {
        $query .= " AND id_sucursal = :sucursal";
    }
    if (!empty($fechaInicio)) {
        $query .= " AND DATE(created_at) >= :fechaInicio";
    }
    if (!empty($fechaFin)) {
        $query .= " AND DATE(created_at) <= :fechaFin";
    }

    $consult_tareas = $conexion->prepare($query);
    if (!empty($sucursalSeleccionada)) {
        $consult_tareas->bindParam(':sucursal', $sucursalSeleccionada, PDO::PARAM_INT);
    }
    if (!empty($fechaInicio)) {
        $consult_tareas->bindParam(':fechaInicio', $fechaInicio);
    }
    if (!empty($fechaFin)) {
        $consult_tareas->bindParam(':fechaFin', $fechaFin);
    }

    $consult_tareas->execute();
    $lista_tareas = $consult_tareas->fetchAll(PDO::FETCH_ASSOC);

    // Obtener la fecha mas antigua
    $fecha = $conexion->prepare("SELECT DATE(MIN(created_at)) AS antigua FROM tareas_sucursales");
    $fecha->execute();
    $fechaResultado = $fecha->fetch(PDO::FETCH_ASSOC);
    $fechaAntigua = isset($fechaResultado['antigua']) ? $fechaResultado['antigua'] : date('Y-m-d'); 

    $sucursales = [
        24 => "turen", 25 => "altagraciadeorituco", 26 => "sansebastian",
        27 => "elsombrero", 17 => "galponvalencia1", 18 => "tinaquillo",
        19 => "tocuyito", 14 => "guacara", 12 => "maracay",
        11 => "sanjuandelosmorros", 16 => "sanjuandelosmorros2", 9 => "valledelapascua",
        10 => "valledelapascua2", 22 => "zaraza", 21 => "anaco",
        8 => "calabozo", 20 => "camaguan", 6 => "sanfernando1",
        7 => "sanfernando2", 15 => "sanfernando3", 3 => "achaguas",
        4 => "elsaman", 2 => "mantecal", 1 => "elorza",
        5 => "bruzual", 13 => "administracion"
    ];
?>