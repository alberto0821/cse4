<?php
// datos.php
header('Content-Type: application/json');

// Simulamos que el servidor procesa estadísticas complejas (2 segundos de retraso)
sleep(2); 

$estadisticas = [
    "usuarios_activos" => [
        "valor" => "14,258",
        "cambio" => "+12%"
    ],
    "tasa_conversion" => [
        "valor" => "4.82%",
        "cambio" => "+0.5%"
    ],
    "ingresos_mes" => [
        "valor" => "$45,210",
        "cambio" => "+8.3%"
    ]
];

echo json_encode($estadisticas);