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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Renuncia Expresa</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Renuncia Expresa a la UAM </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones Previas</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> <strong>Car&aacute;cter definitivo: </strong>Corresponde &uacute;nicamente a una renuncia expresa (definitiva). <strong>La baja temporal no existe en la UAM.</strong> </li>
          <div>&nbsp;</div>
          <li> <strong>Marco legal: </strong> Art&iacute;culo 16, fracci&oacute;n II del Reglamento de Estudios Superiores de la UAM (RES).
            <div>&nbsp;</div>
            <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </li>
          <div>&nbsp;</div>
          <li> <strong>Estatus escolar v&aacute;lido seg&uacute;n perfil: </strong>
            <div>&nbsp;</div>
            <ul>
              <li> <strong>Alumnado activo: </strong>Estados 1, 10 y 20. </li>
              <div>&nbsp;</div>
              <li> <strong>Exalumnado: </strong>Estados 2, 3 y 14. </li>
            </ul>
          </li>
        </ul>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos Documentales</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Solicitud de Renuncia Expresa a la UAM:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Descargar y llenar la solicitud oficial.
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/solrenexp.pdf" target="_blank" rel="noopener noreferrer">Solicitud</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Identificaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Credencial de alumnado de la UAM en original o fotocopia de una identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Constancia de Vigencia de Derechos del IMSS:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Generar la constancia en el portal del IMSS.
          <div>&nbsp;</div>
          <ul>
            <li><strong>Enlace:</strong>
              <div>&nbsp;</div>
              <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos IMSS</a> </li>
            <div>&nbsp;</div>
            <li> <strong>Validaci&oacute;n requerida:</strong>
              <div>&nbsp;</div>
              Debe indicar <strong>"ALTA"</strong> en la secci&oacute;n Detalle de vigencia y registrar a la <strong>"UNIVERSIDAD AUTONOMA METROPOLITANA-AZCAPOTZALCO"</strong> en el apartado Datos de Aseguramiento. </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Formato de Solicitud de Desafiliaci&oacute;n al IMSS (si se cuenta con seguro por la UAM-A):</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> <strong>Alumnado: </strong>Formato de baja para Alumnado.
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/renexpalufbaja.pdf" target="_blank" rel="noopener noreferrer">Alumnado</a> </li>
            <div>&nbsp;</div>
            <li> <strong>Exalumnado: </strong>Formato de baja para Exalumnado.
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/renexpexalufbaja.pdf" target="_blank" rel="noopener noreferrer">Exalumnado</a> </li>
            <div>&nbsp;</div>
            <li> <strong>Criterio de llenado: </strong>Completar en computadora, imprimir y firmar obligatoriamente con <strong>bol&iacute;grafo de tinta azul.</strong> </li>
          </ul>
        </div>
        <!---------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!--------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Descarga y llenado de la solicitud:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Obtener el formato de Solicitud de Renuncia Expresa a la UAM y completarlo con la informaci&oacute;n personal y acad&eacute;mica requerida. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n y tr&aacute;mite del IMSS:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Consultar la Constancia de Vigencia de Derechos del IMSS. Si se confirma el estado de "ALTA" bajo la UAM Azcapotzalco, descargar el Formato de Solicitud de Desafiliaci&oacute;n correspondiente al estatus (alumno o exalumno), llenarlo digitalmente, imprimirlo y firmarlo con bol&iacute;grafo de tinta azul. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Integraci&oacute;n del expediente:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Reunir la solicitud de renuncia, la identificaci&oacute;n oficial/credencial UAM, la constancia del IMSS y el formato de desafiliaci&oacute;n (en caso de aplicar). </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entrega presencial:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Presentar la documentaci&oacute;n completa en las ventanillas de la CSE dentro de los horarios de atenci&oacute;n establecidos. </div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Recepci&oacute;n y comprobante:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Solicitar el acuse con sello de recepci&oacute;n en ventanilla para validar la conclusi&oacute;n del tr&aacute;mite. </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/grenexp2.pdf" target="_self">Renuncia Expresa</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Formato</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/solrenexp.pdf" target="_self">Solicitud de baja</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">IMSS</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Desafiliaci&oacute;n IMSS</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/renexpalufbaja.pdf" target="_self">Alumnado</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/renexpexalufbaja.pdf" target="_self">Exalumnado</a>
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