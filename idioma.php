<?php
declare(strict_types=1);

require_once __DIR__ . "/conex/lib.php";

// Iniciar sesión segura, generar nonce CSP y enviar cabeceras de seguridad antes de cualquier salida
iniciar_sesion_segura();
$cspNonceRaw = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonceRaw);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$csrfTokenRaw = (string)($_SESSION['csrf_token'] ?? '');
echo pcse(0, 0, $csrfTokenRaw, [], $cspNonceRaw);
?>
<div class="contenido-int">
  <div>&nbsp;</div>
  <div class="row g-5">
    <div class="md:col-9"> 
      <!----------------->
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="index.php">CSE</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Lic</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_lic.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Cambio de carrera, divisi&oacute;n y/o unidad </a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Registro de constancia de idioma nivel III o superior emitida por CELEX</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Divisi&oacute;n de Ciencias B&aacute;sicas e Ingenier&iacute;a (CBI)</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Requisito:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Constancia de idioma con nivel A2 o superior para iniciar el tr&aacute;mite de titulaci&oacute;n.</div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Procedimiento:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Si acreditaste el Nivel III o superior de los cursos impartidos por la Coordinaci&oacute;n de Lenguas Extranjeras:
          <div>&nbsp;</div>
          <ol>
            <li>Descarga tu constancia en el enlace de calificaciones.</li>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://administracioncelex.azc.uam.mx/calificaciones/" target="_blank" rel="noopener noreferrer">Calificaciones CELEX</a>
            <div>&nbsp;</div>
            <li>S&uacute;bela a la plataforma indicada para la gesti&oacute;n de tu t&iacute;tulo como lo indica la gu&iacute;a.</li>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a de Titulaci&oacute;n</a>
            <div>&nbsp;</div>
          </ol>
        </div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Divisi&oacute;n de Ciencias y Artes para el Diseño (CyAD)</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-success" style="font-size: 2rem;"></i>&emsp;<strong>Acreditaci&oacute;n General:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Si aprobaste el Nivel III o superior en la Coordinaci&oacute;n de Lenguas Extranjeras, tu constancia ya debe figurar registrada en el sistema.
          <div>&nbsp;</div>
          <ul>
            <li><strong>Si no aparece registrada:</strong> Desc&aacute;rgala desde la plataforma de calificaciones de CELEX y entr&eacute;gala en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar.</li>
          </ul>
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Calificaciones CELEX</a>
          <div>&nbsp;</div>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Licenciatura en Diseño Industrial:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Para liberar las siguientes 3 UEAs, se requiere contar con la constancia de idioma registrada, <strong>415 cr&eacute;ditos obligatorios y 30 cr&eacute;ditos optativos</strong>:
          <div>&nbsp;</div>
          <ul>
            <li>1403009 Desarrollo Integral de Productos I</li>
            <li>1433015 Temas de Opci&oacute;n Terminal 1 (DI)</li>
            <li>1433014 Administraci&oacute;n y Planeaci&oacute;n de Proyectos</li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Licenciatura en Diseño de Proyectos Sustentables:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Para liberar la UEA 1440039 (Seminario de Proyecto Integral), se requiere:
          <div>&nbsp;</div>
          <ul>
            <li>Presentar la constancia de idioma en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar.</li>
            <li>Acumular un m&iacute;nimo de <strong>328 cr&eacute;ditos.</strong></li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Divisi&oacute;n de Ciencias Sociales y Humanidades (CSH)</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Administraci&oacute;n, Derecho y Sociolog&iacute;a:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">El alumnado y egresados de estas licenciaturas no requieren registrar constancia de idioma para completar el plan de estudios, pero si para realizar el tr&aacute;mite de titulaci&oacute;n.
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a de Titulaci&oacute;n</a>
          <div>&nbsp;</div>
        </div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Licenciatura en Econom&iacute;a:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Condici&oacute;n especial: </strong>&uacute;nicamente se acepta el idioma ingl&eacute;s para cubrir el requisito.</li>
            <li><strong>Procedimiento: </strong>Acudir a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar para registrar el &aacute;rea de concentraci&oacute;n y presentar la constancia de Ingl&eacute;s Nivel III o superior.</li>
          </ul>
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/area_concentracion.pdf" target="_blank" rel="noopener noreferrer">&Aacute;rea de concentraci&oacute;n</a>
          <div>&nbsp;</div>
        </div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Nota sobre Continuidad Acad&eacute;mica</strong></h4>
        </div>
        <div>&nbsp;</div>
        Haber liberado el requisito de idioma o descargado la constancia no te impide seguir estudiando. Puedes continuar inscribi&eacute;ndote a los niveles posteriores conforme a las convocatorias de reinscripci&oacute;n correspondientes.
        <div>&nbsp;</div>
        
        <!-------------------------------> 
      </article>
      <div>&nbsp;</div>
      <hr class="my-4">
    </div>
    
    <!-----------------------------> 
    <!----fin----Interes-----------> 
    <!-----------------------------> 
    <!-----------------------------> 
    <!--------Divisiones-----------> 
    <!----------------------------->
    <div class="md:col-3">
      <div class="position-sticky" style="top: 2rem;">
        <div align="center">
          <div class="col-12 texto-rojo">Constancia de idioma</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://administracioncelex.azc.uam.mx/calificaciones/" target="_blank" rel="noopener noreferrer">Calificaciones CELEX</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Gu&iacute;a de Titulaci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a de Titulaci&oacute;n</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">&Aacute;rea de Concentraci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/area_concentracion.pdf" target="_blank" rel="noopener noreferrer">&Aacute;rea de Concentraci&oacute;n</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Planes de Estudio</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="https://www.uam.mx/licenciaturas/licenciaturas_por_unidad.html" target="_blank" rel="noopener noreferrer">Azcapotzalco</a> </div>
      </div>
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>