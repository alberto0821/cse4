<?php
declare(strict_types=1);

/**
 * Directorio Organizacional Innovador
 * Stack: PHP 8+ | HTML5 | Bootstrap 6.0.0-alpha.1
 */

$dataFile = __DIR__ . '/directorio.json';

// Datos iniciales estructurados: 1 Coordinador, 1 Asistente Administrativa y 3 Jefaturas
$defaultData = [
    [
        'id'           => 'coord-01',
        'nivel'        => 'coordinacion',
        'rol_etiqueta' => 'Coordinación',
        'nombre'       => 'Dr. Alejandro Mendoza Ríos',
        'cargo'        => 'Coordinador',
        'area'         => 'Dirección y Estrategia Institucional',
        'email'        => 'a.mendoza@institucion.gob.mx',
        'telefono'     => '+52 55 5120 4400',
        'extension'    => '1001',
        'ubicacion'    => 'Piso 4 · Ala Norte, Oficina 401',
        'estado'       => 'Disponible',
        'avatar_color' => '#0d6efd',
        'especialidad' => 'Planeación Estratégica, Gobernanza y Toma de Decisiones'
    ],
    [
        'id'           => 'coord-02',
        'nivel'        => 'coordinacion',
        'rol_etiqueta' => 'Asistencia Administrativa',
        'nombre'       => 'Lic. Valeria Soto Castellanos',
        'cargo'        => 'Asistente Administrativa de Coordinación',
        'area'         => 'Gestión Documental, Agenda y Enlace Ejecutivo',
        'email'        => 'v.soto@institucion.gob.mx',
        'telefono'     => '+52 55 5120 4400',
        'extension'    => '1002',
        'ubicacion'    => 'Piso 4 · Recepción de Coordinación',
        'estado'       => 'Disponible',
        'avatar_color' => '#6f42c1',
        'especialidad' => 'Control de Gestión, Agenda Directiva y Atención Ciudadana'
    ],
    [
        'id'           => 'jef-01',
        'nivel'        => 'jefatura',
        'rol_etiqueta' => 'Jefatura 1',
        'nombre'       => 'Ing. Carlos Navarro Paredes',
        'cargo'        => 'Jefe de Tecnología e Innovación',
        'area'         => 'Sistemas, Infraestructura y Transformación Digital',
        'email'        => 'c.navarro@institucion.gob.mx',
        'telefono'     => '+52 55 5120 4400',
        'extension'    => '2010',
        'ubicacion'    => 'Piso 2 · Centro de Datos y Desarrollo',
        'estado'       => 'En reunión',
        'avatar_color' => '#0dcaf0',
        'especialidad' => 'Arquitectura Cloud, Ciberseguridad y Automatización'
    ],
    [
        'id'           => 'jef-02',
        'nivel'        => 'jefatura',
        'rol_etiqueta' => 'Jefatura 2',
        'nombre'       => 'Mtra. Sofía Herrera Domínguez',
        'cargo'        => 'Jefa de Operaciones y Proyectos',
        'area'         => 'Ejecución Operativa y Seguimiento de Metas',
        'email'        => 's.herrera@institucion.gob.mx',
        'telefono'     => '+52 55 5120 4400',
        'extension'    => '2020',
        'ubicacion'    => 'Piso 3 · Sala de Control Operativo',
        'estado'       => 'Disponible',
        'avatar_color' => '#198754',
        'especialidad' => 'Gestión Ágil, Logística y Evaluación de Indicadores KPI'
    ],
    [
        'id'           => 'jef-03',
        'nivel'        => 'jefatura',
        'rol_etiqueta' => 'Jefatura 3',
        'nombre'       => 'C.P. Diego Guzmán Valdés',
        'cargo'        => 'Jefe de Administración y Finanzas',
        'area'         => 'Presupuesto, Recursos Humanos y Adquisiciones',
        'email'        => 'd.guzman@institucion.gob.mx',
        'telefono'     => '+52 55 5120 4400',
        'extension'    => '2030',
        'ubicacion'    => 'Piso 3 · Ala Sur, Oficina 305',
        'estado'       => 'Remoto',
        'avatar_color' => '#fd7e14',
        'especialidad' => 'Control Presupuestal, Auditoría y Capital Humano'
    ]
];

