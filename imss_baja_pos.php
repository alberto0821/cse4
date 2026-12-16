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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Baja IMSS</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Desafiliaci&oacute;n del IMSS para estudiantes de la UAM Azcapotzalco</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos y Documentaci&oacute;n</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Calidad acad&eacute;mica:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Ser alumna(o) activa(o), ex alumna(o) o egresada(o) de la UAM. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Identificaci&oacute;n oficial:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Credencial UAM o identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma (INE, pasaporte o visa).</div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Constancia de Vigencia de Derechos del IMSS:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Debe descargarse en l&iacute;nea desde el portal oficial del IMSS:
              <div>&nbsp;</div>
              <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos IMSS</a> </li>
            <div>&nbsp;</div>
            <li>En el apartado "Detalle de vigencia" debe indicar el estado "ALTA". </li>
            <div>&nbsp;</div>
            <li>En el apartado "Datos de Aseguramiento", el "Nombre o raz&oacute;n social" debe indicar "UNIVERSIDAD AUTONOMA METROPOLITANA-AZCAPOTZALCO". </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Formato de Solicitud de Desafiliaci&oacute;n al IMSS (seg&uacute;n el estatus del solicitante):</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Alumna(o) activa(o):
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_alu.pdf" target="_blank" rel="noopener noreferrer">Formato alumno</a> </li>
            <div>&nbsp;</div>
            <li>Ex alumna(o):
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_ex.pdf" target="_blank" rel="noopener noreferrer">Formato exalumno</a> </li>
            <div>&nbsp;</div>
            <li>Egresada(o):
              <div>&nbsp;</div>
              <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_egre.pdf" target="_blank" rel="noopener noreferrer">Formato egresados</a> </li>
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
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Env&iacute;o de la solicitud por correo electr&oacute;nico:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Cuenta receptora: </strong><a href="mailto:secesc@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">secesc@azc.uam.mx</a></li>
            <div>&nbsp;</div>
            <li><strong>Asunto: </strong>BAJA IMSS </li>
            <div>&nbsp;</div>
            <li><strong>Cuenta remitente: </strong>El alumnado activo debe enviar el mensaje obligatoriamente desde su correo institucional UAM. El exalumnado y las personas egresadas pueden utilizar su correo personal.</li>
            <div>&nbsp;</div>
            <li><strong>Cuerpo del correo: </strong>Incluir los datos exactamente como aparecen en el comprobante de vigencia de derechos (matr&iacute;cula, apellido paterno, apellido materno, nombre(s), CURP y N&uacute;mero de Seguro Social - NSS).</li>
            <div>&nbsp;</div>
            <li><strong>Documentos adjuntos en formato PDF:</strong>
              <div>&nbsp;</div>
              <ol>
                <li>Formato de solicitud de desafiliaci&oacute;n debidamente requisitado (se admite firma digital).</li>
                <div>&nbsp;</div>
                <li>Constancia de vigencia de derechos del IMSS.</li>
                <div>&nbsp;</div>
                <li>Imagen de la credencial UAM o de la identificaci&oacute;n oficial vigente.</li>
              </ol>
            </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n de la baja:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Transcurridos de 3 a 5 d&iacute;as h&aacute;biles tras el env&iacute;o del correo, ingresar al portal del IMSS y generar una constancia de vigencia de derechos actualizada.</li>
            <div>&nbsp;</div>
            <li>Confirmar que en el apartado "Detalle de vigencia" el estado cambie a "BAJA" en el registro correspondiente a la "UNIVERSIDAD AUTONOMA METROPOLITANA-AZCAPOTZALCO".</li>
            <div>&nbsp;</div>
          </ul>
        </div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Alta en nuevo esquema:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Una vez registrado el estado de "BAJA", la persona interesada queda habilitada para solicitar su afiliaci&oacute;n al IMSS por parte de un empleador o de otra instituci&oacute;n. </li>
          </ul>
        </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_bimss_v3.pdf" target="_self">Baja IMSS</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">IMSS</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank" rel="noopener noreferrer">Vigencia de derechos</a>
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Formatos baja</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_alu.pdf" target="_self">Alumno</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_ex.pdf" target="_self">Ex alumno</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/imss_baja_egre.pdf" target="_self">Egresado</a>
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