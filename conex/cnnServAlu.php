<?php
/* Crea y devuelve un objeto de conexión a MySQL.
$servEsc = getenv('DB_HOST') ?: '148.206.80.20';
$usuEsc  = getenv('DB_USER') ?: 'usrcse2';
$claveEsc  = getenv('DB_PASS') ?: 'E5c0l4r35.Azc';
$bdEsc  = getenv('DB_NAME') ?: 'cse_serviciosescolares';
*/
function crearConexionAlu(
	?string $servEsc = null,
    ?string $usuEsc = null,
    ?string $claveEsc = null,
    ?string $bdEsc = null 
){
	// Carga de credenciales desde entorno si no se pasan como argumento
    $servEsc  = $servEsc  ?? (getenv('DB_HOST') ?: '148.206.80.20');
    $usuEsc   = $usuEsc   ?? (getenv('DB_USER') ?: 'usrbeto');
    $claveEsc = $claveEsc ?? (getenv('DB_PASS') ?: 'C0nsul74.Alum24');
    $bdEsc    = $bdEsc    ?? (getenv('DB_NAME') ?: 'alumuamazc');
   
	// Desactivar reporte público directo de errores
    mysqli_report(MYSQLI_REPORT_OFF);

    // Intentar la conexión
    $conexion = @mysqli_connect($servEsc, $usuEsc, $claveEsc, $bdEsc);

    if (!$conexion) {
        error_log("Error de conexión a MySQL [$bdEsc]: " . mysqli_connect_error());
        return false;
    }

    // Configurar charset UTF-8
    mysqli_set_charset($conexion, "utf8mb4");

    return $conexion;
	}
?>