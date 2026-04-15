<?php
require_once __DIR__ . "/../modelo/connectionComidApp.php";


$db = new DatabaseComidApp();
$conexion = $db->getConnection();

// Consulta a la base de datos para obtener las sucursales
//  Solo mostramos locales y empresas ACTIVAS
$query = "
    SELECT l.*
    FROM local l
    INNER JOIN empresa e ON e.IDEmp = l.IDEmp
    WHERE IFNULL(e.Activo, 1) = 1
      AND IFNULL(l.Activo, 1) = 1
";
$resultado = $conexion->query($query);

// Almacena los resultados en un arreglo para pasarlos a la vista
$sucursales = $resultado->fetchAll(PDO::FETCH_ASSOC);

