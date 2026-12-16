<?php
declare(strict_types=1);

require("./conex/lib.php");


/**
 * Directorio Institucional Inteligente
 * Estructura: 1 Coordinación + 3 Secciones (25 integrantes)
 * Stack: PHP 8+ | HTML5 | Bootstrap 6 (v6.0.0-alpha.1)
 */

$directorio = [
    'coordinacion' => [
        'id'          => 'coord-general',
        'titulo'      => 'Coordinación de Sistemas Escolares',
        'subtitulo'   => 'Dirección, planeación normativa y supervisión escolar',
        'icono'       => 'bi-building-gear',
        'color'       => '#CD032E',
        'ubicacion'   => 'Edificio "t" · Planta Baja ',
        'personal'    => [
            [
                'nombre'    => 'Lic. Jorge Gómez Alvárez',
                'cargo'     => 'Coordinador',
                'nivel'     => 'direccion',
				'telefono'  => '+52 55 5318 9000',
                'extension' => '9307',
                'correo'    => 'ccse@azc.uam.mx',
                'estado'    => 'Disponible',
                'modulo'    => 'Oficina de la Coordinación'
            ],
            [
                'nombre'    => 'Lic. Mariana Solís Herrera',
                'cargo'     => 'Asistente Administrativa',
                'nivel'     => 'administrativo',
				'telefono'  => '+52 55 5318 9000',
                'extension' => '1002',
                'correo'    => 'm.solis@azc.uam.mx',
                'estado'    => 'Disponible',
                'modulo'    => 'Oficina A-202'
            ],
            [
                'nombre'    => 'C. Valeria Guzmán Ortiz',
                'cargo'     => 'Secretaria',
                'nivel'     => 'administrativo',
				'telefono'  => '+52 55 5318 9000',
                'extension' => '1003',
                'correo'    => 'v.guzman@azc.uam.mx',
                'estado'    => 'En atención',
                'modulo'    => 'Recepción Coordinación A-200'
            ],
            [
                'nombre'    => 'C. Roberto Domínguez Cruz',
                'cargo'     => 'Auxiliar de Oficina',
                'nivel'     => 'operativo',
				'telefono'  => '+52 55 5318 9000',
                'extension' => '1004',
                'correo'    => 'r.dominguez@azc.uam.mx',
                'estado'    => 'Disponible',
                'modulo'    => 'Archivo y Gestión A-203'
            ],
        ]
    ],
    'secciones' => [
        [
            'id'        => 'sec-registro-academico',
            'titulo'    => 'Sección de Registro Académico',
            'subtitulo' => 'Historial académico, actas de calificación y certificaciones',
            'icono'     => 'bi-mortarboard',
            'color'     => '#6d28d9',
            'ubicacion' => 'Edificio A · Planta Baja · Módulo 1',
            'personal'  => [
                [
                    'nombre'    => 'Mtra. Claudia Patricia Reyes',
                    'cargo'     => 'Jefa',
                    'nivel'     => 'jefatura',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2101',
                    'correo'    => 'c.reyes@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Jefatura RA-01'
                ],
                [
                    'nombre'    => 'C. Daniela Navarro Peña',
                    'cargo'     => 'Secretaria',
                    'nivel'     => 'administrativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2102',
                    'correo'    => 'd.navarro@azc.uam.mx',
                    'estado'    => 'En ventanilla',
                    'modulo'    => 'Recepción RA-02'
                ],
                [
                    'nombre'    => 'Ing. Fernando Castillejos Mora',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2103',
                    'correo'    => 'f.castillejos@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Cubículo RA-03'
                ],
                [
                    'nombre'    => 'Ing. Sofía Alejandra Treviño',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2104',
                    'correo'    => 's.trevino@azc.uam.mx',
                    'estado'    => 'En soporte',
                    'modulo'    => 'Cubículo RA-04'
                ],
                [
                    'nombre'    => 'Lic. Héctor Manuel Paredes',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2105',
                    'correo'    => 'h.paredes@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Cubículo RA-05'
                ],
                [
                    'nombre'    => 'Ing. Karla Jiménez Vázquez',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2106',
                    'correo'    => 'k.jimenez@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Cubículo RA-06'
                ],
            ]
        ],
        [
            'id'        => 'sec-analisis-programacion',
            'titulo'    => 'Sección de Análisis y Programación Escolar',
            'subtitulo' => 'Automatización escolar, bases de datos y programación de ciclos',
            'icono'     => 'bi-cpu',
            'color'     => '#0f766e',
            'ubicacion' => 'Edificio B · Primer Nivel · Ala Sur',
            'personal'  => [
                [
                    'nombre'    => 'Mtro. Alberto Alvarez Hernandez',
                    'cargo'     => 'Jefe',
                    'nivel'     => 'jefatura',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '9294',
                    'correo'    => 'secpro@azc.uam.mx',
                    'estado'    => 'En reunión',
                    'modulo'    => 'Jefatura AP-01'
                ],
                [
                    'nombre'    => 'C. Gabriela Morales Aguilar',
                    'cargo'     => 'Secretaria',
                    'nivel'     => 'administrativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2202',
                    'correo'    => 'g.morales@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Recepción AP-02'
                ],
                [
                    'nombre'    => 'Lic. Jorge Alberto Lozano',
                    'cargo'     => 'Responsable de Mesa',
                    'nivel'     => 'operativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2203',
                    'correo'    => 'j.lozano@azc.uam.mx',
                    'estado'    => 'En atención',
                    'modulo'    => 'Mesa de Control AP-03'
                ],
                [
                    'nombre'    => 'Ing. Andrea Paola Cervantes',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2204',
                    'correo'    => 'a.cervantes@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Laboratorio AP-04'
                ],
                [
                    'nombre'    => 'Ing. Diego Armando Cárdenas',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2205',
                    'correo'    => 'd.cardenas@azc.uam.mx',
                    'estado'    => 'En soporte',
                    'modulo'    => 'Laboratorio AP-05'
                ],
                [
                    'nombre'    => 'Ing. Natalia Fuentes Estrada',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2206',
                    'correo'    => 'n.fuentes@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Laboratorio AP-06'
                ],
            ]
        ],
        [
            'id'        => 'sec-registro-escolar',
            'titulo'    => 'Sección de Registro Escolar',
            'subtitulo' => 'Inscripciones, reinscripciones, credenciales y atención en ventanilla',
            'icono'     => 'bi-card-checklist',
            'color'     => '#b45309',
            'ubicacion' => 'Edificio A · Planta Baja · Ventanillas 1 a 6',
            'personal'  => [
                [
                    'nombre'    => 'Lic. Ricardo Antonio Salgado',
                    'cargo'     => 'Jefe de Sección',
                    'nivel'     => 'jefatura',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2301',
                    'correo'    => 'r.salgado@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Jefatura RE-01'
                ],
                [
                    'nombre'    => 'C. Patricia Elena Ibarra',
                    'cargo'     => 'Secretaria',
                    'nivel'     => 'administrativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2302',
                    'correo'    => 'p.ibarra@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Recepción RE-02'
                ],
                [
                    'nombre'    => 'Lic. Mónica Beatriz Villalobos',
                    'cargo'     => 'Responsable de Mesa',
                    'nivel'     => 'operativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2303',
                    'correo'    => 'm.villalobos@azc.uam.mx',
                    'estado'    => 'En ventanilla',
                    'modulo'    => 'Mesa Central RE-03'
                ],
                [
                    'nombre'    => 'C. Óscar Iván Montoya',
                    'cargo'     => 'Oficinista',
                    'nivel'     => 'operativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2304',
                    'correo'    => 'o.montoya@azc.uam.mx',
                    'estado'    => 'En ventanilla',
                    'modulo'    => 'Ventanilla 1 · RE-04'
                ],
                [
                    'nombre'    => 'C. Teresa de Jesús Cabrera',
                    'cargo'     => 'Oficinista',
                    'nivel'     => 'operativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2305',
                    'correo'    => 't.cabrera@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Ventanilla 2 · RE-05'
                ],
                [
                    'nombre'    => 'C. Sergio Daniel Orozco',
                    'cargo'     => 'Oficinista',
                    'nivel'     => 'operativo',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2306',
                    'correo'    => 's.orozco@azc.uam.mx',
                    'estado'    => 'En ventanilla',
                    'modulo'    => 'Ventanilla 3 · RE-06'
                ],
                [
                    'nombre'    => 'Ing. Lorena Guadalupe Silva',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2307',
                    'correo'    => 'l.silva@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Cubículo RE-07'
                ],
                [
                    'nombre'    => 'Ing. Mauricio Alejandro Tapia',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2308',
                    'correo'    => 'm.tapia@azc.uam.mx',
                    'estado'    => 'En soporte',
                    'modulo'    => 'Cubículo RE-08'
                ],
                [
                    'nombre'    => 'Lic. Daniela Fernanda Ríos',
                    'cargo'     => 'Analista de Sistemas Escolares',
                    'nivel'     => 'analista',
					'telefono'  => '+52 55 5318 9000',
                    'extension' => '2309',
                    'correo'    => 'd.rios@azc.uam.mx',
                    'estado'    => 'Disponible',
                    'modulo'    => 'Cubículo RE-09'
                ],
            ]
        ]
    ]
];

