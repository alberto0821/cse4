<?php
declare(strict_types=1);

require_once __DIR__ . '/conex/lib.php';

// Inicializar sesión segura, token CSRF y nonce CSP antes de cualquier salida HTML
iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// Restringir a métodos de lectura para vistas informativas públicas
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$csrfToken = (string)($_SESSION['csrf_token'] ?? '');
$esc       = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$obtenerImagenesSeguras = static function (string $directorio): array {
    $imagenesRaw = glob($directorio . '*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if (!is_array($imagenesRaw)) {
        return [];
    }
    $imagenes = array_values(array_filter(
        $imagenesRaw,
        static fn(string $ruta): bool => is_file($ruta) && esUrlSegura($ruta)
    ));
    sort($imagenes, SORT_NATURAL | SORT_FLAG_CASE);
    return $imagenes;
};

echo pcse(0, 0, $csrfToken, [], $cspNonce);
?>
<div class="contenido-int">
        <div>&nbsp;</div>
        <div class="col-md-12" align="center">
          <h2 class="titulo-rojo">Coordinaci&oacute;n de Sistemas Escolares</h2>
        </div>
        <!-----------------------------> 
        <!----------Carrusel-----------> 
        <!----------------------------->
        <div class="container"> 
          <!-----> 
          <!-- Bootstrap Carousel -->
          <div id="posterSlider1" class="carousel slide" data-bs-autoplay="true"> 
            <div class="carousel-inner">
              <?php
              $imagenes = $obtenerImagenesSeguras('./imgs/backgrounds/');
              $contimagenes = count($imagenes);
              if ($contimagenes > 0) {
                  foreach ($imagenes as $index => $rutaImagen) {
                      $bandactive = ($index === 0) ? " active" : "";
                      ?>
              <div class="carousel-item<?= $bandactive ?>" align="center"> <img src="<?= $esc($rutaImagen) ?>" class="d-block h-100 rounded-5" alt="Banner <?= $index + 1 ?>"> </div>
              <?php
                  }
              } else {
                  echo '<div class="carousel-item active"><div class="text-center p-5"><h5>No se encontraron imágenes en la carpeta.</h5></div></div>';
              }
              ?>
            </div>
            <!-- Controles de Navegación (Flechas) -->
            <div class="d-flex justify-content-between align-items-center">
              <div class="carousel-indicators">
                <?php
                if ($contimagenes > 0) {
                    for ($i = 0; $i < $contimagenes; $i++) {
                        if ($i === 0) {
                            ?>
                <button type="button" data-bs-target="#posterSlider1" data-bs-slide-to="<?= $i ?>" class="active" aria-current="true" aria-label="Slide <?= $i + 1 ?>"></button>
                <?php } else { ?>
                <button type="button" data-bs-target="#posterSlider1" data-bs-slide-to="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                <?php }} ?>
                <?php } else { ?>
                <button type="button" data-bs-target="#posterSlider1" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <?php } ?>
              </div>
              <div>
                <button class="btn-icon btn-sm carousel-control-play-pause" type="button" data-bs-target="#posterSlider1" aria-label="Pause" data-bs-pause-label="Pause" data-bs-play-label="Play"> <span class="carousel-icon-pause" aria-hidden="true"></span> <span class="carousel-icon-play" aria-hidden="true"></span> </button>
                <button class="btn-icon btn-sm" type="button" data-bs-target="#posterSlider1" data-bs-slide="prev"> <span class="carousel-icon-prev" aria-hidden="true"></span> <span class="visually-hidden">Previous</span> </button>
                <button class="btn-icon btn-sm" type="button" data-bs-target="#posterSlider1" data-bs-slide="next"> <span class="carousel-icon-next" aria-hidden="true"></span> <span class="visually-hidden">Next</span> </button>
              </div>
            </div>
          </div>
        </div>
        <!-----------------------------> 
        <!-----fin-----Carrusel--------> 
        <!-----------------------------> 
        <!-----------------------------> 
        <!-----------Modulos-----------> 
        <!----------------------------->
        <div class="d-flex align-items-center justify-content-center vh-75 p-12 my-3 bg-subtle-danger bg-30">
          <div class="container text-center">
            <div class="col-md-12" align="center">
              <h2 class="titulo-rojo">Modulos de informaci&oacute;n</h2>
            </div>
            <div>&nbsp;</div>
            <!-- Contenedor centrado con Bootstrap -->
            <div class="d-flex justify-content-center align-items-center mb-4 ">
              <div class="scene">
                <div class="cube" id="imageCube"> 
                  <!-- Las 4 caras horizontales con imágenes asignadas -->
                  <div class="cube__face cube__face--front"> <a href="https://alumnosa.uam.mx:8443/sae/" target="_blank" rel="noopener noreferrer"><img src="./imgs/logos/licenciatura.jpg" alt="licenciatura"></a> </div>
                  <div class="cube__face cube__face--right"> <a href="https://juno.uam.mx:8443/srh/web/egwbt001" target="_blank" rel="noopener noreferrer"><img src="./imgs/logos/egresados2.jpg" alt="Imagen 2"></a> </div>
                  <div class="cube__face cube__face--back"> <a href="https://sae.uam.mx/siae/acceso_siia.html" target="_blank" rel="noopener noreferrer"><img src="./imgs/logos/academicos.jpg" alt="Imagen 3"></a> </div>
                  <div class="cube__face cube__face--left"> <a href="https://siae.uam.mx:8443/sae/pos/EPRCWBUGI001" target="_blank" rel="noopener noreferrer"><img src="./imgs/logos/posgrado.jpg" alt="Imagen 4"></a> </div>
                  
                  <!-- Las 2 caras verticales se quedan sin imágenes -->
                  <div class="cube__face cube__face--top"></div>
                  <div class="cube__face--bottom"></div>
                </div>
              </div>
            </div>
            <div>&nbsp;</div>
            <div>&nbsp;</div>
            <div>&nbsp;</div>
            <div align="center" class="text-muted small" style="color: crimson;">Da clic en el modulo de informaci&oacute;n deseado.</div>
          </div>
        </div>
        <!-----------------------------> 
        <!----fin----Modulos-----------> 
        <!-----------------------------> 
        <!-----------------------------> 
        <!------------Avisos-----------> 
        <!----------------------------->
        <div class="sm:d-flex justify-content-center align-items-center p-12 mb-3">
          <div class="container text-center">
            <div align="center">
              <h2 class="titulo-rojo">Avisos</h2>
            </div>
            <!-- Bootstrap Carousel -->
            <div id="posterSlider" class="carousel slide" data-bs-autoplay="true"> 
              <div class="carousel-inner">
                <?php
                $imagenes = $obtenerImagenesSeguras('./imgs/avisos/');
                $contimagenes = count($imagenes);
                if ($contimagenes > 0) {
                    foreach ($imagenes as $index => $rutaImagen) {
                        $bandactive = ($index === 0) ? " active" : "";
                        ?>
                <div class="carousel-item<?= $bandactive ?>" align="center"> <img src="<?= $esc($rutaImagen) ?>" class="d-block h-100 rounded-5" alt="Aviso <?= $index + 1 ?>"> </div>
                <?php
                    }
                } else {
                    echo '<div class="carousel-item active"><div class="text-center p-5"><h5>No se encontraron imágenes en la carpeta.</h5></div></div>';
                }

                ?>
              </div>
              <!-- Controles de Navegación (Flechas) -->
              <div class="d-flex justify-content-between align-items-center">
                <div class="carousel-indicators">
                  <?php
                  if ($contimagenes > 0) {
                      for ($i = 0; $i < $contimagenes; $i++) {
                          if ($i === 0) {
                              ?>
                  <button type="button" data-bs-target="#posterSlider" data-bs-slide-to="<?= $i ?>" class="active" aria-current="true" aria-label="Slide <?= $i + 1 ?>"></button>
                  <?php } else { ?>
                  <button type="button" data-bs-target="#posterSlider" data-bs-slide-to="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                  <?php }}} else { ?>
                  <button type="button" data-bs-target="#posterSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <?php } ?>
                </div>
                <div>
                  <button class="btn-icon btn-sm carousel-control-play-pause" type="button" data-bs-target="#posterSlider" aria-label="Pause" data-bs-pause-label="Pause" data-bs-play-label="Play"> <span class="carousel-icon-pause" aria-hidden="true"></span> <span class="carousel-icon-play" aria-hidden="true"></span> </button>
                  <button class="btn-icon btn-sm" type="button" data-bs-target="#posterSlider" data-bs-slide="prev"> <span class="carousel-icon-prev" aria-hidden="true"></span> <span class="visually-hidden">Previous</span> </button>
                  <button class="btn-icon btn-sm" type="button" data-bs-target="#posterSlider" data-bs-slide="next"> <span class="carousel-icon-next" aria-hidden="true"></span> <span class="visually-hidden">Next</span> </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-----------------------------> 
        <!-----fin----Avisos-----------> 
        <!----------------------------->
      
        <!-----------------------------> 
        <!-----------Interes-----------> 
        <!----------------------------->
        <div class="container text-center p-12 my-3 bg-subtle-danger bg-30">
          <div align="center">
            <h2 class="titulo-rojo">Inter&eacute;s general</h2>
          </div>
          <div class="d-flex flex-wrap justify-content-between align-items-center"> 
            <div class="p-12 rounded mx-auto d-block"><a href="./dedicacion.php" style="color: inherit; text-decoration: none;"><i class="bi bi-clock fg-danger" style="font-size: 8rem;"></i><br>
              Cambio de tiempo<br>
              de dedicaci&oacute;n</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./idioma.php" style="color: inherit; text-decoration: none;"><i class="bi bi-translate fg-danger" style="font-size: 8rem;"></i><br>
              Registro de<br>
              idioma</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./guias/guia_titulo_lic.pdf" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;"><i class="bi bi-mortarboard fg-danger" style="font-size: 8rem;"></i><br>
              Titulaci&oacute;n</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./area.php" style="color: inherit; text-decoration: none;"><i class="bi bi-file-earmark-check fg-danger" style="font-size: 8rem;"></i><br>
              &Aacute;rea de<br>
              concentraci&oacute;n</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="#" style="color: inherit; text-decoration: none;"><i class="bi bi-question-diamond fg-danger" style="font-size: 8rem;"></i><br>
              Preguntas frecuentes</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./credencial_lic.php" style="color: inherit; text-decoration: none;"><i class="bi bi-person-vcard fg-danger" style="font-size: 8rem;"></i><br>
              Credencial de<br>
              alumno</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./cambio_lic.php" style="color: inherit; text-decoration: none;"><i class="bi bi-shuffle fg-danger" style="font-size: 8rem;"></i><br>
              Cambio de<br>
              carrera</a></div>
            <div class="p-12 rounded mx-auto d-block"><a href="./constancias_lic.php" style="color: inherit; text-decoration: none;"><i class="bi bi-file-earmark-text fg-danger" style="font-size: 8rem;"></i><br>
              Constancias</a></div>
          </div>
        </div>
        <!-----------------------------> 
        <!----fin----Interes-----------> 
        <!-----------------------------> 
        <!-----------------------------> 
        <!--------Divisiones-----------> 
        <!----------------------------->
        <div class="col-md-12 mt-12" align="center">
          <h2 class="titulo-rojo">Divisiones Acad&eacute;micas</h2>
        </div>
        <div class="contains-inline my-6">
          <div class="card-group"> <a href="https://cbi.azc.uam.mx/" target="_blank" rel="noopener noreferrer" class="card hover-lift text-decoration-none">
            <div class="card theme-inverse"> <img src="./imgs/logos/CBI.jpg" class="card-img" alt="CBI">
              <div class="card-img-overlay">
                <h4 class="card-title"></h4>
                <p class="card-text"></p>
                <p class="card-text"><small></small></p>
              </div>
            </div>
            </a> <a href="https://digitaldcsh.azc.uam.mx/" target="_blank" rel="noopener noreferrer" class="card hover-lift text-decoration-none">
            <div class="card theme-inverse"> <img src="./imgs/logos/CSH.jpg" class="card-img" alt="CSH">
              <div class="card-img-overlay">
                <h4 class="card-title"></h4>
                <p class="card-text"></p>
                <p class="card-text"><small></small></p>
              </div>
            </div>
            </a> <a href="https://cyad.azc.uam.mx/1index.php" target="_blank" rel="noopener noreferrer" class="card hover-lift text-decoration-none">
            <div class="card theme-inverse"> <img src="./imgs/logos/CAD.jpg" class="card-img" alt="CyAD">
              <div class="card-img-overlay">
                <h4 class="card-title"></h4>
                <p class="card-text"></p>
                <p class="card-text"><small></small></p>
              </div>
            </div>
            </a> </div>
        </div>
        <!-----------------------------> 
        <!---fin-----Divisiones--------> 
        <!----------------------------->
        <div>&nbsp;</div>
</div>
<?php
echo fcse(0, 0);
?>