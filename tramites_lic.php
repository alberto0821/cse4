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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="tramites_lic.php">Tr&aacute;mites</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Tr&aacute;mites de licenciatura </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Inscripci&oacute;n, Reinscripci&oacute;n y Renuncia (En L&iacute;nea)</strong>
        <div class="lg:d-flex justify-content-evenly align-items-center mt-4" align="center">
          <div class="btn-group btn-group-divider w-100 p-4 m-3" role="group" aria-label="Solid example"> <a class="w-100 btn-subtle theme-primary btn-lg" role="button" href="./guias/grecu.pdf" target="_blank" rel="noopener noreferrer">Infograf&iacute;a</a> <a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/infrecu.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a: Inscripci&oacute;n a evaluaci&oacute;n de recuperaci&oacute;n (hasta 2 UEAs)</a> </div>
          <div class="btn-group btn-group-divider w-100 p-4 m-3" role="group" aria-label="Solid example"> <a class="w-100 btn-subtle theme-primary btn-lg" role="button" href="./guias/infrein.pdf" target="_blank" rel="noopener noreferrer">Infograf&iacute;a</a> <a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/grein.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a: Reincripci&oacute;n al siguiente trimestre (con o sin UEA)</a> </div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center  mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/grein.pdf" target="_blank" rel="noopener noreferrer">Alta, Baja y Cambio de UEA-Grupo</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/grenu.pdf" target="_blank" rel="noopener noreferrer">Renuncia a una sola UEA</a></div>
        </div>
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Expedici&oacute;n de Documentos Oficiales</strong>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center"> 
          <!---------------->
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./credencial_lic.php" target="_self">Credencial</a></div>
          <!---------------->
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./constancias_lic.php" target="_self">Constancias de Estudios</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-danger btn-lg" role="button" href="./guias/g_certificado_parcial.pdf" target="_blank" rel="noopener noreferrer">Certificado Parcial de Estudios</a></div>
        </div>
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Trayectoria y Cambios Acad&eacute;micos</strong>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./cambiolic.php" target="_self">Cambio de Carrera, Divisi&oacute;n y/o Unidad</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./dedicacion.php" target="_self">Cambio de Tiempo de Dedicaci&oacute;n</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./idioma.php" target="_self">Registro de Idioma</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./area.php" target="_self">Registro de &aacute;rea de Concentraci&oacute;n</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./rectificacion_lic.php" target="_self">Rectificaci&oacute;n de Calificaciones</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./revision_lic.php" target="_self">Revisi&oacute;n de Calificaciones</a> </div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./turno.php" target="_self">Cambio de turno</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./personales_lic.php" target="_self">Actualizaci&oacute;n de datos personales</a> </div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./quinta.php" target="_self">Quinta Oportunidad</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./renuncia_exp.php" target="_self">Renuncia Expresa a la UAM</a></div>
        </div>
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Movilidad Acad&eacute;mica</strong>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="btn-group btn-group-divider w-100 p-4 m-3" role="group" aria-label="Solid example"> <a class="w-100 btn-subtle theme-primary btn-lg" role="button" href="https://cga.azc.uam.mx/movilidad_uam/" target="_blank" rel="noopener noreferrer">Alumnado UAM</a> <a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://cga.azc.uam.mx/movilidad_uam/" target="_blank" rel="noopener noreferrer">Participantes Externos</a> </div>
        </div>
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Tr&aacute;mites Especiales</strong>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./prorroga_lic.php" target="_self">Prorroga para Terminar Estudios</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./reingreso_lic.php" target="_self">Reingreso por m&aacute;s de seis trimestres de inactividad</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./imss_alta_lic.php" target="_self">Alta del Seguro para el Alumnado (IMSS)</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./imss_baja_lic.php" target="_self">Baja del Seguro para el Alumnado (IMSS)</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./segunda_lic.php" target="_self">Segunda licenciatura</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./ayuda_economica.php" target="_self">Ayuda econ&oacute;mica (trabajadores UAM)</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/proc-actualizar-datos-cambio-genero/" target="_self">Actualizaci&oacute;n de datos por cambio de g&eacute;nero</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="#" target="_self">#</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/acreditacion-de-estudios/" target="_blank" rel="noopener noreferrer">Acreditaci&oacute;n de Estudios</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/establecimiento-de-equivalencias/" target="_blank" rel="noopener noreferrer">Establecimiento de Equivalencias</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/revalidacion-de-estudios/" target="_blank" rel="noopener noreferrer">Revalidaci&oacute;n de Estudios</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./experiencia_laboral.php" target="_blank" rel="noopener noreferrer">Conclusi&oacute;n de Creditos por Experiencia Laboral</a> </div>
        </div>
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <div class="text-balance ms-6"><strong>Nota:</strong> Los ex alumnos que por alguna raz&oacute;n no terminaron su licenciatura, solo podr&aacute;n solicitar el certificado parcial.</div>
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
          <div class="col-12 texto-rojo">Coordinaciones de Servicios Escolares</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="https://cse.azc.uam.mx/" target="_blank" rel="noopener noreferrer">Azcapotzalco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-success btn-lg" style="background-color: #57A519; border-color:  #57A519;" role="button" href="https://cse.izt.uam.mx/" target="_blank" rel="noopener noreferrer">Iztapalapa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" style="background-color: #0072CE; border-color:  #0072CE;" role="button" href="https://escolares.xoc.uam.mx/" target="_blank" rel="noopener noreferrer">Xochimilco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #F08200; border-color: #F08200;" role="button" href="https://www.cua.uam.mx/servicios/sistemas-escolares" target="_blank" rel="noopener noreferrer">Cuajimalpa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" style="background-color: #AD25A8; border-color: #AD25A8;" role="button" href="https://www.ler.uam.mx/UAML_Comunidad/cse/" target="_blank" rel="noopener noreferrer">Lerma</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Direcci&oacute;n de Sistemas Escolares</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-inverse btn-lg" style="background-color: #000; border-color: #000;" role="button" href="https://dse.uam.mx/" target="_blank" rel="noopener noreferrer">DSE</a> </div>
      </div>
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>