// Aplanar registros para métricas y exportación CSV
$todosLosRegistros = [];
foreach ($directorio['coordinacion']['personal'] as $persona) {
    $todosLosRegistros[] = array_merge($persona, [
        'area_id'    => $directorio['coordinacion']['id'],
        'area'       => $directorio['coordinacion']['titulo'],
        'area_color' => $directorio['coordinacion']['color'],
        'ubicacion'  => $directorio['coordinacion']['ubicacion'],
    ]);
}
foreach ($directorio['secciones'] as $seccion) {
    foreach ($seccion['personal'] as $persona) {
        $todosLosRegistros[] = array_merge($persona, [
            'area_id'    => $seccion['id'],
            'area'       => $seccion['titulo'],
            'area_color' => $seccion['color'],
            'ubicacion'  => $seccion['ubicacion'],
        ]);
    }
}

// Exportación dinámica a CSV compatible con Excel
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="directorio_institucional_' . date('Y-m-d') . '.csv"');
    $salida = fopen('php://output', 'w');
    fwrite($salida, "\xEF\xBB\xBF"); // BOM UTF-8
    fputcsv($salida, ['Área / Sección', 'Cargo', 'Nombre', 'Teléfono', 'Extensión', 'Correo Institucional', 'Módulo', 'Estado']);
    foreach ($todosLosRegistros as $reg) {
        fputcsv($salida, [
            $reg['area'],
            $reg['cargo'],
            $reg['nombre'],
			$reg['telefono'],
            $reg['extension'],
            $reg['correo'],
            $reg['modulo'],
            $reg['estado'],
        ]);
    }
    fclose($salida);
    exit;
}

