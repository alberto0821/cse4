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
  <div class="row">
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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Certificado Total</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Expedici&oacute;n de Certificado Total de Estudios</h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="text-balance">
          <p>El <strong>Certificado Total de Estudios</strong> es un documento oficial que se genera una vez que se ha cubierto el <strong>100 % de los cr&eacute;ditos</strong> del plan de estudios; en &eacute;l se registran las Unidades de Ense&ntilde;anza Aprendizaje (UEA) que se cursaron, con el promedio num&eacute;rico.</p>
          <div>&nbsp;</div>
          <p><strong>Periodo de solicitud y duplicados:</strong> El tr&aacute;mite se solicita &uacute;nicamente durante la <strong>semana 1 a la 11</strong> del trimestre en curso. Si eres <strong>EGRESADO TITULADO</strong>, puedes solicitar un duplicado del certificado cubriendo los mismos requisitos.</p>
        </div>
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones generales y procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>

        <!-- PASO 1 -->
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Requisitos acad&eacute;micos previos</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> <strong>Requisitos generales</strong>
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li><strong>Haber cubierto la totalidad (100 %) de los cr&eacute;ditos establecidos en el plan de estudios vigente.</strong></li>
              <div>&nbsp;</div>
              <li>Contar con Estado 12 (cr&eacute;ditos cubiertos), Estado 6 (egresado) o Estado 5 (titulado).</li>
              <div>&nbsp;</div>
              <li><strong>Restricciones para Licenciatura: </strong>No se admiten solicitudes de alumnos que no hayan concluido el plan de estudios o que tengan baja reglamentaria.</li>
              <div>&nbsp;</div>
              <li><strong>Restricciones para Posgrado: </strong>Es obligatorio tener liberada en el SAE el Acta de Grado. Adem&aacute;s, cuando el plan de estudios lo exija como requisito de titulaci&oacute;n, deben estar liberados los siguientes rubros:</li>
              <div>&nbsp;</div>
              <ul>
                <li>Id&oacute;nea Comunicaci&oacute;n de Resultados (ICR) o Acta de Disertaci&oacute;n P&uacute;blica.</li>
                <div>&nbsp;</div>
                <li>Idioma.</li>
                <div>&nbsp;</div>
                <li>Presentaci&oacute;n p&uacute;blica.</li>
                <div>&nbsp;</div>
                <li>Publicaci&oacute;n de un art&iacute;culo en revistas reconocidas.</li>
              </ul>
            </ul>
          </div>
        </div>
        <div>&nbsp;</div>

        <!-- PASO 2 -->
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Formatos de solicitud</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Descarga y llena el formato correspondiente de acuerdo con tu nivel de estudios (gu&aacute;rdalo en el escritorio de tu computadora, ll&eacute;nalo digitalmente en formato PDF e impr&iacute;melo):
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_lic.pdf" target="_blank" rel="noopener noreferrer">Licenciatura</a>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_cbi.pdf" target="_blank" rel="noopener noreferrer">Posgrado CBI</a>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_csh.pdf" target="_blank" rel="noopener noreferrer">Posgrado CSH</a>
            <div>&nbsp;</div>
            <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_cad.pdf" target="_blank" rel="noopener noreferrer">Posgrado CAD</a>
          </div>
        </div>
        <div>&nbsp;</div>

        <!-- PASO 3 -->
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Especificaciones de las fotograf&iacute;as</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Presenta <strong>dos (2) fotograf&iacute;as por cada tr&aacute;mite</strong>, cumpliendo con todas las siguientes caracter&iacute;sticas:
          <div>&nbsp;</div>
          <div class="text-balance ms-12">
            <ul>
              <li><strong>Formato y medidas: </strong>Tama&ntilde;o infantil (2.5 X 3.0 cm), a color e impresas en papel mate.</li>
              <div>&nbsp;</div>
              <li><strong>Toma: </strong>De frente, con fondo blanco, con retoque y sin lentes.</li>
              <div>&nbsp;</div>
              <li><strong>Calidad y restricciones: </strong>Tomadas en estudio fotogr&aacute;fico. <strong>No se aceptar&aacute;n fotograf&iacute;as instant&aacute;neas, digitales ni reproducciones</strong>; si no cumplen con las caracter&iacute;sticas antes citadas, no se aceptar&aacute;n.</li>
              <div>&nbsp;</div>
              <li><strong>Identificaci&oacute;n: </strong>Anota tu nombre completo y matr&iacute;cula al reverso de cada fotograf&iacute;a.</li>
              <div>&nbsp;</div>
              <li><strong>Vestimenta: </strong>Con ropa formal al momento de la toma. En el caso de las mujeres, pueden llevar el cabello suelto o recogido, ya que ambas opciones son aceptadas.</li>
            </ul>
          </div>
        </div>
        <div>&nbsp;</div>

        <!-- PASO 4 -->
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Costos y modalidades de pago</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Tarifas por cada certificado</strong>
              <div>&nbsp;</div>
              <ul>
                <li>Solicitantes nacionales: <strong>$8.60 MXN</strong> (ocho pesos con sesenta centavos).</li>
                <div>&nbsp;</div>
                <li>Solicitantes extranjeros: <strong>$43.00 MXN</strong> (cuarenta y tres pesos).</li>
                <div>&nbsp;</div>
                <li><strong>Certificaci&oacute;n para apostilla: </strong>Si vas a requerir apostillar el certificado total de estudios, deber&aacute;s solicitar tu certificado <em>con certificaci&oacute;n</em>; por este tr&aacute;mite se debe realizar un pago adicional de <strong>$11.00 MXN</strong> (nacional) y <strong>$55.00 MXN</strong> (extranjero).</li>
              </ul>
            </li>
            <div>&nbsp;</div>
            <li><strong>Opciones de pago</strong>
              <div>&nbsp;</div>
              <ul>
                <li><strong>En Secci&oacute;n de Caja de la Unidad: </strong>Acude al <strong>Edificio "C", 3er piso</strong>, en horario de <strong>10:00 a 14:00 horas y de 16:00 a 17:30 horas</strong> (d&iacute;as h&aacute;biles). Debes presentar la Solicitud de pago previamente impresa y llenada en formato PDF.</li>
                <div>&nbsp;</div>
                <li><strong>Dep&oacute;sito o transferencia bancaria </strong>(traer impreso el comprobante):</li>
                <div>&nbsp;</div>
                <ul>
                  <li><strong>Instituci&oacute;n bancaria: </strong>Banco Nacional de M&eacute;xico (Banamex)</li>
                  <div>&nbsp;</div>
                  <li><strong>N&uacute;mero de cuenta: </strong>4166435</li>
                  <div>&nbsp;</div>
                  <li><strong>Sucursal: </strong>246</li>
                  <div>&nbsp;</div>
                  <li><strong>CLABE interbancaria: </strong>002180024641664356</li>
                  <div>&nbsp;</div>
                  <li><strong>Nombre del beneficiario: </strong>UNIVERSIDAD AUT&Oacute;NOMA METROPOLITANA</li>
                </ul>
              </ul>
            </li>
          </ul>
        </div>
        <div>&nbsp;</div>

        <!-- PASO 5 -->
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Entrega de documentos, tiempos y seguimiento</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ol>
            <li><strong>Documentaci&oacute;n requerida:</strong>
              <div>&nbsp;</div>
              <ul>
                <li>Formato de solicitud requisitado (llenado e impreso).</li>
                <div>&nbsp;</div>
                <li>Solicitud de pago (impresa y llenada en PDF) junto con el comprobante de pago o transferencia impreso.</li>
                <div>&nbsp;</div>
                <li>Dos fotograf&iacute;as por cada certificado con las especificaciones indicadas.</li>
              </ul>
            </li>
            <div>&nbsp;</div>
            <li><strong>Lugar y horario de atenci&oacute;n (recepci&oacute;n y entrega): </strong>La solicitud para el tr&aacute;mite, las fotograf&iacute;as y el comprobante de pago se entregan en la <strong>Secci&oacute;n de Registro Acad&eacute;mico de la Coordinaci&oacute;n de Sistemas Escolares (Edificio T-PB)</strong>, con el analista correspondiente a tu divisi&oacute;n, de <strong>lunes a viernes de 10:00 a 13:30 horas y de 15:00 a 17:30 horas</strong>, en d&iacute;as h&aacute;biles.</li>
            <div>&nbsp;</div>
            <li><strong>Duraci&oacute;n del tr&aacute;mite: </strong>De <strong>8 a 10 d&iacute;as h&aacute;biles</strong>, contados a partir del d&iacute;a h&aacute;bil siguiente a la recepci&oacute;n de tus documentos.</li>
            <div>&nbsp;</div>
            <li><strong>Consulta de disponibilidad: </strong>Para consultar la disponibilidad del documento podr&aacute;s acceder al portal oficial dando clic en el siguiente bot&oacute;n:
              <div>&nbsp;</div>
              <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./seguimiento.php" target="_self">Consulta tu certificado</a>
            </li>
            <div>&nbsp;</div>
            <li><strong>Recolecci&oacute;n del certificado: </strong>Para recoger el certificado de estudios deber&aacute;s presentar la <strong>copia del formato</strong> que te fue entregada cuando iniciaste el tr&aacute;mite.</li>
            <div>&nbsp;</div>
            <li><strong>Tr&aacute;mite a trav&eacute;s de otra persona: </strong>Si no te es posible acudir personalmente para solicitar o recoger el tr&aacute;mite, podr&aacute; hacerse a trav&eacute;s de otra persona con <strong>carta poder simple</strong>, acompa&ntilde;ada de copia de una identificaci&oacute;n oficial de quien otorga y de quien recibe el poder.</li>
          </ol>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance">
          <em>Actualizaci&oacute;n: Noviembre 2026</em>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/certificado_total.pdf" target="_blank" rel="noopener noreferrer">Certificado</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Formatos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_lic.pdf" target="_blank" rel="noopener noreferrer">Licenciatura</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_cbi.pdf" target="_blank" rel="noopener noreferrer">Posgrado CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_csh.pdf" target="_blank" rel="noopener noreferrer">Posgrado CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./formatos/cert_pos_cad.pdf" target="_blank" rel="noopener noreferrer">Posgrado CAD</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Informes y Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSE</a>
          <div>&nbsp;</div>
          <div>
            <strong>Tel&eacute;fonos:</strong><br>
            55 5318-9289<br>
            55 5318-9290
          </div>
          <div>&nbsp;</div>
          <div>
            <strong>Correo electr&oacute;nico:</strong><br>
            secra@azc.uam.mx
          </div>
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