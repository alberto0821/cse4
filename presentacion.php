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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="presentacion.php">Presentaci&oacute;n</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Presentaci&oacute;n </h3>
      <article class="blog-post">  
		<div class="p-4 mt-3 mb-4 ">
          <p class="mb-0 text-justify lh-lg">
            La Coordinaci&oacute;n de Sistemas Escolares de la UAM Azcapotzalco es la instancia encargada de gestionar de manera ordenada, transparente y conforme a la Legislaci&oacute;n Universitaria toda la trayectoria acad&eacute;mica del alumnado —desde su ingreso hasta su egreso y titulaci&oacute;n—, garantizando tr&aacute;mites confiables, oportunos e incluyentes bajo estrictos principios de integridad, confidencialidad y equidad. Con una visi&oacute;n hacia el a&ntilde;o 2036 orientada a la excelencia, la innovaci&oacute;n digital y la sostenibilidad, nuestra labor se centra en brindar una atenci&oacute;n humanista, c&aacute;lida y accesible que elimine barreras burocr&aacute;ticas, promueva una cultura de paz y fortalezca tanto la permanencia escolar como la confianza de toda la comunidad universitaria.
          </p>
        </div>  
        <!---------- MISIÓN ------------->
        <div>&nbsp;</div>
        <i class="bi bi-hexagon-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong class="fs-5">Misi&oacute;n</strong>
        <div class="p-4 mt-3 mb-4 bg-body-tertiary rounded-3 border-start border-4 border-primary">
          <p class="mb-0 text-justify lh-lg">
            Gestionar de manera ordenada, transparente y conforme a la normatividad los procesos escolares del alumnado de la UAM Azcapotzalco, desde su ingreso hasta su egreso y titulaci&oacute;n, salvaguardando su informaci&oacute;n y garantizando tr&aacute;mites confiables, oportunos e incluyentes.
          </p>
        </div>

        <!---------- VISIÓN 2036 ------------->
        <div>&nbsp;</div>
        <i class="bi bi-hexagon-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong class="fs-5">Visi&oacute;n 2036</strong>
        <div class="p-4 mt-3 mb-4 bg-body-tertiary rounded-3 border-start border-4 border-primary">
          <p class="mb-0 text-justify lh-lg">
            En el a&ntilde;o 2036, la Coordinaci&oacute;n de Sistemas Escolares de la UAM Azcapotzalco ser&aacute; un referente institucional de excelencia, innovaci&oacute;n digital y efectividad en la gesti&oacute;n escolar, consolid&aacute;ndose como un soporte estrat&eacute;gico &aacute;gil y sin barreras burocr&aacute;ticas para el desarrollo de las funciones sustantivas. Con tiempos de respuesta claros y atenci&oacute;n c&aacute;lida, que fortalezca la trayectoria acad&eacute;mica del alumnado y la confianza de la comunidad universitaria.
          </p>
        </div>

        <!---------- VALORES ------------->
        <div>&nbsp;</div>
        <i class="bi bi-hexagon-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong class="fs-5">Valores</strong>
        
        <div class="row g-4 mt-2">
          <!-- Valor 1 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-shield-lock-fill me-2" style="font-size: 1.5rem;"></i>Integridad, Honradez y Confidencialidad
                </h5>
                <p class="card-text lh-base">
                  Actuamos con honestidad, &eacute;tica y apego a la Legislaci&oacute;n Universitaria. Protegemos los datos personales del alumnado.
                </p>
              </div>
            </div>
          </div>

          <!-- Valor 2 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-universal-access-circle me-2" style="font-size: 1.5rem;"></i>Equidad, Inclusi&oacute;n y Accesibilidad Universal
                </h5>
                <p class="card-text lh-base">
                  Promover la igualdad sustantiva, el respeto a la diversidad y la no discriminaci&oacute;n en cada tr&aacute;mite y espacio de atenci&oacute;n, asegurando condiciones de accesibilidad f&iacute;sica, sensorial, tecnol&oacute;gica y de movilidad para todas las personas aspirantes, alumnas y egresadas.
                </p>
              </div>
            </div>
          </div>

          <!-- Valor 3 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-award-fill me-2" style="font-size: 1.5rem;"></i>Calidad, Excelencia y Mejora Continua
                </h5>
                <p class="card-text lh-base">
                  Orientar la gesti&oacute;n administrativa hacia resultados efectivos mediante la simplificaci&oacute;n de tr&aacute;mites, la profesionalizaci&oacute;n permanente del personal y la innovaci&oacute;n tecnol&oacute;gica, eliminando rezagos burocr&aacute;ticos para ofrecer servicios precisos, confiables y oportunos.
                </p>
              </div>
            </div>
          </div>

          <!-- Valor 4 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-heart-fill me-2" style="font-size: 1.5rem;"></i>Vocaci&oacute;n de Servicio Humanista y Calidez
                </h5>
                <p class="card-text lh-base">
                  Colocar al alumnado y a la comunidad universitaria en el centro de la gesti&oacute;n, brindando acompa&ntilde;amiento emp&aacute;tico, cercano y respetuoso que favorezca el bienestar socioemocional, la permanencia escolar y el sentido de pertenencia institucional.
                </p>
              </div>
            </div>
          </div>

          <!-- Valor 5 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-peace-fill me-2" style="font-size: 1.5rem;"></i>Cultura de Paz y Respeto
                </h5>
                <p class="card-text lh-base">
                  Fomentar entornos laborales y de atenci&oacute;n seguros y libres de cualquier forma de violencia &mdash;especialmente por razones de g&eacute;nero&mdash;, privilegiando el di&aacute;logo respetuoso, la concordia y la corresponsabilidad institucional en concordancia con el C&oacute;digo de &Eacute;tica de la UAM.
                </p>
              </div>
            </div>
          </div>

          <!-- Valor 6 -->
          <div class="md:col-6">
            <div class="card h-100 shadow-sm border-0 bg-body-tertiary">
              <div class="card-body p-4">
                <h5 class="card-title text-danger fw-bold mb-3">
                  <i class="bi bi-globe-americas me-2" style="font-size: 1.5rem;"></i>Sostenibilidad y Responsabilidad Institucional
                </h5>
                <p class="card-text lh-base">
                  Contribuir activamente al Plan de Desarrollo Sostenible ante el Cambio Clim&aacute;tico mediante la digitalizaci&oacute;n de procesos, el uso de firmas electr&oacute;nicas y el aprovechamiento racional y eficiente de los recursos materiales, energ&eacute;ticos y tecnol&oacute;gicos de la Unidad Azcapotzalco.
                </p>
              </div>
            </div>
          </div>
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
          <div class="col-12 texto-rojo">Coordinaciones de Servicios Escolares</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="https://cse.azc.uam.mx/" target="_blank" rel="noopener noreferrer">Azcapotzalco</a>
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