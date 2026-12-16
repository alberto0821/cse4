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
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Pos</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_pos.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Constancias de Posgrado</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Constancias de posgrado </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="table-responsive">
          <table class="table md:table-stacked table-striped table-hover">
            <thead>
              <tr align="center">
                <th scope="col">Tipo de Constancia / Documento</th>
                <th scope="col">Forma de Solicitud y Expedici&oacute;n</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">&Uacute;nica</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para SECIHTI</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Creditos cubiertos</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Profesiones</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / F&iacute;sica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Pensi&oacute;n (IMSS / ISSSTE)</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / F&iacute;sica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Migraci&oacute;n (INM)</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / F&iacute;sica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias_p.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia de Vacaciones (Descuento en Transporte)</a></td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Modulo de Imformaci&oacute;n Escolar / Digital</td>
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