<?php
declare(strict_types=1);

require_once __DIR__ . "/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

// Detectar nivel relativo respecto a la raíz del sitio (1 si err_reg.php está en /conex/, 0 si está en raíz)
$niv      = (basename(__DIR__) === 'conex') ? 1 : 0;
$rutaRaiz = obtener_ruta_nivel($niv);

// -- Recuperar y sanear parámetros GET -- //
$intCodErr = filter_input(INPUT_GET, 'ErrCode', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
$tipo      = filter_input(INPUT_GET, 'Tipo', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);

$matRaw  = trim((string)($_GET["Mat"] ?? ""));
$credRaw = trim((string)($_GET["Cred"] ?? ""));
$pagRaw  = trim((string)($_GET["Pag"] ?? ""));

// Validar matrícula (solo alfanumérico corto) y créditos (numérico)
$mat  = preg_match('/^[a-zA-Z0-9]{1,20}$/', $matRaw) ? $matRaw : '';
$cred = preg_match('/^\d{1,5}$/', $credRaw) ? $credRaw : '';

// Evitar Open Redirect y normalizar rutas relativas cuando err_reg.php reside en /conex/
$pagDefault = ($niv === 1) ? '../admin/index.php' : 'index.php';
$pagValida  = $pagDefault;

if ($pagRaw !== '') {
    $pagSinPrefijo = preg_replace('/^(\.\.\/)+/', '', $pagRaw);
    if ($pagSinPrefijo !== null && esUrlSegura($pagSinPrefijo)) {
        if ($niv === 1 && !preg_match('/^https?:\/\//i', $pagSinPrefijo)) {
            $pagValida = $rutaRaiz . ltrim($pagSinPrefijo, './');
        } else {
            $pagValida = $pagSinPrefijo;
        }
    }
}

$esc      = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$imprimir = 0;

// -- Mensajes de Error -- //
switch ($intCodErr) {
    case 1:
        $strMsgErr = "YA SE ENCUENTRA INSCRITO AL EXAMEN SELECCIONADO.<br>
                      VERIFIQUE EN SU CUENTA DE CORREO LA CONFIRMACIÓN DE INSCRIPCIÓN.";
        break;
    case 2:
        $strMsgErr = "YA SE ENCUENTRA INSCRITO A UN EXAMEN PARA ESTE PROCESO.<br>
                      SOLO PUEDE INSCRIBIRSE A UN SOLO EXAMEN.<br>
                      VERIFIQUE EN SU CUENTA DE CORREO LA CONFIRMACIÓN DE INSCRIPCIÓN.";
        break;
    case 3:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO EXISTE.";
        break;
    case 4:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> ES DE POSGRADO.";
        break;
    case 5:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO PERTENECE A LA DIVISIÓN DE CSH.";
        break;
    case 6:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO PERTENECE A LA DIVISIÓN DE CyAD.";
        break;
    case 7:
        $strMsgErr = "EL CUPO YA ESTÁ AGOTADO PARA EL EXAMEN SELECCIONADO.";
        break;
    case 8:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO ES DE LA LICENCIATURA EN SOCIOLOGÍA.";
        break;
    case 9:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO ESTÁ ACTIVO EN EL TRIMESTRE ACTUAL (" . $esc((string)($nomTrimAct ?? '')) . ").";
        break;
    case 10:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> YA TIENE EL PLAN DE ESTUDIOS ACREDITADO,<br>
                      POR LO QUE DEBE INSCRIBIRSE COMO EGRESADO.";
        break;
    case 11:
        $strMsgErr = "NO CUBRES EL NÚMERO DE CRÉDITOS SUFICIENTES (" . $esc($cred) . ") PARA TU REGISTRO.";
        break;
    case 12:
        $strMsgErr = "EL NÚMERO DE REGISTRO NO EXISTE O CONTRASEÑA INCORRECTA.";
        $imprimir  = 1;
        break;
    case 13:
        $strMsgErr = "USTED HA INTENTADO REGISTRARSE DE FORMA NO PERMITIDA.";
        break;
    case 14:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO TIENE EL PLAN DE ESTUDIOS ACREDITADO,<br>
                      POR LO QUE DEBE INSCRIBIRSE COMO ALUMNO.";
        break;
    case 15:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO TIENE REGISTRO EN ESTE PERÍODO.";
        break;
    case 16:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO ES DE LICENCIATURA DE CBI.";
        break;
    case 17:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> NO ES DE POSGRADO DE CBI.";
        break;
    case 18:
        $strMsgErr = "EL NÚMERO DE MATRÍCULA <b>" . $esc($mat) . "</b> ES DE LICENCIATURA.";
        break;
    case 100:
        $strMsgErr = "OCURRIO UN ERROR AL PROCESAR LA CONSULTA EN LA BD.";
        break;
    case 101:
        $strMsgErr = "NO HAY RESULTADOS QUE MOSTRAR.";
        break;
    case 110:
        $strMsgErr = "NO HAY ALUMNOS INSCRITOS EN EL GRUPO.";
        break;
    default:
        $strMsgErr = "HA OCURRIDO UN ERROR INESPERADO. POR FAVOR INTENTE DE NUEVO.";
}

// Reconstruir menú únicamente si existe una sesión autenticada válida mediante la función centralizada
$sesionInfo   = verificar_sesion_cse($niv, [], false);
$menuAgrupado = [];

if ($sesionInfo['valida']) {
    foreach ($sesionInfo['menu'] as $secId => $seccion) {
        $itemsAjustados = [];
        foreach ($seccion['items'] as $item) {
            $urlItem = $item['url'];
            if ($niv === 1 && $urlItem !== '#' && !preg_match('/^https?:\/\//i', $urlItem)) {
                $urlItem = $rutaRaiz . ltrim($urlItem, './');
            }
            $itemsAjustados[] = [
                'nombre' => $item['nombre'],
                'url'    => $urlItem !== '' ? $urlItem : '#',
                'icono'  => $item['icono'],
            ];
        }
        $menuAgrupado[$secId] = [
            'nombre' => $seccion['nombre'],
            'items'  => $itemsAjustados,
        ];
    }
}

// Configuración de la vista según el tipo
$claseTitulo = "subtitulo-rojo";
$claseBoton  = "w-25 btn-solid theme-danger";
$accionForm  = $esc($pagValida);

if ($tipo !== 0) {
    $tipoMenu = !empty($menuAgrupado) ? 1 : 0;
    echo pcse($niv, $tipoMenu, (string)($_SESSION['csrf_token'] ?? ''), $menuAgrupado, $cspNonce);
}
?>
<div class="<?= ($tipo === 0) ? 'row g-3' : 'contenido-int' ?>">
    <div class="row" align="center">
        <div class="<?= $claseTitulo ?>">Aviso</div>
   <div>&nbsp;</div>
      <i class="bi bi-exclamation-triangle fg-danger" style="font-size: 5rem;"></i>
         <div>&nbsp;</div>
        <div>
            <?= $strMsgErr ?>
        </div>
        <div>&nbsp;</div>   
        <div>
            <a href="<?= $accionForm ?>" class="<?= $claseBoton ?>" role="button">
                <i class="bi bi-arrow-left-square"></i>&nbsp;Regresar
            </a>
        </div>
    </div>
	<div>&nbsp;</div>
</div>
<?php 
if ($tipo !== 0) {
    echo fcse($niv, 0);
}
?>