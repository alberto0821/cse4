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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Alta IMSS</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Afiliaci&oacute;n al IMSS para estudiantes de la UAM Azcapotzalco</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos de Afiliaci&oacute;n</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Estatus acad&eacute;mico:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Conservar la calidad de alumna o alumno activo en la UAM. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Sin otra cobertura m&eacute;dica:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">No contar con servicio m&eacute;dico activo en ninguna otra instituci&oacute;n de salud p&uacute;blica o privada.</div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Constancia de Vigencia de Derechos del IMSS:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Consultar y descargar el documento en la plataforma del IMSS:
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos IMSS</a>
          <ul>
            <div>&nbsp;</div>
            <li> <strong>Estado requerido:</strong>
              <div>&nbsp;</div>
              En el apartado "Detalle de vigencia" debe indicar "Estado BAJA". Si indica "ALTA" y la empresa/patr&oacute;n es distinto a "UNIVERSIDAD AUTONOMA METROPOLITANA-AZCAPOTZALCO", se debe solicitar primero la baja en la instituci&oacute;n previa. </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Formato de solicitud:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Completar el "Formato para la solicitud de afiliaci&oacute;n al IMSS como estudiante".
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_alta.pdf" target="_blank" rel="noopener noreferrer">Formato de alta IMSS</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Identificaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Presentar credencial de la UAM o identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma.</div>
        <div>&nbsp;</div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Env&iacute;o de la documentaci&oacute;n por correo electr&oacute;nico:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Emisor: </strong>Enviar el correo &uacute;nicamente desde la cuenta de correo institucional UAM (no se procesar&aacute;n mensajes enviados desde cuentas personales). </li>
            <div>&nbsp;</div>
            <li><strong>Destinatario: </strong><a href="mailto:secesc@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">secesc@azc.uam.mx</a> </li>
            <div>&nbsp;</div>
            <li><strong>Asunto: </strong>ALTA IMSS </li>
            <div>&nbsp;</div>
            <li><strong>Cuerpo del mensaje: </strong>Incluir los siguientes datos tal cual aparecen en la constancia de vigencia de derechos:
              <div>&nbsp;</div>
              <ul>
                <li>Matr&iacute;cula</li>
                <div>&nbsp;</div>
                <li>Apellido paterno</li>
                <div>&nbsp;</div>
                <li>Apellido materno</li>
                <div>&nbsp;</div>
                <li>Nombre(s)</li>
                <div>&nbsp;</div>
                <li>CURP</li>
                <div>&nbsp;</div>
                <li>N&uacute;mero de Seguridad Social (NSS)</li>
                <div>&nbsp;</div>
              </ul>
            </li>
            <li><strong>Archivos adjuntos (formato PDF &uacute;nicamente):</strong>
              <div>&nbsp;</div>
              <ol>
                <li>Formato de solicitud de afiliaci&oacute;n al IMSS completado (se permite firma aut&oacute;grafa o firma digital).</li>
                <div>&nbsp;</div>
                <li>Constancia de vigencia de derechos del IMSS.</li>
                <div>&nbsp;</div>
                <li>Credencial UAM o identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma.</li>
              </ol>
            </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n del tr&aacute;mite</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> De 3 a 5 d&iacute;as h&aacute;biles despu&eacute;s del env&iacute;o, ingresar al portal del IMSS para verificar la vigencia de derechos. </li>
            <div>&nbsp;</div>
            <li> Confirmar que en "Detalle de vigencia" aparezca el estado "ALTA" y en "Nombre o raz&oacute;n social" figure UNIVERSIDAD AUTONOMA METROPOLITANA-AZCAPOTZALCO. </li>
            <div>&nbsp;</div>
          </ul>
        </div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Registro en la Unidad de Medicina Familiar (UMF)</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Al contar con el estatus de VIGENTE, realizar el alta o asignaci&oacute;n de cl&iacute;nica (UMF) presencialmente o en l&iacute;nea:
          <div>&nbsp;</div>
          <ul>
            <li><strong>Alta de cl&iacute;nica en l&iacute;nea:</strong>
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/portal-ciudadano-web-externo/derechohabientes/tramite/registro" target="_blank" rel="noopener noreferrer">Registro IMSS</a> </li>
            <div>&nbsp;</div>
            <li> <strong>Cambio de cl&iacute;nica en l&iacute;nea:</strong>
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/portal-ciudadano-web-externo/derechohabientes/tramite/cambioClinica" target="_blank" rel="noopener noreferrer">Cambio clinica IMSS</a> </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Mantenci&oacute;n del servicio</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Una vez tramitado con &eacute;xito, no es necesario solicitar el alta cada trimestre; el seguro facultativo se mantendr&aacute; activo mientras se conserve la calidad de alumna o alumno activo. </div>
        <!---------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!--------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Contacto e Informaci&oacute;n Importante</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li> <strong>Periodo para realizar el tr&aacute;mite</strong>
            <div>&nbsp;</div>
            De la 1.ª a la 11.ª semana del trimestre lectivo. </li>
          <div>&nbsp;</div>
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
          <div>&nbsp;</div>
          <li> <strong>Marco Legal</strong>
            <div>&nbsp;</div>
            Decreto presidencial publicado en el Diario Oficial de la Federaci&oacute;n el 10 de junio de 1987.
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://dof.gob.mx/nota_to_imagen_fs.php?codnota=4659916&fecha=10/06/1987&cod_diario=200671" target="_blank" rel="noopener noreferrer">Diario Oficial</a> </li>
          </li>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_aimss_v2.pdf" target="_self">Renuncia Expresa</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Formato</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_alta.pdf" target="_self">IMSS alta</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">IMSS</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/portal-ciudadano-web-externo/derechohabientes/tramite/registro" target="_blank" rel="noopener noreferrer">Registro</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/portal-ciudadano-web-externo/derechohabientes/tramite/cambioClinica" target="_blank" rel="noopener noreferrer">Cambio clinica</a>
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