// Inicializar archivo JSON si no existe
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$directorio = json_decode((string) file_get_contents($dataFile), true) ?: $defaultData;

// Función auxiliar para iniciales
function obtenerIniciales(string $nombre): string {
    $limpio = preg_replace('/^(Dr\.|Dra\.|Lic\.|Ing\.|Mtro\.|Mtra\.|C\.P\.)\s+/i', '', trim($nombre));
    $partes = preg_split('/\s+/', $limpio);
    $ini = '';
    foreach (array_slice($partes, 0, 2) as $p) {
        $ini .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $ini ?: 'ID';
}

// ACCIÓN 1: Descargar tarjeta digital vCard (.vcf)
if (isset($_GET['action']) && $_GET['action'] === 'vcard' && isset($_GET['id'])) {
    foreach ($directorio as $persona) {
        if ($persona['id'] === $_GET['id']) {
            $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $persona['id']) . '.vcf';
            header('Content-Type: text/vcard; charset=utf-8');
            header("Content-Disposition: attachment; filename=\"{$filename}\"");
            echo "BEGIN:VCARD\r\n";
            echo "VERSION:3.0\r\n";
            echo "FN:{$persona['nombre']}\r\n";
            echo "TITLE:{$persona['cargo']}\r\n";
            echo "ORG:Directorio Institucional;{$persona['area']}\r\n";
            echo "TEL;TYPE=WORK,VOICE:{$persona['telefono']};ext={$persona['extension']}\r\n";
            echo "EMAIL;TYPE=PREF,INTERNET:{$persona['email']}\r\n";
            echo "ADR;TYPE=WORK:;;{$persona['ubicacion']};;;;\r\n";
            echo "NOTE:{$persona['especialidad']}\r\n";
            echo "END:VCARD\r\n";
            exit;
        }
    }
}

