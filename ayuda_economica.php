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
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="#">Lic</a></li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="tramites_lic.php">Tr&aacute;mites</a></li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"><a class="breadcrumb-link active" href="#">Ayuda Econ&oacute;mica</a></li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Ayuda Econ&oacute;mica (trabajadores UAM e hijos)</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <p>La Universidad Aut&oacute;noma Metropolitana (UAM), Unidad Azcapotzalco, informa al personal sobre el procedimiento para solicitar y registrar la ayuda econ&oacute;mica destinada a cubrir la cuota por servicios trimestrales y la anualidad (si aplica) para la reinscripci&oacute;n a nivel Licenciatura.</p>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Periodo general del tr&aacute;mite</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3"><strong>Fechas: </strong>De la semana 7 al &uacute;ltimo d&iacute;a que est&eacute; abierta la l&iacute;nea de captura para el pago del trimestre.</li>
            <li><strong>Importante: </strong>Sin excepci&oacute;n, no se recibir&aacute;n ni registrar&aacute;n solicitudes de manera extempor&aacute;nea.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Validaci&oacute;n en recursos humanos (personal de unidad Azcapotzalco):</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3">Descarga el formato de solicitud en:
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://www.azc.uam.mx/docs/coords/crh/formatos/SolicitudAyudaEconomica.pdf" target="_blank" rel="noopener noreferrer">Ayuda Econ&oacute;mica</a>
            </li>
            <li class="mb-3">Llena el formato (preferentemente en computadora) e impr&iacute;melo en 3 tantos.</li>
            <li class="mb-3">Acude a la Coordinaci&oacute;n de Recursos Humanos (Edificio C, primer piso) con los 3 tantos impresos y una copia de tu credencial de persona trabajadora.</li>
            <li class="mb-3"><strong>Horario de atenci&oacute;n:</strong> lunes a viernes de 10:30 a 14:00 horas y de 16:00 a 17:00 horas.</li>
            <li><strong>Validaci&oacute;n: </strong>La Secci&oacute;n de Prestaciones verificar&aacute; &uacute;nicamente que seas personal activo de la UAM.</li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <!-------------------> 
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Registro en la Coordinaci&oacute;n de Sistemas Escolares:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3">Una vez validado el formato por Recursos Humanos, entr&eacute;galo en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar de la Coordinaci&oacute;n de Sistemas Escolares (Edificio T, planta baja).</li>
            <li class="mb-3">La entrega puede realizarla la persona trabajadora o su beneficiaria.</li>
            <li><strong>Horario de atenci&oacute;n:</strong> lunes a viernes de 10:00 a 14:00 horas y de 15:00 a 18:00 horas.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Tr&aacute;mite para personal de otras unidades de la UAM</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3">Si est&aacute;s adscrito a otra Unidad de la UAM, debes solicitar la autorizaci&oacute;n de la ayuda econ&oacute;mica directamente en el &aacute;rea de Recursos Humanos de tu Unidad correspondiente.</li>
            <li class="mb-3"><strong>Fecha l&iacute;mite de autorizaci&oacute;n:</strong> La solicitud debe quedar autorizada por tu &aacute;rea de Recursos Humanos a m&aacute;s tardar el &uacute;ltimo d&iacute;a de generaci&oacute;n de la l&iacute;nea de captura.</li>
            <li><strong>Fecha l&iacute;mite de entrega:</strong> Una vez autorizada, la persona trabajadora o su beneficiaria deber&aacute; entregarla en la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar de la Unidad Azcapotzalco (Edificio T, planta baja) a m&aacute;s tardar el &uacute;ltimo d&iacute;a de generaci&oacute;n de la l&iacute;nea de captura.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos y consideraciones importantes</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3"><strong>Identificaci&oacute;n obligatoria:</strong> Para realizar el tr&aacute;mite es indispensable presentar la credencial UAM o una identificaci&oacute;n oficial de la persona trabajadora titular de la prestaci&oacute;n.</li>
            <li><strong>Reflejo en el sistema:</strong> El registro de la ayuda econ&oacute;mica (en caso de proceder) aparecer&aacute; en el M&oacute;dulo de Informaci&oacute;n Escolar de la Unidad Azcapotzalco a m&aacute;s tardar dos d&iacute;as h&aacute;biles despu&eacute;s del d&iacute;a en que se autoriza.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Contacto y ubicaci&oacute;n para aclaraciones</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li class="mb-3"><strong>Coordinaci&oacute;n de Recursos Humanos:</strong>
              <div>&nbsp;</div>
              <div class="text-balance ms-12"><strong>Secci&oacute;n de Prestaciones</strong><br>
                Correo electr&oacute;nico: <a href="mailto:prestaciones@azc.uam.mx" style="color: crimson;">prestaciones@azc.uam.mx</a><br>
                Tel&eacute;fono: <a href="tel:+525553189238" style="color: crimson;">55-5318-9238</a><br>
                Horario de atenci&oacute;n: lunes a viernes de 10:30 a 14:00 horas y de 16:00 a 17:00 horas.<br>
                Edificio: C, primer piso.
              </div>
            </li>
            <li><strong>Coordinaci&oacute;n de Sistemas Escolares:</strong>
              <div>&nbsp;</div>
              <div class="text-balance ms-12"><strong>Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar</strong><br>
                Correo electr&oacute;nico: <a href="mailto:secpro@azc.uam.mx" style="color: crimson;">secpro@azc.uam.mx</a><br>
                Tel&eacute;fono: <a href="tel:+525553189294" style="color: crimson;">55-5318-9294</a><br>
                Horario de atenci&oacute;n: lunes a viernes de 10:00 a 14:00 horas y de 16:00 a 18:00 horas.<br>
                Edificio: T, planta baja.
              </div>
            </li>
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
        <div class="text-balance ms-12">Cl&aacute;usula 210.
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://transparencia.uam.mx/cct/CCT-UAM-2024-2026.pdf" target="_blank" rel="noopener noreferrer">Contrato colectivo de trabajo 2024 - 2026</a>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/ayuda_economica.pdf" target="_blank" rel="noopener noreferrer">Ayuda Econ&oacute;mica</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Formato</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.azc.uam.mx/docs/coords/crh/formatos/SolicitudAyudaEconomica.pdf" target="_blank" rel="noopener noreferrer">Ayuda Econ&oacute;mica</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:prestaciones@azc.uam.mx">CRH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:secpro@azc.uam.mx">CSE</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Normativa</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://transparencia.uam.mx/cct/CCT-UAM-2024-2026.pdf" target="_blank" rel="noopener noreferrer">CCT</a>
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