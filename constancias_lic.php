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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Constancias de licenciatura</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Constancias de licenciatura </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="table-responsive">
          <table class="table md:table-stacked table-striped table-hover">
            <thead>
              <tr align="center">
                <th scope="col">Tipo de Constancia / Documento</th>
                <th scope="col">Informaci&oacute;n que contiene y Requisitos</th>
                <th scope="col">Forma de Solicitud y Expedici&oacute;n</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia UAM (General)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, plan de estudios, estado acad&eacute;mico, periodo del trimestre, periodo intertrimestral y vacacional, UEA inscritas, porcentaje de avance, promedio general y registro SEP.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia de Cr&eacute;ditos</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, plan de estudios, trimestre de inicio de los estudios, listado de calificaciones por trimestre con grupo y calificaci&oacute;n, &uacute;ltimo trimestre de reinscripci&oacute;n, n&uacute;mero de cr&eacute;ditos contabilizados, total de cr&eacute;ditos del plan de estudios, porcentaje de avance y promedio general.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Historia Acad&eacute;mica con Promedio</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, plan de estudios, trimestre de inicio de los estudios, listado de calificaciones por trimestre con grupo y calificaci&oacute;n, &uacute;ltimo trimestre de reinscripci&oacute;n, n&uacute;mero de cr&eacute;ditos contabilizados, total de cr&eacute;ditos del plan de estudios, porcentaje de avance y promedio general.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia Beca TELMEX</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, plan de estudios, estado acad&eacute;mico, UEA inscritas, n&uacute;mero de cr&eacute;ditos contabilizados, porcentaje de avance, ubicaci&oacute;n de trimestre, UEA acreditadas del &uacute;ltimo trimestre cursado con calificaci&oacute;n, promedio del &uacute;ltimo trimestre cursado, promedio general, periodo del trimestre y periodo intertrimestral.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia de Periodo Intertrimestral</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, periodo intertrimestral (vacaciones) y periodo del siguiente trimestre lectivo.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Correo Electr&oacute;nico Institucional / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia de Vacaciones (Descuento en Transporte)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, divisi&oacute;n, plan de estudios, estado acad&eacute;mico, periodo vacacional y texto de solicitud de descuento en transporte concesionado. (Se descarga en el M&oacute;dulo de Informaci&oacute;n Escolar).</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Modulo de Imformaci&oacute;n Escolar / Digital</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Pensi&oacute;n (IMSS / ISSSTE)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Matr&iacute;cula, nombre completo, divisi&oacute;n, plan de estudios, dedicaci&oacute;n (tiempo completo o medio tiempo), trimestre de inicio, periodo del trimestre lectivo, periodo intertrimestral (vacaciones), n&uacute;mero de CCT y n&uacute;mero de registro ante la DGP.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / Fisica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Carta de Pasante (DGP)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Requisitos: Estar inscrito(a) al trimestre con UEA, no adeudar UEA del 1.º al 6.º trimestre y contar con promedio m&iacute;nimo de 7.00.</br>
                  (Contiene la informaci&oacute;n acad&eacute;mica oficial requerida para el tr&aacute;mite ante la Direcci&oacute;n General de Profesiones).</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / Fisica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Constancia para Migraci&oacute;n (INM)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Requisitos: Estar inscrito(a) a UEA en el trimestre lectivo.</br>
                  Contenido: Oficio dirigido al Instituto Nacional de Migraci&oacute;n (INM) donde se informa que la persona solicitante contin&uacute;a estudiando en la UAM-Azcapotzalco, incluyendo datos acad&eacute;micos y personales requeridos.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / Fisica</td>
              </tr>
              <tr>
                <td data-cell="Tipo de Constancia / Documento"><a href="./guias/g_constancias.pdf" style="color: crimson;" target="_blank" rel="noopener noreferrer">Tr&aacute;mite de Exenci&oacute;n (Licenciatura en Econom&iacute;a)</a></td>
                <td data-cell="Informaci&oacute;n que contiene y Requisitos">Requisitos / Beneficio: Alumnado que al cubrir 429 cr&eacute;ditos haya obtenido un promedio m&iacute;nimo de 9.00. Permite optar por la exenci&oacute;n del trabajo de investigaci&oacute;n requerido por las &aacute;reas de concentraci&oacute;n.</td>
                <td data-cell="Forma de Solicitud y Expedici&oacute;n">Ventanillas CSE / Fisica</td>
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