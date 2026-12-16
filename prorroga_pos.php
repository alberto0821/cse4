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
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Pos</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_pos.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Pr&oacute;rroga</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Pr&oacute;rroga para Conclusi&oacute;n de Estudios de Posgrado </h3>
      <article class="blog-post">
        <div>&nbsp;</div>
        <!-------------------------------> 
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Plazos de duraci&oacute;n y permanencia en posgrado</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> <strong>Plazo m&aacute;ximo: </strong>Ser&aacute; el doble de la duraci&oacute;n normal prevista en el plan de estudios, contado a partir de la primera inscripci&oacute;n. </li>
            <div>&nbsp;</div>
            <li> <strong>Permanencia m&iacute;nima: </strong>Ser&aacute; de tres trimestres para maestr&iacute;a y de seis trimestres para doctorado.</li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <!-----------------> 
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Pr&oacute;rrogas en cursos de actualizaci&oacute;n</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Cuando razones de fuerza mayor impidan cumplir con el calendario propuesto, la persona titular de la direcci&oacute;n de divisi&oacute;n podr&aacute; prorrogar la duraci&oacute;n prevista en el programa por &uacute;nica ocasi&oacute;n, debiendo informar al consejo divisional en la sesi&oacute;n siguiente. </div>
        <!----------------->
        <div>&nbsp;</div>
        <!-----------------> 
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Interrupci&oacute;n de estudios y revalidaciones (plazo vigente)</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Quienes hayan interrumpido sus estudios sin que haya vencido el plazo m&aacute;ximo podr&aacute;n readquirir la calidad de alumnado, pero deber&aacute;n sujetarse al plan de estudios vigente a la fecha de su reingreso.</li>
            <div>&nbsp;</div>
            <li>Las personas aspirantes o el alumnado que soliciten revalidaci&oacute;n, establecimiento de equivalencias o acreditaci&oacute;n de estudios y hayan dejado de estudiar por m&aacute;s de dos años, deber&aacute;n aprobar un examen de conjunto de las unidades de enseñanza-aprendizaje (UEA) acreditadas, seg&uacute;n lo establezca el consejo divisional correspondiente. Con base en el resultado, dicho consejo determinar&aacute; los contenidos del plan de estudios que falten por acreditar.</li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <!-----------------> 
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Requisitos para readquirir la calidad de alumnado en posgrado</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Quien no haya concluido sus estudios en el plazo m&aacute;ximo establecido, o los haya interrumpido, podr&aacute; readquirir la calidad de alumnado previa autorizaci&oacute;n del consejo divisional correspondiente, cumpliendo con lo siguiente:
          <div>&nbsp;</div>
          <ul>
            <li><strong>Solicitud: </strong>Presentar un escrito debidamente fundado ante el consejo divisional.</li>
            <div>&nbsp;</div>
            <li><strong>Evaluaci&oacute;n por interrupci&oacute;n prolongada: </strong>Si los estudios se interrumpieron por m&aacute;s de seis trimestres lectivos consecutivos, aprobar un examen de conjunto de las UEA acreditadas o la exposici&oacute;n de avances de la id&oacute;nea comunicaci&oacute;n de resultados o tesis, seg&uacute;n determine el consejo divisional.</li>
            <div>&nbsp;</div>
            <li><strong>Requisitos adicionales por vencimiento de plazo: </strong>En caso de haber vencido el plazo m&aacute;ximo, la solicitud deber&aacute; presentarse dentro de los seis trimestres lectivos siguientes a dicho vencimiento, acompañada de:</li>
            <div>&nbsp;</div>
            <ol>
              <li>Curr&iacute;culum vitae que acredite actividades acad&eacute;micas de docencia e investigaci&oacute;n. </li>
              <div>&nbsp;</div>
              <li>Certificado parcial o total de estudios de especializaci&oacute;n, maestr&iacute;a o doctorado. </li>
              <div>&nbsp;</div>
              <li>Informe sobre los avances en la id&oacute;nea comunicaci&oacute;n de resultados o tesis, en su caso. </li>
              <div>&nbsp;</div>
              <li>Calendario de actividades que demuestre los tiempos y necesidades para concluir el plan de estudios. </li>
              <div>&nbsp;</div>
              <li>Los dem&aacute;s documentos que solicite el consejo divisional. </li>
              <div>&nbsp;</div>
            </ol>
          </ul>
        </div>
        <!-----------------> 
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Criterios de resoluci&oacute;n y condiciones del nuevo plazo</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Criterios de evaluaci&oacute;n: </strong>Al resolver las solicitudes, el consejo divisional considerar&aacute;:</li>
            <div>&nbsp;</div>
            <ol>
              <li>El cupo de la licenciatura o posgrado. </li>
              <div>&nbsp;</div>
              <li>Los contenidos del plan de estudios vigente a la fecha de reingreso. </li>
              <div>&nbsp;</div>
              <li>Lo previsto en los convenios celebrados con las instituciones (en especialidades cl&iacute;nicas o cursos de alta especialidad m&eacute;dica). </li>
              <div>&nbsp;</div>
            </ol>
            <li><strong>Plazo y car&aacute;cter de la resoluci&oacute;n: </strong>El consejo divisional procurar&aacute; resolver en un m&aacute;ximo de un trimestre. Su resoluci&oacute;n ser&aacute; inapelable.</li>
            <div>&nbsp;</div>
            <li><strong>Duraci&oacute;n y l&iacute;mite del nuevo plazo: </strong>En posgrado, el nuevo plazo no exceder&aacute; la duraci&oacute;n normal prevista en el plan de estudios y se autorizar&aacute; por &uacute;nica vez.</li>
            <div>&nbsp;</div>
            <li><strong>Reconocimiento acad&eacute;mico: </strong>A quien se le autorice un nuevo plazo para concluir sus estudios se le reconocer&aacute;n sus antecedentes acad&eacute;micos y escolares conforme a la resoluci&oacute;n del consejo divisional.</li>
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
        <div class="text-balance ms-12"> Art&iacute;culos 58 al 70 del Reglamento de Estudios Superiores (RES).
          <div>&nbsp;</div>
          <a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </div>
        <!-------------------------------> 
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_certificado_parcial.pdf" target="_blank" rel="noopener noreferrer">Certificado parcial</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="mailto:magp@azc.uam.mx" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="mailto:tramitesescolaresdcsh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" role="button" href="mailto:mmb@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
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