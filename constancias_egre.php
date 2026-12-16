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
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="index.php">CSE</a></li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="#">Egre</a></li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="tramites_egre.php">Tr&aacute;mites</a></li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"><a class="breadcrumb-link active" href="#">Constancias Egresados</a></li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Constancias para Egresados (UAM Azcapotzalco)</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones generales</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li class="mb-3"><strong>No se admiten solicitudes de alumnos activos, con carrera trunca o con baja reglamentaria.</strong></li>
          <li class="mb-3">No es necesario agendar cita previa para realizar el tr&aacute;mite.</li>
          <li>La constancia f&iacute;sica se entrega en el momento en que se solicita, siempre que se cumpla con todos los requisitos y se acuda dentro del horario establecido.</li>
        </ul>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Nivel Licenciatura</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"><strong>Requisitos generales</strong>
          <div>&nbsp;</div>
          Para solicitar una constancia de estudios de licenciatura, el interesado deber&aacute; cumplir con los siguientes estados escolares seg&uacute;n el tr&aacute;mite:
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ol>
              <li class="mb-3">Haber cubierto en su totalidad el plan de estudios de la licenciatura (<strong>Estado 12: Cr&eacute;ditos cubiertos</strong>).</li>
              <li class="mb-3">Contar con <strong>Estado 6 (Egresado)</strong>, es decir, haber tramitado previamente el certificado total de estudios.</li>
              <li class="mb-3">Contar con <strong>Estado 5 (Titulado)</strong>, cuando la constancia solicitada as&iacute; lo requiera.</li>
            </ol>
          </div>
          <strong>Tipos de constancias disponibles</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li class="mb-3"><strong>Terminaci&oacute;n con promedio: </strong>Se expide cuando el egresado cuenta con Estado 12 (Cr&eacute;ditos cubiertos), Estado 6 (Egresado) y Estado 5 (Titulado).</li>
              <li class="mb-3"><strong>Para profesiones: </strong>Se expide cuando el egresado cuenta con Estado 12 (Cr&eacute;ditos cubiertos) y Estado 6 (Egresado).</li>
              <li class="mb-3"><strong>T&iacute;tulo en tr&aacute;mite: </strong>Se expide cuando el alumno cuenta con Estado 6 (Egresado) y su seguimiento al tr&aacute;mite de titulaci&oacute;n aparece con estatus de <strong>Validado.</strong></li>
              <li class="mb-3"><strong>De egresado: </strong>Se expide cuando el alumno cuenta con Estado 6 (Egresado) o Estado 5 (Titulado).</li>
              <li><strong>Contrase&ntilde;a para el M&oacute;dulo de Egresados: </strong>Se ofrece para alumnos y egresados con Estado 12 (Cr&eacute;ditos cubiertos).</li>
            </ul>
          </div>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Nivel Posgrado</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"><strong>Requisitos generales (acreditados en el SAE)</strong>
          <div>&nbsp;</div>
          Los egresados de posgrado deber&aacute;n cumplir con los requisitos de acuerdo con su plan de estudios:
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ol>
              <li class="mb-3">Id&oacute;nea Comunicaci&oacute;n de Resultados.</li>
              <li class="mb-3">Acta de examen de grado.</li>
              <li class="mb-3">Acta de disertaci&oacute;n p&uacute;blica.</li>
              <li class="mb-3">Acreditaci&oacute;n de idioma (cuando el plan de estudios lo requiera).</li>
              <li class="mb-3">Presentaci&oacute;n p&uacute;blica o publicaci&oacute;n de un art&iacute;culo en una revista reconocida (cuando el plan de estudios lo requiera).</li>
            </ol>
          </div>
          <strong>Tipos de constancias disponibles</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li class="mb-3"><strong>Constancia de Promedio: </strong>Se expide cuando el egresado cuenta con Estado 12 (Cr&eacute;ditos cubiertos), o bien con Estado 6 (Egresado) y Estado 5 (Titulado).</li>
              <li class="mb-3"><strong>Contrase&ntilde;a para ingreso al M&oacute;dulo de Egresados: </strong>Se expide cuando el egresado cuenta con Estado 12 (Cr&eacute;ditos cubiertos) o Estado 6 (Egresado).</li>
              <li class="mb-3"><strong>Grado en tr&aacute;mite: </strong>Se expide tras haber realizado el tr&aacute;mite de grado en l&iacute;nea y cuando el mensaje del tr&aacute;mite virtual aparezca con estatus de Validado.</li>
              <li><strong>De no adeudo a la Tesorer&iacute;a: </strong>Se expide cuando el egresado cuenta con Estado 12 (Cr&eacute;ditos cubiertos) o Estado 6 (Egresado).</li>
            </ul>
          </div>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Procedimiento, Formatos y Horarios de Atenci&oacute;n</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3"><strong>Modalidad digital:</strong>
              <div>&nbsp;</div>
              <ul>
                <li class="mb-3"><strong>Costo: </strong>Sin Costo.</li>
                <li class="mb-3"><strong>Requisitos: </strong>Enviar correo de redacci&oacute;n libre (sin formato) con nombre completo, matr&iacute;cula e imagen legible de una identificaci&oacute;n oficial (credencial UAM vigente, INE o pasaporte).</li>
                <li><strong>Enviar al correo: </strong>
                  <div>&nbsp;</div>
                  <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="mailto:secra@azc.uam.mx">secra@azc.uam.mx</a>
                </li>
              </ul>
			  <div>&nbsp;</div>	
            </li>
            <li><strong>Modalidad f&iacute;sica:</strong>
              <div>&nbsp;</div>
              <ul>
                <li class="mb-3"><strong>Costo: </strong>$1.00 MXN (nacionales) / $5.00 MXN (extranjeros)</li>
                <li class="mb-3"><strong>Requisitos: </strong>Presentar el Formato de Solicitud lleno y el comprobante de pago realizado en la Secci&oacute;n de Caja (Edificio C, 3.er piso).
                  <div>&nbsp;</div>
                  <div class="text-balance ms-12">
                    <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_lic.pdf" target="_blank" rel="noopener noreferrer">Licenciatura</a>
                    <div>&nbsp;</div>
                    <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_cbi.pdf" target="_blank" rel="noopener noreferrer">Posgrado CBI</a>
                    <div>&nbsp;</div>
                    <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_csh.pdf" target="_blank" rel="noopener noreferrer">Posgrado CSH</a>
                    <div>&nbsp;</div>
                    <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_cad.pdf" target="_blank" rel="noopener noreferrer">Posgrado CAD</a>
                    <div>&nbsp;</div>
                  </div>
                </li>
                <li><strong>Entrega: </strong>Expedici&oacute;n presencial el mismo d&iacute;a de la solicitud.</li>
              </ul>
            </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <strong>Horario exclusivo de emisi&oacute;n de constancias f&iacute;sicas</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Presentar el formato llenado a computadora e impreso, firmado con tinta azul.</div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3"><strong>Turno matutino: </strong>10:00 a 13:30 horas.</li>
            <li class="mb-3"><strong>Turno vespertino: </strong>15:00 a 17:30 horas.</li>
            <li>No se emitir&aacute;n constancias antes ni despu&eacute;s de estos horarios.</li>
          </ul>
        </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/constancias_egresados.pdf" target="_blank" rel="noopener noreferrer">Constancias</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Formatos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_lic.pdf" target="_blank" rel="noopener noreferrer">Licenciatura</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_cbi.pdf" target="_blank" rel="noopener noreferrer">Posgrado CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_csh.pdf" target="_blank" rel="noopener noreferrer">Posgrado CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cons_egre_pos_cad.pdf" target="_blank" rel="noopener noreferrer">Posgrado CAD</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:secra@azc.uam.mx">CSE</a>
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
echo fcse(0, 0);
?>