// Cálculo automático de KPIs
$totalPersonal  = count($todosLosRegistros);
$totalMando     = count(array_filter($todosLosRegistros, fn($p) => in_array($p['nivel'], ['direccion', 'jefatura'], true)));
$totalAnalistas = count(array_filter($todosLosRegistros, fn($p) => $p['nivel'] === 'analista'));
$totalOperativo = count(array_filter($todosLosRegistros, fn($p) => in_array($p['nivel'], ['administrativo', 'operativo'], true)));

function obtenerIniciales(string $nombre): string
{
    $limpio = preg_replace('/^(Dr\.|Mtra\.|Ing\.|Lic\.|C\.)\s+/u', '', $nombre);
    $partes = preg_split('/\s+/u', trim((string)$limpio));
    $primera = mb_substr($partes[0] ?? '', 0, 1);
    $segunda = mb_substr($partes[1] ?? '', 0, 1);
    return mb_strtoupper($primera . $segunda);
}

function claseEstado(string $estado): string
{
    return match ($estado) {
        'Disponible'   => 'text-bg-success',
        'En ventanilla'=> 'text-bg-primary',
        'En soporte'   => 'text-bg-info',
        'En atención'  => 'text-bg-warning',
        default        => 'text-bg-secondary',
    };
}
echo pcse(0, 0);