// ACCIÓN 2: Restaurar datos predeterminados
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// ACCIÓN 3: Actualización de estado vía Fetch/AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_status'])) {
    header('Content-Type: application/json; charset=utf-8');
    $id = $_POST['id'] ?? '';
    $nuevoEstado = $_POST['estado'] ?? 'Disponible';
    $estadosPermitidos = ['Disponible', 'En reunión', 'Remoto', 'Ausente'];

    if (!in_array($nuevoEstado, $estadosPermitidos, true)) {
        echo json_encode(['ok' => false, 'error' => 'Estado no válido']);
        exit;
    }

    foreach ($directorio as &$persona) {
        if ($persona['id'] === $id) {
            $persona['estado'] = $nuevoEstado;
            break;
        }
    }
    unset($persona);

    file_put_contents($dataFile, json_encode($directorio, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo json_encode(['ok' => true]);
    exit;
}

// ACCIÓN 4: Guardar edición de integrante desde el <dialog>
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_member'])) {
    $id = $_POST['id'] ?? '';
    foreach ($directorio as &$persona) {
        if ($persona['id'] === $id) {
            $persona['nombre']       = trim($_POST['nombre'] ?? $persona['nombre']);
            $persona['cargo']        = trim($_POST['cargo'] ?? $persona['cargo']);
            $persona['area']         = trim($_POST['area'] ?? $persona['area']);
            $persona['email']        = trim($_POST['email'] ?? $persona['email']);
            $persona['telefono']     = trim($_POST['telefono'] ?? $persona['telefono']);
            $persona['extension']    = trim($_POST['extension'] ?? $persona['extension']);
            $persona['ubicacion']    = trim($_POST['ubicacion'] ?? $persona['ubicacion']);
            $persona['especialidad'] = trim($_POST['especialidad'] ?? $persona['especialidad']);
            $persona['estado']       = trim($_POST['estado'] ?? $persona['estado']);
            break;
        }
    }
    unset($persona);

    file_put_contents($dataFile, json_encode($directorio, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?updated=1');
    exit;
}

// Separar niveles jerárquicos
$coordinador = null;
$asistente   = null;
$jefaturas   = [];

foreach ($directorio as $item) {
    if ($item['nivel'] === 'coordinacion') {
        $coordinador = $item;
    } elseif ($item['nivel'] === 'asistencia') {
        $asistente = $item;
    } else {
        $jefaturas[] = $item;
    }
}

function claseBadgeEstado(string $estado): string {
    return match ($estado) {
        'Disponible' => 'text-bg-success',
        'En reunión' => 'text-bg-warning',
        'Remoto'     => 'text-bg-info',
        default      => 'text-bg-secondary',
    };
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directorio Inteligente · Estructura Ejecutiva (Bootstrap 6)</title>
    <!-- Bootstrap 6.0.0-alpha.1 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tree-line-color: rgba(13, 110, 253, 0.35);
            --card-hover-shadow: 0 1rem 2.25rem rgba(15, 23, 42, 0.12);
        }

        [data-bs-theme="dark"] {
            --tree-line-color: rgba(110, 168, 254, 0.35);
            --card-hover-shadow: 0 1rem 2.25rem rgba(0, 0, 0, 0.45);
        }

        body {
            background-image: radial-gradient(circle at top right, rgba(13, 110, 253, 0.06), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(111, 66, 193, 0.06), transparent 40%);
            min-height: 100vh;
        }

        .glass-header {
            backdrop-filter: blur(12px);
            background-color: rgba(var(--bs-body-bg-rgb), 0.85);
            border-bottom: 1px solid var(--bs-border-color);
        }

        .member-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            border-radius: 1rem;
        }

        .member-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover-shadow);
        }

        .avatar-circle {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.15rem;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
        }

        /* Conectores visuales del Organigrama en pantallas grandes */
        @media (min-width: 992px) {
            .org-connector-down {
                position: relative;
                height: 36px;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .org-connector-down::before {
                content: "";
                width: 2px;
                height: 100%;
                background: var(--tree-line-color);
            }
            .org-branch-bar {
                position: relative;
                height: 28px;
            }
            .org-branch-bar::before {
                content: "";
                position: absolute;
                top: 0;
                left: 16.66%;
                right: 16.66%;
                height: 2px;
                background: var(--tree-line-color);
            }
            .org-branch-col {
                position: relative;
                padding-top: 24px;
            }
            .org-branch-col::before {
                content: "";
                position: absolute;
                top: 0;
                left: 50%;
                width: 2px;
                height: 24px;
                background: var(--tree-line-color);
            }
        }

        /* Estilo moderno para el elemento nativo <dialog> en Bootstrap 6 */
        dialog.custom-dialog {
            border: 1px solid var(--bs-border-color);
            border-radius: 1.25rem;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            max-width: 600px;
            width: 94%;
            padding: 0;
            box-shadow: 0 1.5rem 3rem rgba(0, 0, 0, 0.28);
        }
        dialog.custom-dialog::backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body>

    <!-- Barra Superior -->
    <header class="glass-header sticky-top py-3 mb-4">
        <div class="container">
            <div class="d-flex flex-column md:d-flex md:flex-row md:justify-content-between md:align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="bi bi-diagram-3-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h1 class="h5 mb-0 fw-bold">Directorio Ejecutivo</h1>
                            <span class="badge text-bg-primary rounded-pill">Bootstrap 6</span>
                        </div>
                        <small class="text-body-secondary">1 Coordinación · 1 Asistencia Administrativa · 3 Jefaturas</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="btn-group" role="group" aria-label="Cambiar vista">
                        <button type="button" class="btn btn-primary btn-sm active" id="btnVistaOrganigrama">
                            <i class="bi bi-diagram-3 me-1"></i> Organigrama
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnVistaLista">
                            <i class="bi bi-table me-1"></i> Lista Rápida
                        </button>
                    </div>

                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnThemeToggle" title="Cambiar tema">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    </button>

                    <a href="?action=reset" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Restaurar los datos originales del directorio?');" title="Restaurar datos">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container pb-5">

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success d-flex align-items-center justify-content-between rounded-4 shadow-sm mb-4" role="alert">
                <div><i class="bi bi-check-circle-fill me-2"></i>Información actualizada y guardada en <code>directorio.json</code>.</div>
                <a href="index.php" class="btn-close" aria-label="Cerrar"></a>
            </div>
        <?php endif; ?>

        <!-- Barra de búsqueda y filtro inteligente -->
        <section class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-12 md:col-6">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" id="buscadorInput" class="form-control border-start-0" placeholder="Buscar por nombre, cargo, extensión, área o especialidad...">
                        </div>
                    </div>
                    <div class="col-6 md:col-3">
                        <select id="filtroNivel" class="form-select">
                            <option value="todos">Todos los niveles (5)</option>
                            <option value="coordinacion">Coordinación (1)</option>
                            <option value="asistencia">Asistencia Admin. (1)</option>
                            <option value="jefatura">Jefaturas (3)</option>
                        </select>
                    </div>
                    <div class="col-6 md:col-3">
                        <select id="filtroEstado" class="form-select">
                            <option value="todos">Cualquier estado</option>
                            <option value="Disponible">Disponible</option>
                            <option value="En reunión">En reunión</option>
                            <option value="Remoto">Remoto</option>
                            <option value="Ausente">Ausente</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <!-- VISTA 1: ORGANIGRAMA JERÁRQUICO -->
        <section id="vistaOrganigrama">

            <!-- NIVEL 1: COORDINADOR -->
            <?php if ($coordinador): ?>
            <div class="row justify-content-center">
                <div class="col-12 lg:col-6 searchable-item"
                     data-nivel="<?= htmlspecialchars($coordinador['nivel']) ?>"
                     data-estado="<?= htmlspecialchars($coordinador['estado']) ?>"
                     data-search="<?= htmlspecialchars(mb_strtolower(implode(' ', $coordinador))) ?>">
                    <div class="card member-card border-primary border-2 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-0 d-flex justify-content-between align-items-center py-2 px-3">
                            <span class="fw-semibold text-primary small">
                                <i class="bi bi-award-fill me-1"></i><?= htmlspecialchars($coordinador['rol_etiqueta']) ?>
                            </span>
                            <span class="badge rounded-pill <?= claseBadgeEstado($coordinador['estado']) ?> status-badge" id="badge-<?= $coordinador['id'] ?>">
                                <?= htmlspecialchars($coordinador['estado']) ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start gap-3">
                                <div class="avatar-circle" style="background-color: <?= htmlspecialchars($coordinador['avatar_color']) ?>;">
                                    <?= obtenerIniciales($coordinador['nombre']) ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($coordinador['nombre']) ?></h2>
                                    <p class="text-primary fw-medium mb-1"><?= htmlspecialchars($coordinador['cargo']) ?></p>
                                    <p class="text-body-secondary small mb-2"><?= htmlspecialchars($coordinador['area']) ?></p>
                                    <div class="d-flex flex-wrap gap-2 small mb-3">
                                        <span class="badge text-bg-light border"><i class="bi bi-telephone me-1"></i>Ext. <?= htmlspecialchars($coordinador['extension']) ?></span>
                                        <span class="badge text-bg-light border"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($coordinador['ubicacion']) ?></span>
                                    </div>
                                    <p class="small text-body-secondary mb-0">
                                        <i class="bi bi-stars text-warning me-1"></i><?= htmlspecialchars($coordinador['especialidad']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 px-4 py-2">
                            <select class="form-select form-select-sm w-auto status-selector" data-id="<?= htmlspecialchars($coordinador['id']) ?>">
                                <?php foreach (['Disponible', 'En reunión', 'Remoto', 'Ausente'] as $est): ?>
                                    <option value="<?= $est ?>" <?= $coordinador['estado'] === $est ? 'selected' : '' ?>>Estado: <?= $est ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-secondary copy-btn" data-copy="<?= htmlspecialchars($coordinador['email']) ?>" title="Copiar correo">
                                    <i class="bi bi-envelope"></i>
                                </button>
                                <a href="?action=vcard&id=<?= urlencode($coordinador['id']) ?>" class="btn btn-sm btn-outline-success" title="Descargar vCard (.vcf)">
                                    <i class="bi bi-person-vcard"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-primary edit-btn" data-member='<?= htmlspecialchars(json_encode($coordinador), ENT_QUOTES, 'UTF-8') ?>'>
                                    <i class="bi bi-pencil-square me-1"></i>Editar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="org-connector-down my-2 my-lg-0"></div>

            <!-- NIVEL 2: ASISTENTE ADMINISTRATIVA -->
            <?php if ($asistente): ?>
            <div class="row justify-content-center">
                <div class="col-12 md:col-8 lg:col-5 searchable-item"
                     data-nivel="<?= htmlspecialchars($asistente['nivel']) ?>"
                     data-estado="<?= htmlspecialchars($asistente['estado']) ?>"
                     data-search="<?= htmlspecialchars(mb_strtolower(implode(' ', $asistente))) ?>">
                    <div class="card member-card border-0 shadow-sm" style="border-left: 5px solid #6f42c1 !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill" style="background-color: rgba(111,66,193,0.15); color: #6f42c1;">
                                    <i class="bi bi-person-workspace me-1"></i><?= htmlspecialchars($asistente['rol_etiqueta']) ?>
                                </span>
                                <span class="badge rounded-pill <?= claseBadgeEstado($asistente['estado']) ?> status-badge" id="badge-<?= $asistente['id'] ?>">
                                    <?= htmlspecialchars($asistente['estado']) ?>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="background-color: <?= htmlspecialchars($asistente['avatar_color']) ?>; width: 48px; height: 48px; font-size: 1rem;">
                                    <?= obtenerIniciales($asistente['nombre']) ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h3 class="h6 fw-bold mb-0"><?= htmlspecialchars($asistente['nombre']) ?></h3>
                                    <div class="small text-body-secondary"><?= htmlspecialchars($asistente['cargo']) ?></div>
                                    <div class="small text-body-secondary mt-1">
                                        <i class="bi bi-telephone me-1"></i>Ext. <strong><?= htmlspecialchars($asistente['extension']) ?></strong> ·
                                        <i class="bi bi-envelope ms-1 me-1"></i><?= htmlspecialchars($asistente['email']) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                <select class="form-select form-select-sm w-auto status-selector" data-id="<?= htmlspecialchars($asistente['id']) ?>">
                                    <?php foreach (['Disponible', 'En reunión', 'Remoto', 'Ausente'] as $est): ?>
                                        <option value="<?= $est ?>" <?= $asistente['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-btn" data-copy="<?= htmlspecialchars($asistente['extension']) ?>" title="Copiar extensión">
                                        <i class="bi bi-clipboard"></i> Ext
                                    </button>
                                    <a href="?action=vcard&id=<?= urlencode($asistente['id']) ?>" class="btn btn-sm btn-outline-success" title="Descargar vCard (.vcf)">
                                        <i class="bi bi-person-vcard"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-primary edit-btn" data-member='<?= htmlspecialchars(json_encode($asistente), ENT_QUOTES, 'UTF-8') ?>'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="org-connector-down my-2 my-lg-0"></div>
            <div class="org-branch-bar d-none lg:d-block"></div>

            <!-- NIVEL 3: 3 JEFATURAS -->
            <div class="row g-4">
                <?php foreach ($jefaturas as $jefatura): ?>
                <div class="col-12 md:col-6 lg:col-4 org-branch-col searchable-item"
                     data-nivel="<?= htmlspecialchars($jefatura['nivel']) ?>"
                     data-estado="<?= htmlspecialchars($jefatura['estado']) ?>"
                     data-search="<?= htmlspecialchars(mb_strtolower(implode(' ', $jefatura))) ?>">
                    <div class="card member-card h-100 border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-3 px-3 pb-0">
                            <span class="badge text-bg-light border fw-semibold">
                                <i class="bi bi-briefcase-fill text-primary me-1"></i><?= htmlspecialchars($jefatura['rol_etiqueta']) ?>
                            </span>
                            <span class="badge rounded-pill <?= claseBadgeEstado($jefatura['estado']) ?> status-badge" id="badge-<?= $jefatura['id'] ?>">
                                <?= htmlspecialchars($jefatura['estado']) ?>
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="avatar-circle" style="background-color: <?= htmlspecialchars($jefatura['avatar_color']) ?>;">
                                    <?= obtenerIniciales($jefatura['nombre']) ?>
                                </div>
                                <div>
                                    <h3 class="h6 fw-bold mb-1"><?= htmlspecialchars($jefatura['nombre']) ?></h3>
                                    <div class="small fw-medium text-primary"><?= htmlspecialchars($jefatura['cargo']) ?></div>
                                </div>
                            </div>

                            <p class="small text-body-secondary mb-2">
                                <strong>Área:</strong> <?= htmlspecialchars($jefatura['area']) ?>
                            </p>
                            <p class="small text-body-secondary mb-3 flex-grow-1">
                                <i class="bi bi-cpu me-1"></i><?= htmlspecialchars($jefatura['especialidad']) ?>
                            </p>

                            <div class="bg-body-tertiary rounded-3 p-2 small mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-body-secondary"><i class="bi bi-telephone me-1"></i>Extensión:</span>
                                    <span class="fw-bold"><?= htmlspecialchars($jefatura['extension']) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-body-secondary"><i class="bi bi-envelope me-1"></i>Correo:</span>
                                    <span class="text-truncate ms-2" style="max-width: 170px;"><?= htmlspecialchars($jefatura['email']) ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ubicación:</span>
                                    <span class="text-truncate ms-2" style="max-width: 170px;"><?= htmlspecialchars($jefatura['ubicacion']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top d-flex justify-content-between align-items-center gap-1 px-3 py-2">
                            <select class="form-select form-select-sm w-auto status-selector" data-id="<?= htmlspecialchars($jefatura['id']) ?>">
                                <?php foreach (['Disponible', 'En reunión', 'Remoto', 'Ausente'] as $est): ?>
                                    <option value="<?= $est ?>" <?= $jefatura['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-secondary copy-btn" data-copy="<?= htmlspecialchars($jefatura['email']) ?>" title="Copiar correo">
                                    <i class="bi bi-envelope"></i>
                                </button>
                                <a href="?action=vcard&id=<?= urlencode($jefatura['id']) ?>" class="btn btn-sm btn-outline-success" title="Descargar vCard (.vcf)">
                                    <i class="bi bi-person-vcard"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-primary edit-btn" data-member='<?= htmlspecialchars(json_encode($jefatura), ENT_QUOTES, 'UTF-8') ?>'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- VISTA 2: TABLA COMPACTA (OCULTA POR DEFECTO) -->
        <section id="vistaLista" class="d-none">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Estructura</th>
                                <th>Integrante / Cargo</th>
                                <th>Contacto</th>
                                <th>Ubicación</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($directorio as $persona): ?>
                            <tr class="searchable-item"
                                data-nivel="<?= htmlspecialchars($persona['nivel']) ?>"
                                data-estado="<?= htmlspecialchars($persona['estado']) ?>"
                                data-search="<?= htmlspecialchars(mb_strtolower(implode(' ', $persona))) ?>">
                                <td><span class="badge text-bg-light border"><?= htmlspecialchars($persona['rol_etiqueta']) ?></span></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($persona['nombre']) ?></div>
                                    <div class="small text-body-secondary"><?= htmlspecialchars($persona['cargo']) ?></div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($persona['email']) ?></div>
                                    <div class="small text-body-secondary"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($persona['telefono']) ?> (Ext. <?= htmlspecialchars($persona['extension']) ?>)</div>
                                </td>
                                <td class="small"><?= htmlspecialchars($persona['ubicacion']) ?></td>
                                <td>
                                    <span class="badge rounded-pill <?= claseBadgeEstado($persona['estado']) ?>" id="table-badge-<?= $persona['id'] ?>">
                                        <?= htmlspecialchars($persona['estado']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="?action=vcard&id=<?= urlencode($persona['id']) ?>" class="btn btn-sm btn-outline-success" title="Descargar vCard">
                                        <i class="bi bi-person-vcard"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-primary edit-btn" data-member='<?= htmlspecialchars(json_encode($persona), ENT_QUOTES, 'UTF-8') ?>'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <div id="sinResultados" class="text-center py-5 d-none">
            <i class="bi bi-search fs-1 text-body-secondary"></i>
            <p class="mt-2 text-body-secondary">No se encontraron integrantes con los criterios aplicados.</p>
        </div>
    </main>

    <!-- Diálogo Nativo HTML5 / Bootstrap 6 para Edición -->
    <dialog id="editDialog" class="custom-dialog">
        <form method="POST" action="index.php">
            <input type="hidden" name="save_member" value="1">
            <input type="hidden" name="id" id="edit_id">

            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0 fw-bold"><i class="bi bi-person-gear me-2 text-primary"></i>Editar Integrante</h2>
                <button type="button" class="btn-close" id="closeDialogBtn" aria-label="Cerrar"></button>
            </div>

            <div class="p-4">
                <div class="row g-3">
                    <div class="col-12 md:col-6">
                        <label class="form-label small fw-semibold">Nombre completo</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="col-12 md:col-6">
                        <label class="form-label small fw-semibold">Cargo oficial</label>
                        <input type="text" name="cargo" id="edit_cargo" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Área o Departamento</label>
                        <input type="text" name="area" id="edit_area" class="form-control" required>
                    </div>
                    <div class="col-12 md:col-6">
                        <label class="form-label small fw-semibold">Correo institucional</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="col-6 md:col-4">
                        <label class="form-label small fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="form-control" required>
                    </div>
                    <div class="col-6 md:col-2">
                        <label class="form-label small fw-semibold">Ext.</label>
                        <input type="text" name="extension" id="edit_extension" class="form-control" required>
                    </div>
                    <div class="col-12 md:col-7">
                        <label class="form-label small fw-semibold">Ubicación física</label>
                        <input type="text" name="ubicacion" id="edit_ubicacion" class="form-control" required>
                    </div>
                    <div class="col-12 md:col-5">
                        <label class="form-label small fw-semibold">Estado actual</label>
                        <select name="estado" id="edit_estado" class="form-select">
                            <option value="Disponible">Disponible</option>
                            <option value="En reunión">En reunión</option>
                            <option value="Remoto">Remoto</option>
                            <option value="Ausente">Ausente</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Especialidad / Responsabilidades clave</label>
                        <textarea name="especialidad" id="edit_especialidad" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-body-tertiary border-top d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" id="cancelDialogBtn">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar cambios</button>
            </div>
        </form>
    </dialog>

    <!-- Notificación flotante de copiado -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div id="copyAlert" class="alert alert-dark shadow-lg py-2 px-3 rounded-pill d-none mb-0 small">
            <i class="bi bi-check2-circle text-success me-1"></i> <span id="copyAlertText">Copiado al portapapeles</span>
        </div>
    </div>

    <!-- Bootstrap 6.0.0-alpha.1 JS Bundle (Módulo ES) -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Alternar Vista Organigrama / Lista
            const btnOrg = document.getElementById('btnVistaOrganigrama');
            const btnLista = document.getElementById('btnVistaLista');
            const secOrg = document.getElementById('vistaOrganigrama');
            const secLista = document.getElementById('vistaLista');

            btnOrg.addEventListener('click', () => {
                secOrg.classList.remove('d-none');
                secLista.classList.add('d-none');
                btnOrg.classList.replace('btn-outline-primary', 'btn-primary');
                btnLista.classList.replace('btn-primary', 'btn-outline-primary');
            });

            btnLista.addEventListener('click', () => {
                secLista.classList.remove('d-none');
                secOrg.classList.add('d-none');
                btnLista.classList.replace('btn-outline-primary', 'btn-primary');
                btnOrg.classList.replace('btn-primary', 'btn-outline-primary');
            });

            // 2. Tema Claro / Oscuro
            const htmlEl = document.documentElement;
            const themeBtn = document.getElementById('btnThemeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const savedTheme = localStorage.getItem('dir_theme') || 'light';
            htmlEl.setAttribute('data-bs-theme', savedTheme);
            themeIcon.className = savedTheme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';

            themeBtn.addEventListener('click', () => {
                const nextTheme = htmlEl.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
                htmlEl.setAttribute('data-bs-theme', nextTheme);
                localStorage.setItem('dir_theme', nextTheme);
                themeIcon.className = nextTheme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            });

            // 3. Filtrado en tiempo real
            const buscador = document.getElementById('buscadorInput');
            const filtroNivel = document.getElementById('filtroNivel');
            const filtroEstado = document.getElementById('filtroEstado');
            const items = document.querySelectorAll('.searchable-item');
            const sinResultados = document.getElementById('sinResultados');

            function aplicarFiltros() {
                const q = buscador.value.trim().toLowerCase();
                const nivel = filtroNivel.value;
                const estado = filtroEstado.value;
                let visibles = 0;

                items.forEach(item => {
                    const matchTexto = item.dataset.search.includes(q);
                    const matchNivel = (nivel === 'todos' || item.dataset.nivel === nivel);
                    const matchEstado = (estado === 'todos' || item.dataset.estado === estado);

                    if (matchTexto && matchNivel && matchEstado) {
                        item.classList.remove('d-none');
                        visibles++;
                    } else {
                        item.classList.add('d-none');
                    }
                });

                sinResultados.classList.toggle('d-none', visibles > 0);
            }

            buscador.addEventListener('input', aplicarFiltros);
            filtroNivel.addEventListener('change', aplicarFiltros);
            filtroEstado.addEventListener('change', aplicarFiltros);

            // 4. Actualización de estado vía Fetch + PHP
            const badgeClasses = {
                'Disponible': 'text-bg-success',
                'En reunión': 'text-bg-warning',
                'Remoto': 'text-bg-info',
                'Ausente': 'text-bg-secondary'
            };

            document.querySelectorAll('.status-selector').forEach(select => {
                select.addEventListener('change', async (e) => {
                    const id = e.target.dataset.id;
                    const nuevoEstado = e.target.value;

                    const formData = new FormData();
                    formData.append('ajax_status', '1');
                    formData.append('id', id);
                    formData.append('estado', nuevoEstado);

                    const res = await fetch('index.php', { method: 'POST', body: formData });
                    const data = await res.json();

                    if (data.ok) {
                        ['badge-' + id, 'table-badge-' + id].forEach(badgeId => {
                            const badge = document.getElementById(badgeId);
                            if (badge) {
                                badge.className = 'badge rounded-pill ' + (badgeClasses[nuevoEstado] || 'text-bg-secondary');
                                badge.textContent = nuevoEstado;
                            }
                        });
                        e.target.closest('.searchable-item').dataset.estado = nuevoEstado;
                    }
                });
            });

            // 5. Diálogo nativo <dialog> para edición
            const dialog = document.getElementById('editDialog');
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const m = JSON.parse(btn.dataset.member);
                    document.getElementById('edit_id').value = m.id;
                    document.getElementById('edit_nombre').value = m.nombre;
                    document.getElementById('edit_cargo').value = m.cargo;
                    document.getElementById('edit_area').value = m.area;
                    document.getElementById('edit_email').value = m.email;
                    document.getElementById('edit_telefono').value = m.telefono;
                    document.getElementById('edit_extension').value = m.extension;
                    document.getElementById('edit_ubicacion').value = m.ubicacion;
                    document.getElementById('edit_estado').value = m.estado;
                    document.getElementById('edit_especialidad').value = m.especialidad;
                    dialog.showModal();
                });
            });

            document.getElementById('closeDialogBtn').addEventListener('click', () => dialog.close());
            document.getElementById('cancelDialogBtn').addEventListener('click', () => dialog.close());

            // 6. Copiar al portapapeles
            const copyAlert = document.getElementById('copyAlert');
            const copyAlertText = document.getElementById('copyAlertText');

            document.querySelectorAll('.copy-btn').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const texto = btn.dataset.copy;
                    await navigator.clipboard.writeText(texto);
                    copyAlertText.textContent = `Copiado: ${texto}`;
                    copyAlert.classList.remove('d-none');
                    setTimeout(() => copyAlert.classList.add('d-none'), 2200);
                });
            });
        });
    </script>
</body>
</html>