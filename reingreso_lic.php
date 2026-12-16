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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Reingreso</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Tr&aacute;mite de Recuperaci&oacute;n de la Calidad de Alumno (RCA)</br>
        (Por m&aacute;s de seis trimestres de inactividad) </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>¿A qui&eacute;n est&aacute; dirigido?</strong></h4>
        </div>
        <div>&nbsp;</div>
        <p>A estudiantes que hayan interrumpido su actividad acad&eacute;mica durante m&aacute;s de seis trimestres consecutivos, siempre que no hayan alcanzado el l&iacute;mite de 30 trimestres desde su ingreso y no se encuentren en su trimestre 29.</p>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Pasos para realizar el tr&aacute;mite</strong></h4>
        </div>
        <div>&nbsp;</div>
        <!--<i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Obtener el historial acad&eacute;mico:</strong>
        <div>&nbsp;</div>
       <div class="text-balance ms-12"> Solicita un historial acad&eacute;mico con base en la siguiente gu&iacute;a.
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/g_constancias.pdf" target="_blank" rel="noopener noreferrer">Historial Acad&eacute;mico</a> </div>
        <div>&nbsp;</div> -->
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Redactar la solicitud de reingreso:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Elabora una carta dirigida al presidente del Consejo Divisional.
          <div>&nbsp;</div>
          <ul>
            <li> <strong>Texto obligatorio a incluir:</strong> "Solicito atentamente se autorice mi reingreso a la universidad despu&eacute;s de estar ausente por m&aacute;s de seis trimestres." </li>
            <div>&nbsp;</div>
            <li> <strong>Informaci&oacute;n:</strong> Exponer las razones de tu inactividad acad&eacute;mica y la importancia que tiene para ti retomar tus estudios. </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificar los datos requeridos en la carta:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> Matr&iacute;cula. </li>
            <div>&nbsp;</div>
            <li> Nombre completo. </li>
            <div>&nbsp;</div>
            <li> Divisi&oacute;n / Licenciatura / Carrera. </li>
            <div>&nbsp;</div>
            <li> &uacute;ltimo trimestre en el que tuviste actividad acad&eacute;mica (UEAs inscritas). </li>
            <div>&nbsp;</div>
            <li> Direcci&oacute;n particular. </li>
            <div>&nbsp;</div>
            <li> Tel&eacute;fonos de contacto. </li>
            <div>&nbsp;</div>
            <li> Correo electr&oacute;nico personal / Correo electr&oacute;nico institucional </li>
            <div>&nbsp;</div>
            <li> Nombre completo y firma con tinta color azul. </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entregar documentaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Acude a la secretaria acad&eacute;mica de tu divisi&oacute;n para entregar la documentaci&oacute;n: 
          <!----------------->
          <div>&nbsp;</div>
          <div class="text-balance ms-12"> <strong>Contacto por Divisi&oacute;n:</strong>
            <div>&nbsp;</div>
            <div class="text-balance ms-12">
              <ul>
                <li><strong>CBI: </strong>
                  <div>&nbsp;</div>
                  <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a Guadalupe Alamilla Pi&ntilde;a</strong></br>
                    Correo electr&oacute;nico: <a href="mailto:mgap@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">mgap@azc.uam.mx</a> </br>
                    Tel&eacute;fono: <a href="tel:(52) 55-5318-9371" style="color: crimson;">55-5318-9371</a></br>
                    Edificio: HP, primer piso. </div>
                  <div>&nbsp;</div>
                </li>
                <li><strong>CSH:</strong>
                  <div>&nbsp;</div>
                  <div class="text-balance ms-12"> <strong>Lic. Dulce Magdalena Aguilar Guti&eacute;rrez</strong></br>
                    Correo electr&oacute;nico: <a href="mailto:tramitesescolaresdcsh@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">tramitesescolaresdcsh@azc.uam.mx</a> </br>
                    Tel&eacute;fono: <a href="tel:(52) 55-5318-9104" style="color: crimson;">55-5318-9104</a></br>
                    Edificio: H, primer piso. </div>
                  <div>&nbsp;</div>
                </li>
                <li><strong>CAD: </strong>
                  <div>&nbsp;</div>
                  <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a de los &Aacute;ngeles Z&uacute;&ntilde;iga Gonzalez</strong></br>
                    Correo electr&oacute;nico: <a href="mailto:mazg@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">mazg@azc.uam.mx</a> </br>
                    Tel&eacute;fono: <a href="tel:(52) 55-5318-9147" style="color: crimson;">55-5318-9147</a></br>
                    Edificio: H, planta baja. </div>
                </li>
              </ul>
            </div>
          </div>
          <!-------------------------------> 
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar Examen de Conjunto </strong> 
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>¿Qu&eacute; es el Examen de Conjunto?</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Es una evaluaci&oacute;n obligatoria que solo se puede presentar una vez, requerida para recuperar la calidad de alumno tras ausentarse por m&aacute;s de seis trimestres lectivos consecutivos.
          <div>&nbsp;</div>
          <ul>
            <li> <strong>Prop&oacute;sito: </strong>Evaluar la actualizaci&oacute;n de tus conocimientos sobre las Unidades de Enseñanza-Aprendizaje (UEA) previamente acreditadas y determinar si cuentas con la preparaci&oacute;n necesaria para continuar y concluir el plan de estudios. </li>
            <div>&nbsp;</div>
            <li> <strong>Aprobaci&oacute;n y acreditaci&oacute;n: </strong>Una vez aprobado el examen, se reconocer&aacute;n tus antecedentes acad&eacute;micos y &uacute;nicamente deber&aacute;s cursar y acreditar las UEA pendientes, conforme a los criterios que determine el Consejo Divisional. </li>
            <div>&nbsp;</div>
            <li> <strong>Notificaci&oacute;n: </strong> Durante el avance del tr&aacute;mite se te informar&aacute; oportunamente sobre las fechas, gu&iacute;a y detalles para la aplicaci&oacute;n del examen. </li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones e Informaci&oacute;n Importante</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> <strong>Planeaci&oacute;n del tr&aacute;mite: </strong>Este procedimiento consta de diversas etapas administrativas y acad&eacute;micas que requieren tiempo. Se recomienda iniciar las gestiones a inicios del trimestre. </li>
            <div>&nbsp;</div>
            <li> <strong>Trimestre de reincorporaci&oacute;n: </strong>El regreso a clases surte efecto en el trimestre siguiente a la emisi&oacute;n del dictamen aprobatorio, no en el trimestre en el que inicias el tr&aacute;mite. Por ello, lo aconsejable es ingresar la solicitud al inicio del trimestre previo a aquel en el que planeas retomar tus actividades acad&eacute;micas. </li>
            <div>&nbsp;</div>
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
        <div class="text-balance ms-12"> Art&iacute;culos 61 al 70 del Reglamento de Estudios Superiores (RES).
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_prorroga_lic.pdf" target="_blank" rel="noopener noreferrer">Historial Acad&eacute;mico</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="mailto:magp@azc.uam.mx" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="mailto:tramitesescolaresdcsh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" role="button" href="mailto:mazg@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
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