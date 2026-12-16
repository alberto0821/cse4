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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Pr&oacute;rroga</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Pr&oacute;rroga para Conclusi&oacute;n de Estudios </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Marco General y Condiciones</strong></h4>
        </div>
        <div>&nbsp;</div>
        <p>Tr&aacute;mite para recuperar la calidad de alumno y concluir el plan de estudios de licenciatura cuando se ha excedido el plazo regular m&aacute;ximo.</p>
        <div class="text-balance ms-12">
          <div>&nbsp;</div>
          <ul>
            <li> <strong>Plazo m&aacute;ximo regular:</strong> 10 años (30 trimestres lectivos) contados a partir del ingreso a la universidad. Al rebasar este periodo sin concluir los cr&eacute;ditos, se pierde la calidad de alumno. </li>
            <div>&nbsp;</div>
            <li> <strong>Recuperaci&oacute;n de la calidad de alumno (RCA):</strong> Requiere la aprobaci&oacute;n previa del Consejo Divisional. </li>
            <div>&nbsp;</div>
            <li> <strong>Plazo de solicitud:</strong> La solicitud debe presentarse dentro de los 6 trimestres lectivos siguientes al vencimiento del plazo m&aacute;ximo de 10 años. </li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> <strong>Porcentaje de cr&eacute;ditos:</strong> Haber cubierto al menos el 75% de los cr&eacute;ditos totales del plan de estudios (licenciaturas de 12 trimestres). </li>
            <div>&nbsp;</div>
            <li> <strong>Estatus temporal:</strong> Encontrarse en el trimestre 30 (&uacute;ltimo del plazo regular) o haberlo vencido hace menos de 6 trimestres lectivos. </li>
            <div>&nbsp;</div>
            <li> <strong>Historial acad&eacute;mico:</strong> Solicita un historial acad&eacute;mico con base en la siguiente gu&iacute;a.
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./guias/g_constancias.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a</a> </li>
            <div>&nbsp;</div>
            <li> <strong>Redactar la solicitud de prorroga:</strong>
              <div>&nbsp;</div>
              Elabora una carta dirigida al presidente del Consejo Divisional.
              <div>&nbsp;</div>
              <ul>
                <li> <strong>Texto obligatorio a incluir:</strong> "Solicito atentamente se autorice mi prorroga a la universidad por vencimiento del plazo m&aacute;ximo" </li>
                <div>&nbsp;</div>
                <li> <strong>Informaci&oacute;n:</strong> Exponer las razones de por qu&eacute; no concluiste tu plan de estudios en el plazo regular y la importancia que tiene para ti el concluir tu licenciatura. </li>
              </ul>
              <div>&nbsp;</div>
            <li> <strong>Verificar los datos requeridos en la solicitud:</strong>
              <ul>
                <div>&nbsp;</div>
                <li> Matr&iacute;cula. </li>
                <div>&nbsp;</div>
                <li> Nombre completo. </li>
                <div>&nbsp;</div>
                <li> Divisi&oacute;n / Licenciatura / Carrera. </li>
                <div>&nbsp;</div>
                <li> &uacute;ltimo trimestre inscrito (puede ser inscrito en blanco). </li>
                <div>&nbsp;</div>
                <li> &uacute;ltimo trimestre en el que tuviste actividad acad&eacute;mica (con UEAs inscritas). </li>
                <div>&nbsp;</div>
                <li> N&uacute;mero de cr&eacute;ditos cubiertos. </li>
                <div>&nbsp;</div>
                <li> Porcentaje de cr&eacute;ditos cubiertos del plan de estudios. </li>
                <div>&nbsp;</div>
                <li> N&uacute;mero de cr&eacute;ditos por cubrir. </li>
                <div>&nbsp;</div>
                <li> Direcci&oacute;n particular. </li>
                <div>&nbsp;</div>
                <li> Tel&eacute;fonos de contacto. </li>
                <div>&nbsp;</div>
                <li> Correo electr&oacute;nico personal / Correo electr&oacute;nico institucional </li>
                <div>&nbsp;</div>
                <li> Nombre completo y firma con tinta color azul. </li>
              </ul>
            </li>
            <!--<div>&nbsp;</div>
<li>
<strong>Formato RCA:</strong> Formulario oficial completado en PDF (disponible en la Secretaria Academica de cada Divisi&oacute;n).
</li>-->
            <div>&nbsp;</div>
            <li> <strong>Propuesta curricular:</strong> Listado de las Unidades de Enseñanza-Aprendizaje (UEA) pendientes, distribuidas en un periodo de 1 a 6 trimestres. </li>
          </ul>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Redactar la solicitud de prorroga:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Elabora una carta dirigida al presidente del Consejo Divisional donde expliques las razones por las cuales no concluiste en el plazo regular y expongas el motivo e importancia de terminar tu licenciatura. </div>
        <div>&nbsp;</div>
        <!--<i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Completar el Formato RCA:</strong>
<div>&nbsp;</div>  
<div class="text-balance ms-12">
Solicita o descarga el formato en la Secretaria Academica de tu Divisi&oacute;n y llena todos los campos solicitados.	
</div>
<div>&nbsp;</div>--> 
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Diseñar el plan de regularizaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Elabora la lista de las UEA faltantes organizadas por trimestre (m&iacute;nimo 1, m&aacute;ximo 6 trimestres adicionales). </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Enviar expediente digital:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Remite la solicitud firmada, el Historial Acad&eacute;mico y el listado de UEAs pendientes en formato PDF al correo proporcionado en la Secretaria Acad&eacute;mica de tu Divisi&oacute;n. 
          <!----------------->
          <div>&nbsp;</div>
          <div class="text-balance ms-12"> <strong>Contacto por Divisi&oacute;n:</strong>
            <div>&nbsp;</div>
            <div class="text-balance ms-12">
              <ul>
                <li><strong>CBI: </strong>
                  <div>&nbsp;</div>
                  <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a Guadalupe Alamilla Piña</strong></br>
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
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presentar Examen de Conjunto (si aplica):</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Si cuentas con <strong>m&aacute;s de 6 trimestres consecutivos sin actividad acad&eacute;mica, deber&aacute;s presentar y aprobar un examen de conjunto</strong> como parte del proceso. </div>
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
            <li> <strong>Tolerancia: </strong>Este tr&aacute;mite involucra la revisi&oacute;n y dictamen del Consejo Divisional. Si tu plazo regular ya venci&oacute;, inicia el proceso a la brevedad dentro de tu ventana de tolerancia (m&aacute;ximo 6 trimestres). </li>
            <div>&nbsp;</div>
            <li> <strong>Trimestre de reincorporaci&oacute;n: </strong>El regreso a clases surte efecto en el trimestre siguiente a la emisi&oacute;n del dictamen aprobatorio, no en el trimestre en el que inicias el tr&aacute;mite. Por ello, lo aconsejable es ingresar la solicitud al inicio del trimestre previo a aquel en el que planeas retomar tus actividades acad&eacute;micas. </li>
            <div>&nbsp;</div>
          </ul>
        </div>
        <!-----------------> 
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