?>
<div class="contenido-int">
  <div>&nbsp;</div>
    <!-- Bootstrap 6.0.0-alpha.1 CSS 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">-->
        <!-- Barra de Búsqueda, Filtros y Cambio de Vista -->
        <section class="card border-0 shadow-sm rounded-4 mb-4 no-print">
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 lg:col-5">
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary"><i class="bi bi-search"></i></span>
                            <input type="search" id="searchInput" class="form-control"
                                   placeholder="Buscar por nombre, cargo, extensión o módulo...">
                        </div>
                    </div>

                    <div class="col-12 md:col-6 lg:col-3">
                        <select id="areaFilter" class="form-select" aria-label="Filtrar por área">
                            <option value="all">Todas las áreas (1 Coord. + 3 Secc.)</option>
                            <option value="<?= htmlspecialchars($directorio['coordinacion']['id']) ?>">
                                <?= htmlspecialchars($directorio['coordinacion']['titulo']) ?> (4)
                            </option>
                            <?php foreach ($directorio['secciones'] as $sec): ?>
                                <option value="<?= htmlspecialchars($sec['id']) ?>">
                                    <?= htmlspecialchars($sec['titulo']) ?> (<?= count($sec['personal']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 md:col-6 lg:col-2">
                        <select id="roleFilter" class="form-select" aria-label="Filtrar por perfil">
                            <option value="all">Todos los puestos</option>
                            <option value="direccion,jefatura">Coordinador / Jefaturas</option>
                            <option value="analista">Analistas de Sistemas</option>
                            <option value="administrativo">Secretarias / Asistente</option>
                            <option value="operativo">Resp. Mesa / Oficinistas / Aux.</option>
                        </select>
                    </div>

                    <div class="col-12 lg:col-2 d-flex justify-content-end">
                        <div class="btn-group w-100" role="group" aria-label="Modo de visualización">
                            <button type="button" class="btn btn-primary active" id="btnViewOrg">
                                <i class="bi bi-diagram-3 me-1"></i> Tarjetas
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="btnViewTable">
                                <i class="bi bi-table me-1"></i> Tabla
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top small text-body-secondary">
                    <span id="resultCounter">Mostrando <strong><?= $totalPersonal ?></strong> de <?= $totalPersonal ?> integrantes</span>
                    <button type="button" id="btnResetFilters" class="btn btn-link btn-sm text-decoration-none p-0 d-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Restablecer filtros
                    </button>
                </div>
            </div>
        </section>

        <!-- Mensaje sin resultados -->
        <div id="emptyState" class="alert alert-light border text-center py-5 rounded-4 d-none">
            <i class="bi bi-person-x fs-1 text-body-secondary d-block mb-2"></i>
            <h2 class="h5 fw-bold">No se encontraron coincidencias</h2>
            <p class="text-body-secondary mb-3">Intenta con otro término de búsqueda o limpia los filtros activos.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('btnResetFilters').click()">
                Mostrar directorio completo
            </button>
        </div>

        <!-- VISTA 1: ORGANIGRAMA Y TARJETAS POR UNIDAD -->
        <div id="orgViewContainer">
            <!-- NIVEL 1: COORDINACIÓN -->
            <?php $coord = $directorio['coordinacion']; ?>
            <section class="area-block mb-2" data-area-id="<?= htmlspecialchars($coord['id']) ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-body py-3 px-4 section-header-accent" style="--accent: <?= $coord['color'] ?>;">
                        <div class="d-flex flex-column md:flex-row md:justify-content-between md:align-items-center gap-2">
                            <div>
                                <span class="badge rounded-pill text-bg-primary mb-1">Nivel Directivo · Coordinación</span>
                                <h2 class="h5 fw-bold mb-0">
                                    <i class="bi <?= htmlspecialchars($coord['icono']) ?> me-2 text-primary"></i>
                                    <?= htmlspecialchars($coord['titulo']) ?>
                                </h2>
                                <small class="text-body-secondary"><?= htmlspecialchars($coord['subtitulo']) ?> · <?= htmlspecialchars($coord['ubicacion']) ?></small>
                            </div>
                            <span class="badge bg-primary-subtle text-primary-emphasis fs-6 px-3 py-2 rounded-pill">
                                <?= count($coord['personal']) ?> integrantes
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <?php foreach ($coord['personal'] as $persona): ?>
                                <?php $esLider = in_array($persona['nivel'], ['direccion', 'jefatura'], true); ?>
                                <div class="col-12 md:col-6 lg:col-3 directory-item"
                                     data-area="<?= htmlspecialchars($coord['id']) ?>"
                                     data-nivel="<?= htmlspecialchars($persona['nivel']) ?>"
                                     data-search="<?= htmlspecialchars(mb_strtolower($persona['nombre'] . ' ' . $persona['cargo'] . ' ' . $persona['telefono'] . ' ' . $persona['extension'] . ' ' . $persona['modulo'] . ' ' . $coord['titulo'])) ?>">
                                    <article class="card h-100 person-card hover-lift <?= $esLider ? 'is-leader' : '' ?>">
                                        <div class="card-body d-flex flex-column">
                                            <div class="d-flex align-items-start gap-3 mb-3">
                                                <div class="avatar-circle" style="background-color: <?= $coord['color'] ?>;">
                                                    <?= obtenerIniciales($persona['nombre']) ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="badge <?= $esLider ? 'text-bg-primary' : 'bg-secondary-subtle text-secondary-emphasis' ?> mb-1">
                                                        <?= htmlspecialchars($persona['cargo']) ?>
                                                    </span>
                                                    <h4 class="h4 fw-bold mb-0 text-truncate" title="<?= htmlspecialchars($persona['nombre']) ?>">
                                                        <?= htmlspecialchars($persona['nombre']) ?>
                                                    </h4>
                                                </div>
                                            </div>
                                            <ul class="list-unstyled small text-body-secondary mb-3 mt-auto">
                                                <li class="mb-1"><i class="bi bi-telephone me-2"></i>Ext. <strong><?= htmlspecialchars($persona['extension']) ?></strong></li>
                                                <li class="mb-1 text-truncate"><i class="bi bi-envelope me-2"></i><?= htmlspecialchars($persona['correo']) ?></li>
                                                <li><i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($persona['modulo']) ?></li>
                                            </ul>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <span class="badge rounded-pill <?= claseEstado($persona['estado']) ?>">
                                                    <?= htmlspecialchars($persona['estado']) ?>
                                                </span>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary btn-detail"
                                                        data-nombre="<?= htmlspecialchars($persona['nombre']) ?>"
                                                        data-cargo="<?= htmlspecialchars($persona['cargo']) ?>"
                                                        data-area="<?= htmlspecialchars($coord['titulo']) ?>"
														data-tel="<?= htmlspecialchars($persona['telefono']) ?>"
                                                        data-ext="<?= htmlspecialchars($persona['extension']) ?>"
                                                        data-correo="<?= htmlspecialchars($persona['correo']) ?>"
                                                        data-modulo="<?= htmlspecialchars($persona['modulo']) ?>"
                                                        data-estado="<?= htmlspecialchars($persona['estado']) ?>">
                                                    Ficha <i class="bi bi-arrow-up-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Conector Jerárquico Visual -->
            <div id="orgConnectors" class="d-none md:d-block">
                <div class="org-trunk"></div>
                <div class="org-branch-bar"></div>
            </div>

            <!-- NIVEL 2: LAS 3 SECCIONES -->
            <div class="row g-4">
                <?php foreach ($directorio['secciones'] as $seccion): ?>
                    <section class="col-12 lg:col-4 area-block" data-area-id="<?= htmlspecialchars($seccion['id']) ?>">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="card-header bg-body py-3 px-4 section-header-accent" style="--accent: <?= $seccion['color'] ?>;">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="badge bg-body-secondary text-body-emphasis mb-1">Sección Operativa</span>
                                        <h4 class="h4 fw-bold mb-1">
                                            <i class="bi <?= htmlspecialchars($seccion['icono']) ?> me-1" style="color: <?= $seccion['color'] ?>;"></i>
                                            <?= htmlspecialchars($seccion['titulo']) ?>
                                        </h4>
                                    </div>
                                    <span class="badge rounded-pill text-white" style="background-color: <?= $seccion['color'] ?>;">
                                        <?= count($seccion['personal']) ?>
                                    </span>
                                </div>
                                <p class="small text-body-secondary mb-0 mt-1"><?= htmlspecialchars($seccion['subtitulo']) ?></p>
                            </div>

                            <div class="card-body p-3 d-flex flex-column gap-2">
                                <?php foreach ($seccion['personal'] as $persona): ?>
                                    <?php $esJefatura = $persona['nivel'] === 'jefatura'; ?>
                                    <article class="card person-card hover-lift <?= $esJefatura ? 'is-leader' : '' ?> directory-item"
                                             data-area="<?= htmlspecialchars($seccion['id']) ?>"
                                             data-nivel="<?= htmlspecialchars($persona['nivel']) ?>"
                                             data-search="<?= htmlspecialchars(mb_strtolower($persona['nombre'] . ' ' . $persona['cargo'] . ' ' . $persona['telefono'] . ' ' . $persona['extension'] . ' ' . $persona['modulo'] . ' ' . $seccion['titulo'])) ?>">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle" style="background-color: <?= $seccion['color'] ?>;">
                                                    <?= obtenerIniciales($persona['nombre']) ?>
                                                </div>
                                                <div class="flex-grow-1 min-w-0">
                                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                        <span class="badge <?= $esJefatura ? 'text-bg-dark' : 'bg-body-secondary text-body-emphasis' ?>">
                                                            <?= htmlspecialchars($persona['cargo']) ?>
                                                        </span>
                                                        <span class="badge rounded-pill <?= claseEstado($persona['estado']) ?>">
                                                            <?= htmlspecialchars($persona['estado']) ?>
                                                        </span>
                                                    </div>
                                                    <h4 class="h4 fw-bold mb-1 text-truncate" title="<?= htmlspecialchars($persona['nombre']) ?>">
                                                        <?= htmlspecialchars($persona['nombre']) ?>
                                                    </h4>
                                                    <div class="small text-body-secondary d-flex justify-content-between align-items-center">
                                                        <span><i class="bi bi-telephone me-1"></i>Ext. <strong><?= htmlspecialchars($persona['extension']) ?></strong> · <?= htmlspecialchars($persona['modulo']) ?></span>
                                                        <button type="button"
                                                                class="btn btn-sm btn-link p-0 text-decoration-none btn-detail"
                                                                data-nombre="<?= htmlspecialchars($persona['nombre']) ?>"
                                                                data-cargo="<?= htmlspecialchars($persona['cargo']) ?>"
                                                                data-area="<?= htmlspecialchars($seccion['titulo']) ?>"
																data-tel="<?= htmlspecialchars($persona['telefono']) ?>"
                                                                data-ext="<?= htmlspecialchars($persona['extension']) ?>"
                                                                data-correo="<?= htmlspecialchars($persona['correo']) ?>"
                                                                data-modulo="<?= htmlspecialchars($persona['modulo']) ?>"
                                                                data-estado="<?= htmlspecialchars($persona['estado']) ?>">
                                                            Ver <i class="bi bi-chevron-right"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- VISTA 2: TABLA EJECUTIVA -->
        <div id="tableViewContainer" class="d-none">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Integrante</th>
                                <th>Cargo</th>
                                <th>Área / Sección</th>
								<th>Teléfono</th>
                                <th>Extensión</th>
                                <th>Correo Institucional</th>
                                <th>Estado</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todosLosRegistros as $reg): ?>
                                <tr class="table-directory-row"
                                    data-area="<?= htmlspecialchars($reg['area_id']) ?>"
                                    data-nivel="<?= htmlspecialchars($reg['nivel']) ?>"
                                    data-search="<?= htmlspecialchars(mb_strtolower($reg['nombre'] . ' ' . $reg['cargo'] . ' ' . $reg['telefono'] . ' ' . $reg['extension'] . ' ' . $reg['modulo'] . ' ' . $reg['area'])) ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar-circle" style="width:36px;height:36px;font-size:.8rem;background-color:<?= $reg['area_color'] ?>;">
                                                <?= obtenerIniciales($reg['nombre']) ?>
                                            </span>
                                            <div>
                                                <div class="fw-semibold"><?= htmlspecialchars($reg['nombre']) ?></div>
                                                <small class="text-body-secondary"><?= htmlspecialchars($reg['modulo']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-body-secondary text-body-emphasis"><?= htmlspecialchars($reg['cargo']) ?></span></td>
                                    <td class="small"><?= htmlspecialchars($reg['area']) ?></td>
									<td class="fw-bold">Teléfono <?= htmlspecialchars($reg['telefono']) ?></td>
                                    <td class="fw-bold">Ext. <?= htmlspecialchars($reg['extension']) ?></td>
                                    <td class="small"><?= htmlspecialchars($reg['correo']) ?></td>
                                    <td><span class="badge rounded-pill <?= claseEstado($reg['estado']) ?>"><?= htmlspecialchars($reg['estado']) ?></span></td>
                                    <td class="text-end">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-detail"
                                                data-nombre="<?= htmlspecialchars($reg['nombre']) ?>"
                                                data-cargo="<?= htmlspecialchars($reg['cargo']) ?>"
                                                data-area="<?= htmlspecialchars($reg['area']) ?>"
												data-tel="<?= htmlspecialchars($reg['telefono']) ?>"
                                                data-ext="<?= htmlspecialchars($reg['extension']) ?>"
                                                data-correo="<?= htmlspecialchars($reg['correo']) ?>"
                                                data-modulo="<?= htmlspecialchars($reg['modulo']) ?>"
                                                data-estado="<?= htmlspecialchars($reg['estado']) ?>">
                                            Ficha
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>
   <!-- </main>  -->

    <!-- Diálogo Nativo HTML5 + Bootstrap 6 para Detalle de Contacto -->
    <dialog id="contactDialog" class="contact-dialog">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span id="dlgArea" class="badge text-bg-primary mb-1"></span>
                    <h2 id="dlgNombre" class="h5 fw-bold mb-0"></h2>
                    <p id="dlgCargo" class="text-body-secondary small mb-0"></p>
                </div>
                <button type="button" class="btn-close" aria-label="Cerrar" onclick="document.getElementById('contactDialog').close()"></button>
            </div>

            <div class="list-group list-group-flush border rounded-3 mb-3">
				<div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><i class="bi bi-telephone me-2"></i>Teléfono</span>
                    <strong id="dlgTel"></strong>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><i class="bi bi-telephone me-2"></i>Extensión</span>
                    <strong id="dlgExt"></strong>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><i class="bi bi-envelope me-2"></i>Correo</span>
                    <div class="d-flex align-items-center gap-2">
                        <span id="dlgCorreo" class="small fw-semibold"></span>
                        <button type="button" id="btnCopyEmail" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Copiar correo">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><i class="bi bi-geo-alt me-2"></i>Ubicación</span>
                    <span id="dlgModulo" class="small"></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><i class="bi bi-activity me-2"></i>Estado actual</span>
                    <span id="dlgEstado" class="badge rounded-pill text-bg-success"></span>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a id="dlgMailto" href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-send me-1"></i> Enviar correo
                </a>
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('contactDialog').close()">
                    Cerrar
                </button>
            </div>
        </div>
    </dialog>

    <!-- Bootstrap 6.0.0-alpha.1 JS Bundle (ESM) -->
   <?php
echo fcse(0, 1);
?>

    <script>
        const searchInput     = document.getElementById('searchInput');
        const areaFilter      = document.getElementById('areaFilter');
        const roleFilter      = document.getElementById('roleFilter');
        const resultCounter   = document.getElementById('resultCounter');
        const btnResetFilters = document.getElementById('btnResetFilters');
        const emptyState      = document.getElementById('emptyState');
        const orgConnectors   = document.getElementById('orgConnectors');

        const cards     = document.querySelectorAll('.directory-item');
        const rows      = document.querySelectorAll('.table-directory-row');
        const areaCards = document.querySelectorAll('.area-block');

        function filtrarDirectorio() {
            const texto = searchInput.value.trim().toLowerCase();
            const area  = areaFilter.value;
            const roles = roleFilter.value === 'all' ? [] : roleFilter.value.split(',');

            let visibles = 0;

            cards.forEach(card => {
                const matchTexto = !texto || card.dataset.search.includes(texto);
                const matchArea  = area === 'all' || card.dataset.area === area;
                const matchRole  = roles.length === 0 || roles.includes(card.dataset.nivel);

                const mostrar = matchTexto && matchArea && matchRole;
                card.classList.toggle('d-none', !mostrar);
                if (mostrar) visibles++;
            });

            rows.forEach(row => {
                const matchTexto = !texto || row.dataset.search.includes(texto);
                const matchArea  = area === 'all' || row.dataset.area === area;
                const matchRole  = roles.length === 0 || roles.includes(row.dataset.nivel);
                row.classList.toggle('d-none', !(matchTexto && matchArea && matchRole));
            });

            // Ocultar bloques de sección si no tienen tarjetas visibles
            areaCards.forEach(block => {
                const tieneVisibles = block.querySelectorAll('.directory-item:not(.d-none)').length > 0;
                block.classList.toggle('d-none', !tieneVisibles);
            });

            orgConnectors.classList.toggle('opacity-25', area !== 'all' || texto !== '' || roles.length > 0);
            resultCounter.innerHTML = `Mostrando <strong>${visibles}</strong> de <?= $totalPersonal ?> integrantes`;
            emptyState.classList.toggle('d-none', visibles > 0);

            const hayFiltros = texto !== '' || area !== 'all' || roleFilter.value !== 'all';
            btnResetFilters.classList.toggle('d-none', !hayFiltros);
        }

        searchInput.addEventListener('input', filtrarDirectorio);
        areaFilter.addEventListener('change', filtrarDirectorio);
        roleFilter.addEventListener('change', filtrarDirectorio);

        btnResetFilters.addEventListener('click', () => {
            searchInput.value = '';
            areaFilter.value  = 'all';
            roleFilter.value  = 'all';
            filtrarDirectorio();
        });

        // Cambio entre Vista Tarjetas y Vista Tabla
        const btnViewOrg         = document.getElementById('btnViewOrg');
        const btnViewTable       = document.getElementById('btnViewTable');
        const orgViewContainer   = document.getElementById('orgViewContainer');
        const tableViewContainer = document.getElementById('tableViewContainer');

        btnViewOrg.addEventListener('click', () => {
            orgViewContainer.classList.remove('d-none');
            tableViewContainer.classList.add('d-none');
            btnViewOrg.classList.replace('btn-outline-primary', 'btn-primary');
            btnViewTable.classList.replace('btn-primary', 'btn-outline-primary');
        });

        btnViewTable.addEventListener('click', () => {
            tableViewContainer.classList.remove('d-none');
            orgViewContainer.classList.add('d-none');
            btnViewTable.classList.replace('btn-outline-primary', 'btn-primary');
            btnViewOrg.classList.replace('btn-primary', 'btn-outline-primary');
        });

        // Modal nativo <dialog> de ficha individual
        const dialog = document.getElementById('contactDialog');
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('dlgNombre').textContent = btn.dataset.nombre;
                document.getElementById('dlgCargo').textContent  = btn.dataset.cargo;
                document.getElementById('dlgArea').textContent   = btn.dataset.area;
				document.getElementById('dlgTel').textContent    = 'Tel. ' + btn.dataset.tel;
                document.getElementById('dlgExt').textContent    = 'Ext. ' + btn.dataset.ext;
                document.getElementById('dlgCorreo').textContent = btn.dataset.correo;
                document.getElementById('dlgModulo').textContent = btn.dataset.modulo;
                document.getElementById('dlgEstado').textContent = btn.dataset.estado;
                document.getElementById('dlgMailto').href        = 'mailto:' + btn.dataset.correo;
                dialog.showModal();
            });
        });

        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) dialog.close();
        });

        document.getElementById('btnCopyEmail').addEventListener('click', async () => {
            const correo = document.getElementById('dlgCorreo').textContent;
            await navigator.clipboard.writeText(correo);
            const btn = document.getElementById('btnCopyEmail');
            btn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard"></i>', 1500);
        });

        // Alternar modo claro / oscuro (data-bs-theme)
        document.getElementById('btnThemeToggle').addEventListener('click', () => {
            const html = document.documentElement;
            const actual = html.getAttribute('data-bs-theme');
            html.setAttribute('data-bs-theme', actual === 'dark' ? 'light' : 'dark');
        });
    </script>
</body>
</html>