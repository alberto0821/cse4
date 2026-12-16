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
      <h3 class="pb-4 mb-4 border-bottom subtitulo-rojo"> Movilidad Estudiantil (Alumnado) </h3>
      <div>&nbsp;</div>
      <div>La movilidad saliente es un mecanismo que permite al alumnado de nuestra universidad cursar parte de sus estudios en otra institución de educación superior (nacional o extranjera). Su objetivo es cubrir créditos del plan de estudios o realizar actividades de investigación, asegurando el reconocimiento institucional de las actividades académicas cursadas en el destino.</div>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Estar inscrito en el año escolar vigente y haber cursado unidades de enseñanza-aprendizaje (UEA) en el trimestre inmediato anterior a la presentación de la solicitud.
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Haber cubierto al menos el <strong>50% de los créditos académicos</strong> del plan de estudios correspondiente.
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Contar con un <strong>promedio mínimo de 8.0 (ocho punto cero).</strong>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Obtener la autorización conforme a las modalidades establecidas por el Consejo Divisional.
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Cumplir con los demás requisitos indicados en:
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Planes y programas de estudio.</li>
            <li>Convenios interinstitucionales.</li>
            <li>Normas de las instituciones de educación superior (IES) o centros de investigación receptores.</li>
            <li>Los lineamientos de la red de movilidad, asociación o consorcio correspondiente (si aplica).</li>
          </ul>
        </div>
        <!------------------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Proceso del Tr&aacute;mite</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Fase 1: Preparaci&oacute;n y Solicitud</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Consultar la convocatoria:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Ingresa a <a href="https://vinculacion.uam.mx/#gsc.tab=0" style="color: crimson;" target="_blank" rel="noopener noreferrer">vinculacion.uam.mx</a> (en la sección Movilidad, parte superior) para revisar las instituciones participantes, su oferta académica y los requisitos de cada organismo. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Revisar lineamientos divisionales:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Consulta la normativa de movilidad académica específica de tu División. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Asesoría académica:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Acércate a tu coordinador(a) de estudios para evaluar las mejores opciones (puedes elegir hasta 3 universidades de las publicadas en la convocatoria). </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Contacto institucional:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Establece comunicación con la institución de destino de tu interés. </div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Programa de trabajo:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Elabora una propuesta con las materias o actividades académicas que deseas cursar. </div>
        <div>&nbsp;</div>
        <i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Visto bueno divisional:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Presenta el programa al coordinador(a) de tu licenciatura para definir los créditos revalidables en la UAM-A y obtener su aprobación. </div>
        <div>&nbsp;</div>
        <i class="bi bi-7-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entrega de expediente:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Presenta tu solicitud con las autorizaciones correspondientes ante la oficina de Movilidad Divisional para la validación y recepción de documentos. </div>
        <!----------------->
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> <strong>Contacto por División:</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li><strong>CBI: </strong>
                <div>&nbsp;</div>
                <div class="text-balance ms-12"> <strong>Lic. Ma. Antonieta Ortega Rodríguez</strong></br>
                  <strong>Pag&iacute;na WEB: </strong><a href="https://cdvin.azc.uam.mx/cdvin/Movilidad.html" style="color: crimson;" target="_blank" rel="noopener noreferrer">Movilidad CBI</a> </br>
                  <strong>Correo electr&oacute;nico: </strong><a href="mailto:maor@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">maor@azc.uam.mx</a> </br>
                  <strong>Telefonos: </strong><a href="tel:(52) 55-5318-9000" style="color: crimson;">55-5318-9000</a> ext. 9006 y 9538</br>
                  <strong>Edificio: </strong>H, 3er piso. </div>
                <div>&nbsp;</div>
              </li>
              <li><strong>CSH:</strong>
                <div>&nbsp;</div>
                <div class="text-balance ms-12"> <strong>Lic. Sandy Magali Olvera Sánchez</strong></br>
                  <strong>Pag&iacute;na WEB: </strong><a href="https://vinculaciondcsh.azc.uam.mx/" style="color: crimson;" target="_blank" rel="noopener noreferrer">vinculaciondcsh.azc.uam.mx</a> </br>
                  <strong>Correo electr&oacute;nico: </strong><a href="mailto:movilidaddcsh@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">movilidaddcsh@azc.uam.mx</a> </br>
                  <strong>Facebook: </strong><a href="https://www.facebook.com/share/1EHz2kvwgf/" style="color: crimson;" target="_blank" rel="noopener noreferrer">Digital DCSH</a></br>
                  <strong>Telefonos: </strong><a href="tel:(52) 55-5318-9438" style="color: crimson;">55-5318-9438</a>, <a href="tel:(52) 55-5318-9000" style="color: crimson;">55-5318-9000</a> ext. 2166</br>
                  <strong>Edificio: </strong> K-002 planta baja. </div>
                <div>&nbsp;</div>
              </li>
              <li><strong>CAD: </strong></li>
            </ul>
          </div>
        </div>
        <!------------------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Fase 2: Durante y Después de la Estancia</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Reinscripción:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Cubre las cuotas de reinscripción en la UAM-A durante cada trimestre que dure tu movilidad y realiza la reinscripción en blanco a través del sistema web, siguiendo el instructivo de Sistemas Escolares.
          <div>&nbsp;</div>
          <a class="w-10 btn-solid theme-primary btn-lg" role="button" href="./guias/grein.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Estancia:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Realiza la movilidad estudiantil en la institución receptora. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Registro de calificaciones:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Al finalizar, entrega tus constancias de calificaciones a tu Oficina de Movilidad Divisional para la acreditación oficial de las materias. </div>
        <!------------------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Información Adicional</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 1rem;"></i>&emsp;<strong>Costo:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Sin costo. </div>
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 1rem;"></i>&emsp;<strong>Fechas del trámite:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Las convocatorias se publican ordinariamente en los periodos de enero-febrero y agosto-septiembre. Puedes consultarlas en el portal <a href="https://vinculacion.uam.mx/#gsc.tab=0" style="color: crimson;" target="_blank" rel="noopener noreferrer">vinculacion.uam.mx</a> o directamente en tu Oficina de Movilidad Divisional. </div>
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
          <div class="col-12 texto-rojo">Informaci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-inverse btn-lg" style="background-color: #000; border-color: #000;" role="button" href="https://vinculacion.uam.mx/#gsc.tab=0" target="_blank" rel="noopener noreferrer">Vinculaci&oacute;n</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-inverse btn-lg" style="background-color: #000; border-color: #000;" role="button" href="https://vinculacion.uam.mx/#gsc.tab=0" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="https://vinculaciondcsh.azc.uam.mx/" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-inverse btn-lg" style="background-color: #000; border-color: #000;" role="button" href="https://vinculacion.uam.mx/#gsc.tab=0" target="_blank" rel="noopener noreferrer">CAD</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Contactos</div>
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