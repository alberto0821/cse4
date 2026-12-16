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
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Egre</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_egre.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Credencial de Egresado</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Expedici&oacute;n o Reposici&oacute;n de Credencial de Egresado </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <div><strong>Modalidades disponibles: </strong>En l&iacute;nea (credencial digital) y presencial (credencial f&iacute;sica).</div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Requisitos Generales y Costos</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Para solicitar tu credencial en cualquiera de las dos modalidades debes cumplir con lo siguiente:
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li> <strong>Estatus acad&eacute;mico: </strong>Haber cubierto el 100% de los cr&eacute;ditos contabilizados de alg&uacute;n plan de estudios de Licenciatura o Posgrado impartido en la Unidad Azcapotzalco. </li>
              <div>&nbsp;</div>
              <li> <strong>Car&aacute;cter del tr&aacute;mite: </strong>Es estrictamente personal. </li>
              <div>&nbsp;</div>
              <li> <strong>Pago de derechos: </strong>Cubrir la cuota correspondiente seg&uacute;n el tipo de solicitud: </li>
              <div>&nbsp;</div>
              <ul>
                <li> Primera emisi&oacute;n (nuevo diseño)&emsp;&emsp;&emsp;&emsp;&nbsp;$200.00 MXN </li>
                <div>&nbsp;</div>
                <li> Reposici&oacute;n f&iacute;sica (nuevo diseño)&emsp;&emsp;&emsp;&emsp;$100.00 MXN </li>
                <div>&nbsp;</div>
                <li> Vigencia (nuevo diseño)&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;Sin costo </li>
              </ul>
            </ul>
          </div>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Procedimiento seg&uacute;n modalidad</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"><strong class="fg-primary">Opci&oacute;n A: </strong><strong>Tr&aacute;mite en L&iacute;nea (Credencial Digital)</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ol>
              <li><strong>Registro y pago: </strong>Ingresa al portal oficial, llena el formato y realiza el pago correspondiente ($200.00 MXN por emisi&oacute;n o $100.00 MXN por reposici&oacute;n) siguiendo las instrucciones de la plataforma. Sube tu comprobante de pago y mantente al pendiente del correo electr&oacute;nico que registraste.
                <div>&nbsp;</div>
                <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://credencialegresados.azc.uam.mx/" target="_blank" rel="noopener noreferrer">Credencial digital</a> </li>
              <div>&nbsp;</div>
              <li><strong>Validaci&oacute;n del pago (hasta 7 d&iacute;as h&aacute;biles): </strong>El personal revisar&aacute; tu comprobante en un plazo m&aacute;ximo de 7 d&iacute;as h&aacute;biles.
                <div>&nbsp;</div>
                <ul>
                  <li> <strong>Si tu pago es rechazado: </strong>Recibir&aacute;s un correo con el motivo del rechazo para que lo corrijas y subas nuevamente el comprobante en la misma plataforma. </li>
                  <div>&nbsp;</div>
                  <li> <strong>Si tu pago es aceptado: </strong>Vuelve a ingresar al portal y carga tu fotograf&iacute;a y firma conforme a las especificaciones indicadas </li>
                </ul>
              </li>
              <div>&nbsp;</div>
              <li><strong>Validaci&oacute;n de archivos y entrega (hasta 5 d&iacute;as h&aacute;biles): </strong>La revisi&oacute;n de tu fotograf&iacute;a y firma tomar&aacute; hasta 5 d&iacute;as h&aacute;biles.
                <div>&nbsp;</div>
                <ul>
                  <li> <strong>Si alg&uacute;n archivo es rechazado: </strong>Recibir&aacute;s un correo con el motivo para que realices las correcciones y vuelvas a cargarlo en la plataforma. </li>
                  <div>&nbsp;</div>
                  <li> <strong>Si ambos archivos son aceptados: </strong>Recibir&aacute;s tu credencial digital directamente en tu correo electr&oacute;nico. </li>
                </ul>
              </li>
            </ol>
          </div>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"><strong class="fg-primary">Opci&oacute;n B: </strong><strong>Tr&aacute;mite Presencial (Credencial F&iacute;sica)</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ol>
              <li><strong>Pago en caja: </strong>Acude a la Caja de la Unidad Azcapotzalco, ubicada en el Edificio "C", 3.er piso, en d&iacute;as h&aacute;biles (lunes a viernes) de 10:00 a 14:00 h y de 16:00 a 17:30 h. No necesitas presentar ning&uacute;n formato previo; &uacute;nicamente indica en ventanilla que el pago es para solicitar la credencial de egresado. </li>
              <div>&nbsp;</div>
              <li><strong>Preparaci&oacute;n para la fotograf&iacute;a: </strong>Pres&eacute;ntate sin sombreros, gorras ni lentes, y retira cualquier piercing o adorno del rostro. Se recomienda evitar prendas de color rojo (playeras, blusas, etc.). </li>
              <div>&nbsp;</div>
              <li><strong>Entrega de documentos y validaci&oacute;n: </strong>Acude al m&oacute;dulo de expedici&oacute;n de credenciales de la Coordinaci&oacute;n de Sistemas Escolares (Edificio "T", planta baja) en d&iacute;as h&aacute;biles, de 10:00 a 14:00 h o de 15:00 a 18:00 h. Entrega tu comprobante de pago y muestra una identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma. El personal verificar&aacute; tu estatus como egresada o egresado de la Unidad Azcapotzalco; de no cumplir con este requisito, el tr&aacute;mite no proceder&aacute;. </li>
              <div>&nbsp;</div>
              <li><strong>Toma de fotograf&iacute;a, firma e impresi&oacute;n: </strong>Una vez validado tu estatus, se tomar&aacute; tu fotograf&iacute;a y firma. Se te mostrar&aacute; una vista previa en pantalla para que verifiques que tus datos sean correctos y solicites cualquier ajuste antes de la impresi&oacute;n definitiva. </li>
            </ol>
          </div>
        </div>
        <!----------------->
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Enlaces &uacute;tiles y contacto</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li> <strong>Beneficios de la credencial de egresado:</strong> </li>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://egresados.uam.mx/beneficios.html" target="_blank" rel="noopener noreferrer">Beneficios</a>
            <div>&nbsp;</div>
            <li> <strong>Renovaci&oacute;n de vigencia:</strong> </li>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://juno.uam.mx:8443/srh/web/egwbt001" target="_blank" rel="noopener noreferrer">Vigencia</a>
            <div>&nbsp;</div>
            <li> <strong>Atenci&oacute;n y dudas:</strong> </li>
            <div>&nbsp;</div>
            <ul>
              <li> Correo electr&oacute;nico: <a href="mailto:credencial.cse@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">credencial.cse@azc.uam.mx</a> (al escribir, incluye tu nombre completo, matr&iacute;cula y plan de estudios para recibir atenci&oacute;n). </li>
              <div>&nbsp;</div>
              <li> Tel&eacute;fono: <a href="tel:(52) 55-5318-9294" style="color: crimson;">55-5318-9294</a> </li>
              <div>&nbsp;</div>
              <li> Ubicaci&oacute;n y horario de oficina: Edificio "t", planta baja; d&iacute;as h&aacute;biles de 10:00 a 14:00 h y de 15:00 a 18:00 h. </li>
            </ul>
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
        <div class="text-balance ms-12"> <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Alumnos" target="_blank" rel="noopener noreferrer">Reglamento de Alumno</a> </div>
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
          <div class="col-12 texto-rojo">Gu&iacute;as</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/cred_egresado.pdf" target="_blank" rel="noopener noreferrer">Credencial f&iacute;sica</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/cred_egresado_linea.pdf" target="_blank" rel="noopener noreferrer">Credencial digital</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Credencial de Egresados</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://egresados.uam.mx/beneficios.html" target="_blank" rel="noopener noreferrer">Beneficios</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://juno.uam.mx:8443/srh/web/egwbt001" target="_blank" rel="noopener noreferrer">Vigencia</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:credencial.cse@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSE</a>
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