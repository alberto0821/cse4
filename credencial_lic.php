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
    <div class="md:col-12"> 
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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Credencial</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Credencial de alumno </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="table-responsive">
          <table class="table md:table-stacked table-striped table-hover">
            <thead>
              <tr align="center">
                <th scope="col">Gu&iacute;a</th>
                <th scope="col">Poblaci&oacute;n objetivo</th>
                <th scope="col">Costo</th>
                <th scope="col">Periodo de solicitud</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td data-cell="Gu&iacute;a"><a href="./guias/expedicion_credencial.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Expedición (1.ª vez)</a></td>
                <td data-cell="Poblaci&oacute;n objetivo">Nuevo ingreso (Licenciatura y Posgrado), segunda carrera, cambio de unidad, movilidad, participantes e invitados.</td>
                <td data-cell="Costo">Sin costo.</td>
                <td data-cell="Periodo de solicitud">Semanas 1 a 11 del trimestre lectivo.</td>
              </tr>
              <tr>
                <td data-cell="Gu&iacute;a"><a href="./guias/reposicion_credencial.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Reposici&oacute;n</a></td>
                <td data-cell="Poblaci&oacute;n objetivo">Alumnado, invitados o participantes inscritos/reinscritos de Licenciatura o Posgrado.</td>
                <td data-cell="Costo">1.ª vez: $50 MXN (nac.) / $90 MXN (ext.).</br>
                  2.ª o más: $100 MXN (nac.) / $180 MXN (ext.).</td>
                <td data-cell="Periodo de solicitud">Semanas 1 a 11 del trimestre lectivo.</td>
              </tr>
              <tr>
                <td data-cell="Gu&iacute;a"><a href="./guias/g_resello.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Resello anual</a></td>
                <td data-cell="Poblaci&oacute;n objetivo">Alumnado, invitados o participantes con credencial vigente en buen estado.</td>
                <td data-cell="Costo">Sin costo.</td>
                <td data-cell="Periodo de solicitud">Semanas 1 a 11 del trimestre lectivo (tras 1 año del último resello).</td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-------------------------------> 
      </article>
      <div>&nbsp;</div>
      <!-- <hr class="my-4">--> 
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>