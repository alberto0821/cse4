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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Segunda licenciatura</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Inscripci&oacute;n a una segunda licenciatura </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones Previas</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> Tr&aacute;mite para solicitar la inscripci&oacute;n y cursar una segunda licenciatura tras haber concluido una primera carrera en la UAM. </li>
          <div>&nbsp;</div>
          <li> Las solicitudes se reciben &uacute;nicamente entre la 4.ª y la 6.ª semana de clases del trimestre previo al que se desea ingresar. </li>
        </ul>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> Haber concluido una primera licenciatura en la Universidad Aut&oacute;noma Metropolitana. </li>
          <div>&nbsp;</div>
          <li> Contar con el t&iacute;tulo de la primera licenciatura. </li>
          <div>&nbsp;</div>
          <li> Tener un n&uacute;mero de calificaciones MB igual o mayor al de calificaciones S, o bien haber obtenido B en todas las unidades de enseñanza-aprendizaje acreditadas. </li>
          <div>&nbsp;</div>
          <li> No estar inscrito actualmente en ning&uacute;n plan de estudios de licenciatura o posgrado de la UAM. </li>
          <div>&nbsp;</div>
          <li> Solicitar una segunda carrera que pertenezca a la misma Divisi&oacute;n Acad&eacute;mica en la que se concluy&oacute; la primera. </li>
          <div>&nbsp;</div>
          <li> Cubrir el pago del tr&aacute;mite. </li>
          <div>&nbsp;</div>
        </ul>
        <!---------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!--------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Documentaci&oacute;n requerida</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> Formato de solicitud llenado en computadora.
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/segunda_licenciatura.pdf" target="_blank" rel="noopener noreferrer">Segunda licenciatura</a> </li>
          <div>&nbsp;</div>
          <li> Comprobante de pago realizado. </li>
          <div>&nbsp;</div>
          <li> T&iacute;tulo profesional y certificado total de estudios de la primera licenciatura (original para cotejo y dos copias). </li>
          <div>&nbsp;</div>
          <li> Carta de exposici&oacute;n de motivos dirigida al secretario o a la secretaria acad&eacute;mica de la Divisi&oacute;n correspondiente. Esta carta debe especificar:
            <div>&nbsp;</div>
            <ul>
              <li> matr&iacute;cula </li>
              <div>&nbsp;</div>
              <li> unidad acad&eacute;mica </li>
              <div>&nbsp;</div>
              <li> carrera concluida </li>
              <div>&nbsp;</div>
              <li> segunda carrera solicitada </li>
              <div>&nbsp;</div>
              <li> motivos para cursarla </li>
            </ul>
          </li>
        </ul>
        <!---------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!--------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Llenar la solicitud:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Descargar el formato y completalo en computadora.
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/segunda_licenciatura.pdf" target="_self">Segunda Licenciatura</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Realizar el pago:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Pagar $34.00 (solicitantes nacionales) o $170.00 (solicitantes extranjeros) en la Caja de la Unidad (edificio C, tercer piso), entre la 4.ª y la 6.ª semana de clases del trimestre previo al inicio de la segunda carrera.</div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entregar documentos en Registro Escolar:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Presentar en la Secci&oacute;n de Registro Escolar la solicitud pagada, el original y dos copias del t&iacute;tulo y certificado total de estudios, y la carta de exposici&oacute;n de motivos.</div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entregar copia a la Divisi&oacute;n Acad&eacute;mica:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Entregar una copia de toda la documentaci&oacute;n anterior en la Divisi&oacute;n Acad&eacute;mica correspondiente.</div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Consultar dictamen: </strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Acudir a la Secci&oacute;n de Registro Escolar en la 10.ª semana de clases del trimestre en que se realiz&oacute; el tr&aacute;mite para conocer si la solicitud fue aprobada.</div>
        <div>&nbsp;</div>
        <i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Completar el ingreso (&uacute;nicamente si la solicitud fue aceptada):</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> Recibir en la Secci&oacute;n de Registro Escolar la matr&iacute;cula asignada para la segunda carrera, la contraseña de acceso al m&oacute;dulo de informaci&oacute;n escolar y los datos (fecha y procedimiento) para la reinscripci&oacute;n conforme al calendario escolar y la gu&iacute;a de reinscripci&oacute;n. </li>
            <div>&nbsp;</div>
            <li> Realizar el tr&aacute;mite de acreditaci&oacute;n de estudios en:
              <div>&nbsp;</div>
              <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/acreditacion-de-estudios/" target="_blank" rel="noopener noreferrer">Acreditaci&oacute;n de Estudios</a> </li>
            <div>&nbsp;</div>
            <li> Revisar los art&iacute;culos 58 y 60 del Reglamento de Estudios Superiores de la UAM (RESUAM). </li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Normativa</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Art&iacute;culo 76 del Reglamento de Estudios Superiores de la Universidad Aut&oacute;noma Metropolitana (RESUAM).
          <div>&nbsp;</div>
          <a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </div>
        <!-------------------------------> 
        <!---------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!--------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Informes de Contacto y Atenci&oacute;n</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> <strong>Ubicaci&oacute;n de entrega</strong>
            <div>&nbsp;</div>
            Ventanillas de la Coordinaci&oacute;n de Sistemas Escolares (CSE). Edificio "t" planta baja. </li>
          <div>&nbsp;</div>
          <li> <strong>Tel&eacute;fono</strong>
            <div>&nbsp;</div>
            <a href="tel:(52) 55-5318-9291" style="color: crimson;">55-5318-9291</a> </li>
          <div>&nbsp;</div>
          <li> <strong>Horario de atenci&oacute;n</strong>
            <div>&nbsp;</div>
            Lunes a viernes (d&iacute;as h&aacute;biles): 10:00 a 14:00 y 15:00 a 18:00 horas. </li>
          <div>&nbsp;</div>
          <li> <strong>Correo electr&oacute;nico</strong>
            <div>&nbsp;</div>
            <a href="mailto:secesc@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">secesc@azc.uam.mx</a> </li>
        </ul>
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
          <div class="col-12 texto-rojo">Gu&iacute;a</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_segunda_lic.pdf" target="_self">Segunda licenciatura</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Formato</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/segunda_licenciatura.pdf" target="_self">Segunda Licenciatura</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Acreditaci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/acreditacion-de-estudios/" target="_self">de estudios</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Contacto</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:secser@azc.uam.mx" target="_blank" rel="noopener noreferrer">secser@azc.uam.mx</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Legislaci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_self">Reglamento</a>
          <div>&nbsp;</div>
          <hr class="my-4">
        </div>
      </div>
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>