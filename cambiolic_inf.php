<?php
declare(strict_types=1);

require_once __DIR__ . "/conex/lib.php";

iniciar_sesion_segura();
enviar_cabeceras_seguridad();

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

// 1. Validar método POST, origen AJAX y Token CSRF usando función de lib.php
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$esAjax = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
$secFetchSite = strtolower((string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin'));
if (!$esAjax || !in_array($secFetchSite, ['same-origin', 'same-site', 'none'], true)) {
    http_response_code(403);
    echo '<div class="col-12 texto-rojo" align="center">Solicitud no autorizada.</div>';
    exit;
}

$tokenPost   = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
$tokenHeader = is_string($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : null;

if (
    !verificar_csrf_token($tokenPost) ||
    ($tokenHeader !== null && !hash_equals($tokenPost, $tokenHeader))
) {
    http_response_code(403);
    echo '<div class="col-12 texto-rojo" align="center">Solicitud no v&aacute;lida o sesi&oacute;n expirada. Recargue la p&aacute;gina.</div>';
    exit;
}

// 2. Extracción, validación de formato y comprobación contra catálogo en sesión (sin consultar BD)
$carrerao_input = isset($_POST['carrerao']) && is_string($_POST['carrerao']) ? trim($_POST['carrerao']) : '';
$carrerad_input = isset($_POST['carrerad']) && is_string($_POST['carrerad']) ? trim($_POST['carrerad']) : '';

if ($carrerao_input === '' || $carrerad_input === '' || strlen($carrerao_input) > 250 || strlen($carrerad_input) > 250) {
    http_response_code(400);
    echo '<div class="col-12 texto-rojo" align="center">Par&aacute;metros inv&aacute;lidos.</div>';
    exit;
}

$lico = explode(";", $carrerao_input, 5);
$licd = explode(";", $carrerad_input, 5);

$esc = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$lico_u = filter_var($lico[0] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$lico_d = filter_var($lico[1] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$lico_c = filter_var($lico[2] ?? 0, FILTER_VALIDATE_INT) ?: 0;

$licd_u = filter_var($licd[0] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$licd_d = filter_var($licd[1] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$licd_c = filter_var($licd[2] ?? 0, FILTER_VALIDATE_INT) ?: 0;

$unidadesValidas = [1, 2, 3, 4, 5];
if (!in_array($lico_u, $unidadesValidas, true) || !in_array($licd_u, $unidadesValidas, true) || $lico_c <= 0 || $licd_c <= 0) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
		<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">Selecci&oacute;n de licenciatura no v&aacute;lida.</div>
        <div>&nbsp;</div><div>&nbsp;</div>';
    exit;
}

// Verificar que las claves existan en el catálogo cargado en sesión por cambio_lic.php
$planesPermitidos = $_SESSION['planes_permitidos'] ?? [];
$claveOrigen      = sprintf('%d;%d;%d', $lico_u, $lico_d, $lico_c);
$claveDestino     = sprintf('%d;%d;%d', $licd_u, $licd_d, $licd_c);

if (!is_array($planesPermitidos) || empty($planesPermitidos) || !isset($planesPermitidos[$claveOrigen], $planesPermitidos[$claveDestino])) {
    http_response_code(403);
    echo '<div class="col-12 texto-rojo" align="center">La combinaci&oacute;n seleccionada no es v&aacute;lida o su sesi&oacute;n expir&oacute;. Recargue la p&aacute;gina.</div>';
    exit;
}

if ($lico_c === $licd_c && $lico_u === $licd_u) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
		<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">La licenciatura de origen y destino no pueden ser la misma.</div>
        <div>&nbsp;</div><div>&nbsp;</div>';
    exit;
}

// Catálogo centralizado de unidades UAM
$unidadesConfig = [
    1 => [
        'nombre'      => 'Azcapotzalco',
        'url_tramite' => 'https://www.azc.uam.mx/',
        'url_ubic'    => 'https://www.azc.uam.mx/',
        'pdf_cupos'   => './cambiolic/cupos/cazcapotzalco.pdf',
    ],
    2 => [
        'nombre'      => 'Iztapalapa',
        'url_tramite' => 'https://cse.izt.uam.mx/index.php/cambio-division',
        'url_ubic'    => 'https://www.izt.uam.mx/index.php/ni/ubicacion',
        'pdf_cupos'   => './cambiolic/cupos/ciztapalapa.pdf',
    ],
    3 => [
        'nombre'      => 'Xochimilco',
        'url_tramite' => 'https://escolares.xoc.uam.mx/cambio-de-carrera/',
        'url_ubic'    => 'https://www.xoc.uam.mx/ubicacion/',
        'pdf_cupos'   => './cambiolic/cupos/cxochimilco.pdf',
    ],
    4 => [
        'nombre'      => 'Cuajimalpa',
        'url_tramite' => 'https://www.cua.uam.mx/servicios/sistemas-escolares/tramites-del-alumnado',
        'url_ubic'    => 'https://www.cua.uam.mx/servicios/sistemas-escolares',
        'pdf_cupos'   => './cambiolic/cupos/ccuajimalpa.pdf',
    ],
    5 => [
        'nombre'      => 'Lerma',
        'url_tramite' => 'https://www.ler.uam.mx/AlumnadoUAML/tramitesescolares/',
        'url_ubic'    => 'https://www.ler.uam.mx/UAML/',
        'pdf_cupos'   => './cambiolic/cupos/clerma.pdf',
    ],
];

$renderBotonCupos = static function (int $unidadId) use ($unidadesConfig, $esc): string {
    $cfg = $unidadesConfig[$unidadId] ?? $unidadesConfig[1];
    $url = esUrlSegura($cfg['pdf_cupos']) ? $cfg['pdf_cupos'] : '#';
    return '<a class="btn-solid theme-primary btn-lg" role="button" href="' . $esc($url) . '" target="_blank" rel="noopener noreferrer">Oferta de cupos para la Unidad ' . $esc($cfg['nombre']) . '</a>';
};

$renderBotonUnidadTramite = static function (int $unidadId) use ($unidadesConfig, $esc): string {
    if (!isset($unidadesConfig[$unidadId]) || $unidadId === 1) {
        return '<div align="center">No se encontr&oacute; la unidad</div>';
    }
    $cfg = $unidadesConfig[$unidadId];
    $url = esUrlSegura($cfg['url_tramite']) ? $cfg['url_tramite'] : '#';
    return '<div align="center"><a class="btn-solid theme-primary btn-lg" role="button" href="' . $esc($url) . '" target="_blank" rel="noopener noreferrer">&emsp;&emsp;' . $esc($cfg['nombre']) . '&emsp;&emsp;</a></div>';
};

// 3. Reglas de enrutamiento
$band = 0;
$divisionesAzc = [1, 2, 4];

if ($licd_u === 1) { // Destino es Azcapotzalco
    if (in_array($licd_d, $divisionesAzc, true)) {
        if ($lico_u === 1) { // Origen es Azcapotzalco
            if (in_array($lico_d, $divisionesAzc, true)) {
                $band = ($licd_d === $lico_d) ? 8 : 9;
            } else {
                $band = 1;
            }
        } else { // Origen es otra unidad
            $band = ($lico_d === $licd_d) ? 8 : 1;
        }
    }
} else { // Destino NO es Azcapotzalco
    if ($lico_u !== 1) {
        $band = 1;
    } elseif (in_array($lico_d, $divisionesAzc, true)) {
        $band = ($licd_d === $lico_d) ? 2 : 9;
    }
}

// 4. Renderizado de salida según bandera evaluada
if ($band === 0) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
		<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">La UAM Azcapotzalco no cuenta con esa carrera solicitada</div>
        <div>&nbsp;</div><div>&nbsp;</div>';

} elseif ($band === 1) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
	<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">El tr&aacute;mite del cambio lo tienes que realizar en la unidad origen</div>
        <div>&nbsp;</div>'
        . $renderBotonUnidadTramite($lico_u) .
        '<div>&nbsp;</div><div>&nbsp;</div>';

} elseif ($band === 2) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
	<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">El tr&aacute;mite del cambio lo tienes que realizar en la unidad destino</div>
        <div>&nbsp;</div>'
        . $renderBotonUnidadTramite($licd_u) .
        '<div>&nbsp;</div><div>&nbsp;</div>';

} elseif ($band === 4) {
    echo '<div>&nbsp;</div>
<div align="center"><i class="bi bi-exclamation-triangle fg-danger" style="font-size: 3rem;"></i></div>
	<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">No hay oferta para esa divisi&oacute;n</div>
        <div>&nbsp;</div>
        <div align="center">' . $renderBotonCupos($licd_u) . '</div>
        <div>&nbsp;</div><div>&nbsp;</div>';

/***********************************************/
/**********cambio de division*******************/
/***********************************************/
} elseif ($band === 9) {
    echo '<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Requisitos</strong></h4></div>
        <div>&nbsp;</div>
		<i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Estar inscrito como alumno de la UAM:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Para cumplir este requisito, se debe estar inscrito (con o sin UEA) o haber realizado el pago de la anualidad correspondiente al trimestre lectivo actual.</li>   
        </ul>
		</div>
		<div>&nbsp;</div>
            <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Consultar la oferta disponible.</strong><div>&nbsp;</div>
            <div class="ms-12" align="left">' . $renderBotonCupos($licd_u) . '</div>
            <div>&nbsp;</div>
            <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Cumplir con los requisitos acad&eacute;micos:</strong>
			<div>&nbsp;</div>
			 <div class="text-balance ms-12">
		<ul>
         <li>Obtener el puntaje m&iacute;nimo requerido para el cambio de divisi&oacute;n.</li>
		 <li>El examen se aplicar&aacute; en l&iacute;nea. Consulta la fecha, hora e instrucciones en el siguiente enlace: <a href="https://www.admision.uam.mx/cambiodedivision/index.html" target="_blank" rel="noopener noreferrer">https://www.admision.uam.mx/cambiodedivision/index.html</a></li>
        </ul>
		</div>
		<div>&nbsp;</div>
            <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar comprobante de pago original:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li><strong>Lugar:</strong> Caja de la Unidad Azcapotzalco (Edificio C, tercer piso).</li>
		 <li><strong>Costo:</strong> $5.40 M.N. (nacional) | $27.00 M.N. (extranjero).</li>
		 <li><strong>Horario de atenci&oacute;n de caja:</strong> 10:00 a 14:00 y 16:00 a 17:30 horas.</li>
        </ul>
		</div>
		<div>&nbsp;</div>
		<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar credencial vigente de alumno.</strong><div>&nbsp;</div>
		<i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Generar la solicitud:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Acudir durante la <strong>semana 4</strong> a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar de la Coordinaci&oacute;n de Sistemas Escolares para tramitar la solicitud de cambio de carrera, divisi&oacute;n y/o unidad.</li>
		 <li><strong>Horario de atenci&oacute;n:</strong> 10:00 a 14:00 y 15:00 a 18:00 horas.</li>
        </ul>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Procedimiento</strong></h4></div>
        <div>&nbsp;</div>
		<i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentaci&oacute;n de documentos y tr&aacute;mite (4.ª semana de clases)</strong>
		<div>&nbsp;</div><div class="text-balance ms-12">El alumnado que cumpla con los requisitos y desee solicitar el cambio de divisi&oacute;n deber&aacute; acudir a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar (Coordinaci&oacute;n de Sistemas Escolares, edificio T, planta baja) durante la cuarta semana de clases del trimestre lectivo, de lunes a viernes de 10:00 a 14:00 y de 15:00 a 18:00 horas.</div>
		<div>&nbsp;</div>
          <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Generaci&oacute;n y revisi&oacute;n de la solicitud</strong><div>&nbsp;</div><div class="text-balance ms-12">En dicha oficina se generar&aacute; el formato de solicitud. El alumno deber&aacute; verificar que la informaci&oacute;n sea correcta, firmarlo con tinta azul y entregar el comprobante de pago realizado en Caja.</div>
		  <div>&nbsp;</div>
          <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n de requisitos</strong><div>&nbsp;</div><div class="text-balance ms-12">Se comprobar&aacute; que la documentaci&oacute;n est&eacute; completa y cumpla con la normatividad acad&eacute;mica y administrativa. De ser procedente, se devolver&aacute; un tanto sellado del formato y se registrar&aacute; la solicitud en el sistema. <strong>No se recibir&aacute;n solicitudes con documentaci&oacute;n incompleta o sin el cumplimiento total de los requisitos.</strong></div>
		  <div>&nbsp;</div>
		   <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Examen de cambio de divisi&oacute;n</strong><div>&nbsp;</div><div class="text-balance ms-12">El interesado deber&aacute; seguir las instrucciones enviadas por correo electr&oacute;nico y presentar las evaluaciones indicadas por la Rector&iacute;a General en tiempo y forma.</div>
		  <div>&nbsp;</div>';
    if ($licd_u === 1) {
        echo '<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Resultados y conclusi&oacute;n del tr&aacute;mite (11.ª semana de clases)</strong><div>&nbsp;</div><div class="text-balance ms-12">Los resultados podr&aacute;n consultarse a partir del lunes de la 11.ª semana de clases en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar. De ser aprobada la solicitud, el alumno tendr&aacute; hasta el mi&eacute;rcoles de esa misma semana para recoger la carta de aceptaci&oacute;n y firmar el acuse correspondiente. <strong>De no presentarse en dicho plazo, se dar&aacute; por hecha la renuncia t&aacute;cita al cambio autorizado.</strong></div>
		  <div>&nbsp;</div>';
    } else {
        $cfgDest = $unidadesConfig[$licd_u] ?? $unidadesConfig[1];
        $urlUbic = esUrlSegura($cfgDest['url_ubic']) ? $cfgDest['url_ubic'] : '#';
        echo '<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Resultados y conclusi&oacute;n del tr&aacute;mite</strong><div>&nbsp;</div><div class="text-balance ms-12">Consulta los resultados en la Coordinaci&oacute;n de Servicios Escolares de la Unidad solicitada.</div>
		  <div>&nbsp;</div>
          <div class="text-balance ms-12"><a class="btn-solid theme-primary btn-lg" role="button" href="' . $esc($urlUbic) . '" target="_self">Unidad ' . $esc($cfgDest['nombre']) . '</a></div>';
    }
    echo '<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Consideraciones importantes</strong></h4></div>
        <div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>La aprobaci&oacute;n de la solicitud est&aacute; sujeta a la disponibilidad de cupo en la carrera y a la obtenci&oacute;n del puntaje m&iacute;nimo establecido por la divisi&oacute;n acad&eacute;mica en el examen de cambio de divisi&oacute;n.</li><div>&nbsp;</div>
		 <li>El cambio de divisi&oacute;n aprobado se registrar&aacute; al concluir la carga de actas de evaluaci&oacute;n de recuperaci&oacute;n del trimestre lectivo y entrar&aacute; en vigor a partir del proceso de reinscripci&oacute;n al siguiente trimestre.</li><div>&nbsp;</div>
		 <li>Bajo ninguna circunstancia se admitir&aacute;n solicitudes extempor&aacute;neas o que incumplan cualquiera de los requisitos establecidos.</li><div>&nbsp;</div>
		 <li>El cambio de divisi&oacute;n no reinicia el plazo de diez años establecido en la Legislaci&oacute;n Universitaria para concluir el plan de estudios.</li><div>&nbsp;</div>
		 <li>Los cambios aprobados para las carreras de la Divisi&oacute;n de Ciencias y Artes para el Diseño (CAD) aplicar&aacute;n exclusivamente en el turno vespertino.</li>
		 <div>&nbsp;</div>
        <li>Quienes hayan obtenido la aprobaci&oacute;n de su cambio podr&aacute;n solicitar la acreditaci&oacute;n de estudios (procedimiento que determina la correspondencia acad&eacute;mica del contenido de las unidades de enseñanza-aprendizaje entre los planes y programas de la Universidad). Los requisitos para solicitar dicho tr&aacute;mite se pueden consultar en la siguiente p&aacute;gina:</li><div>&nbsp;</div>
        </ul>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/acreditacion-de-estudios/" target="_blank" rel="noopener noreferrer">Acreditaci&oacute;n de Estudios</a>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Normatividad</strong></h4></div>
        <div>&nbsp;</div>
		<div class="text-balance ms-12">
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20del%20Alumnado" target="_blank" rel="noopener noreferrer">Reglamento del Alumnado</a>
		<div>&nbsp;</div>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a>
		<div>&nbsp;</div>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Revalidación,%20Establecimiento%20de%20Equivalencias%20y%20Acreditación%20de%20Estudios" target="_blank" rel="noopener noreferrer">Reglamento de Revalidación, Establecimiento de Equivalencias y Acreditacion de Estudios</a>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>';

/*******************************/
/*****cambio de carrera*********/
/*******************************/
} else {
    echo '<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Requisitos</strong></h4></div>
        <div>&nbsp;</div>
		<i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Estar inscrito como alumno de la UAM:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Para cumplir este requisito, se debe estar inscrito (con o sin UEA) o haber realizado el pago de la anualidad correspondiente al trimestre lectivo actual.</li>   
        </ul>
		</div>
		<div>&nbsp;</div>
            <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Consultar la oferta disponible.</strong><div>&nbsp;</div>
            <div class="ms-12" align="left">' . $renderBotonCupos($licd_u) . '</div>
            <div>&nbsp;</div>
            <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Cumplir con los requisitos acad&eacute;micos:</strong>
			<div>&nbsp;</div>
			 <div class="text-balance ms-12">';
    switch ($licd_d) { // CBI
        case 1:
            if ($lico_d === 1 && $lico_u !== 1) {
                echo '<ul>
         					<li>Haber concluido el Tronco General de Asignaturas (TGA) y contar con un promedio minimo de B.</li>
        					</ul>';
            } else {
                echo '<ul>
         					<li>Haber acreditado por lo menos 102 cr&eacute;ditos, equivalente al 75% de la suma del n&uacute;mero de cr&eacute;ditos del Tronco de Nivelaci&oacute;n Acad&eacute;mica (TNA) m&aacute;s el n&uacute;mero de cr&eacute;ditos del Tronco General de Asignaturas (TGA).</li>
        					</ul>';
            }
            break;
        case 2: // CSH
            switch ($licd_c) {
                case 11: // Administracion
                    echo '<ul>
         					<li>Tercer trimestre del Tronco General de Asignatura.</li>
							<li>Promedio m&iacute;nimo de 8.9.</li>
        					</ul>';
                    break;
                case 12: // Derecho
                    echo '<ul>
						<li>Haber acreditado las UEAs del Tronco General de Asignaturas (TGA) del primer y segundo trimestres.</li>
						<li>Promedio m&iacute;nimo de 9.</li>
						</ul>';
                    break;
                case 13: // Economia
                    echo '<ul>
						<li>An&aacute;lisis del historial acad&eacute;mico del alumno.</li>
						<li>Primer trimestre del Tronco General de Asignaturas (TGA).</li>
						<li>Promedio m&iacute;nimo de 7.5.</li>
						</ul>';
                    break;
                case 14:
                    echo '<ul>
						<li>Primer trimestre del Tronco General de Asignaturas (TGA).</li>
						<li>Promedio m&iacute;nimo de 7.</li>
						</ul>';
                    break;
                default:
                    echo '<ul>
						<li>Sin informaci&oacute;n</li>
						</ul>';
                    break;
            }
            break;
        case 4: // CAD
            echo '
					<ul>
         					<li>Haber aprobado todas las UEAs que conforman el Tronco General de Asignaturas (TGA).</li>
							<li>Tener un promedio general minimo 7.5 en el TGA.</li>
							<li>Sostener una entrevista con el Coordinador de la Carrera solicitada a partir de la octava semana de clases del trimestre lectivo, para lo cual una vez que le sea recibida la solicitud en la CSE, el interesado debera acudir con el Coordinador de la Licenciatura para agendar su cita.</li>
        					</ul>';
            break;
        default:
            echo '<ul>
					<li>Sin Informaci&oacute;n</li>
					</ul>';
            break;
    }

    echo '</div>
		 <div>&nbsp;</div>
		<i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Carta de exposici&oacute;n de motivos:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Entregar en original y dos copias.</li>   
        </ul><div>&nbsp;</div>';
    $cartas = [
        1 => './cambiolic/cartas/CBI.docx',
        2 => './cambiolic/cartas/CSH.docx',
        4 => './cambiolic/cartas/CAD.docx',
    ];
    if (isset($cartas[$licd_d]) && esUrlSegura($cartas[$licd_d])) {
        echo '<a class="btn-solid theme-primary btn-lg" role="button" href="' . $esc($cartas[$licd_d]) . '" target="_blank" rel="noopener noreferrer">Formato de carta de exposici&oacute;n de motivos</a>';
    } else {
        echo 'No se encontro carta de exposici&oacute;n de motivos';
    }
    echo '</div>
		<div>&nbsp;</div>
		<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Historia acad&eacute;mica con promedio:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">';
    if ($lico_u === 1) {
        echo '<ul>
         <li>Entregar original y dos copias de la constancia de Historia acad&eacute;mica con promedio, la cual se deber&aacute; solicitar con anticipaci&oacute;n al siguiente correo: <a href="mailto:constancias.cse@azc.uam.mx">constancias.cse@azc.uam.mx</a></li>   
        </ul><div>&nbsp;</div>
		<a class="btn-solid theme-primary btn-lg" role="button" href="./guias/g_constancias.pdf" target="_blank" rel="noopener noreferrer">&emsp;&emsp;&emsp;Gu&iacute;a&emsp;&emsp;&emsp;</a>';
    } else {
        echo '<ul>
         <li>Entregar original y dos copias de la constancia de Historia acad&eacute;mica con promedio, la cual deber&aacute; solicitar con anticipaci&oacute;n en su Unidad origen.</li>   
        </ul>';
    }
    echo '
		</div>
		<div>&nbsp;</div>
            <i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar comprobante de pago original:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li><strong>Lugar:</strong> Caja de la Unidad Azcapotzalco (Edificio C, tercer piso).</li>
		 <li><strong>Costo:</strong> $5.40 M.N. (nacional) | $27.00 M.N. (extranjero).</li>
		 <li><strong>Horario de atenci&oacute;n de caja:</strong> 10:00 a 14:00 y 16:00 a 17:30 horas.</li>
        </ul>
		</div>
		<div>&nbsp;</div>
		<i class="bi bi-7-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar credencial vigente de alumno.</strong><div>&nbsp;</div>
		<i class="bi bi-8-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Generar la solicitud:</strong><div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Acudir durante la <strong>semana 4</strong> a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar de la Coordinaci&oacute;n de Sistemas Escolares para tramitar la solicitud de cambio de carrera, divisi&oacute;n y/o unidad.</li>
		 <li><strong>Horario de atenci&oacute;n:</strong> 10:00 a 14:00 y 15:00 a 18:00 horas.</li>
        </ul>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center"><h4><strong>Procedimiento</strong></h4></div>
        <div>&nbsp;</div>
		<i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentaci&oacute;n de documentos y tr&aacute;mite (4.ª semana de clases)</strong>
		<div>&nbsp;</div><div class="text-balance ms-12">El alumnado que cumpla con los requisitos y desee solicitar el cambio de carrera deber&aacute; acudir a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar (Coordinaci&oacute;n de Sistemas Escolares, edificio T, planta baja) durante la cuarta semana de clases del trimestre lectivo, de lunes a viernes de 10:00 a 14:00 y de 15:00 a 18:00 horas.</div>
		<div>&nbsp;</div>
          <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Generaci&oacute;n y revisi&oacute;n de la solicitud</strong><div>&nbsp;</div><div class="text-balance ms-12">En dicha oficina se generar&aacute; el formato de solicitud. El alumno deber&aacute; verificar que la informaci&oacute;n sea correcta, firmarlo con tinta azul y entregar el comprobante de pago realizado en Caja.</div>
		  <div>&nbsp;</div>
          <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n de requisitos</strong><div>&nbsp;</div><div class="text-balance ms-12">Se comprobar&aacute; que la documentaci&oacute;n est&eacute; completa y cumpla con la normatividad acad&eacute;mica y administrativa. De ser procedente, se devolver&aacute; un tanto sellado del formato y se registrar&aacute; la solicitud en el sistema. <strong>No se recibir&aacute;n solicitudes con documentaci&oacute;n incompleta o sin el cumplimiento total de los requisitos.</strong></div>
		  <div>&nbsp;</div>
		   <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Cambio de carrera a la Divisi&oacute;n de Ciencias y Artes para el Diseño (CAD)</strong><div>&nbsp;</div><div class="text-balance ms-12">Una vez completado el tr&aacute;mite, acuda a la Coordinaci&oacute;n de Estudios (edificio L, primer piso) para agendar su entrevista con la coordinaciaci&oacute;n de la licenciatura correspondiente. Las entrevistas se realizar&aacute;n durante la octava semana de clases.</div>
		  <div>&nbsp;</div>';
    if ($licd_u === 1) {
        echo '<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Resultados y conclusi&oacute;n del tr&aacute;mite (11.ª semana de clases)</strong><div>&nbsp;</div><div class="text-balance ms-12">Los resultados podr&aacute;n consultarse a partir del lunes de la 11.ª semana de clases en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar. De ser aprobada la solicitud, el alumno tendr&aacute; hasta el mi&eacute;rcoles de esa misma semana para recoger la carta de aceptaci&oacute;n y firmar el acuse correspondiente. <strong>De no presentarse en dicho plazo, se dar&aacute; por hecha la renuncia t&aacute;cita al cambio autorizado.</strong></div>
		  <div>&nbsp;</div>';
    } else {
        $cfgDest = $unidadesConfig[$licd_u] ?? $unidadesConfig[1];
        $urlUbic = esUrlSegura($cfgDest['url_ubic']) ? $cfgDest['url_ubic'] : '#';
        echo '<i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Resultados y conclusi&oacute;n del tr&aacute;mite</strong><div>&nbsp;</div><div class="text-balance ms-12">Consulta los resultados en la Coordinaci&oacute;n de Servicios Escolares de la Unidad solicitada.</div>
		  <div>&nbsp;</div>
          <div class="text-balance ms-12"><a class="btn-solid theme-primary btn-lg" role="button" href="' . $esc($urlUbic) . '" target="_self">Unidad ' . $esc($cfgDest['nombre']) . '</a></div>';
    }
    echo '<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
         <div class="col-12 texto-rojo" align="center"><h4><strong>Consideraciones importantes</strong></h4></div>
        <div>&nbsp;</div>
		<div class="text-balance ms-12">
		<ul>
         <li>Para solicitar el cambio de carrera hacia la Unidad Cuajimalpa, Iztapalapa, Lerma o Xochimilco (dentro de la misma divisi&oacute;n), la persona interesada deber&aacute; realizar el tr&aacute;mite y consultar los requisitos, fechas y horarios en la Coordinaci&oacute;n de Sistemas Escolares de la Unidad correspondiente.</li><div>&nbsp;</div>
		 <li>La aprobaci&oacute;n de la solicitud —ya sea para cambio de carrera en la misma divisi&oacute;n y unidad, o a otra divisi&oacute;n dentro de la misma unidad— est&aacute; sujeta a la evaluaci&oacute;n de las coordinaciones de estudios, a la disponibilidad de cupo en la carrera solicitada y a que el alumnado cumpla con los requisitos acad&eacute;micos establecidos por cada Divisi&oacute;n Acad&eacute;mica.</li><div>&nbsp;</div>
		 <li>El cambio de carrera aprobado se registrar&aacute; al concluir la carga de actas de evaluaci&oacute;n de recuperaci&oacute;n del trimestre lectivo y entrar&aacute; en vigor a partir del proceso de reinscripci&oacute;n al siguiente trimestre.</li><div>&nbsp;</div>
		 <li>Bajo ninguna circunstancia se recibir&aacute;n solicitudes extempor&aacute;neas ni aquellas que incumplan los requisitos establecidos.</li><div>&nbsp;</div>
		 <li>Al efectuar el cambio de licenciatura, no se reiniciar&aacute; el plazo de 10 años fijado en la Legislaci&oacute;n Universitaria para concluir el plan de estudios.</li><div>&nbsp;</div>
		 <li>Los cambios aprobados para las carreras de la Divisi&oacute;n de Ciencias y Artes para el Diseño (CyAD) se asignar&aacute;n &uacute;nicamente en el turno vespertino.</li><div>&nbsp;</div>
		 <li>Quienes hayan obtenido la aprobaci&oacute;n de su cambio podr&aacute;n solicitar la acreditaci&oacute;n de estudios (procedimiento que determina la correspondencia acad&eacute;mica del contenido de las unidades de enseñanza-aprendizaje entre los planes y programas de la Universidad). Los requisitos para solicitar dicho tr&aacute;mite se pueden consultar en la siguiente p&aacute;gina:</li><div>&nbsp;</div>
        </ul>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/acreditacion-de-estudios/" target="_blank" rel="noopener noreferrer">Acreditaci&oacute;n de Estudios</a>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>
         <div class="col-12 texto-rojo" align="center"><h4><strong>Normatividad</strong></h4></div>
        <div>&nbsp;</div>
		<div class="text-balance ms-12">
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20del%20Alumnado" target="_blank" rel="noopener noreferrer">Reglamento del Alumnado</a>
		<div>&nbsp;</div>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a>
		<div>&nbsp;</div>
		<a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Revalidación,%20Establecimiento%20de%20Equivalencias%20y%20Acreditación%20de%20Estudios" target="_blank" rel="noopener noreferrer">Reglamento de Revalidación, Establecimiento de Equivalencias y Acreditacion de Estudios</a>
		</div>
		<div>&nbsp;</div>
			<hr class="my-4">
			<div>&nbsp;</div>';
}