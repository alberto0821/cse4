<?php
declare(strict_types=1);

// Datos del directorio organizados por nivel jerárquico
$directorio = [
    'coordinador' => [
        'nombre'       => 'Ing. Carlos Alberto Mendoza',
        'cargo'        => 'Coordinador General',
        'departamento' => 'Coordinación Ejecutiva',
        'correo'       => 'c.mendoza@institucion.gob.mx',
        'extension'    => 'Ext. 1001',
        'ubicacion'    => 'Edificio Principal, Piso 3',
        'iniciales'    => 'CM',
        'color'        => 'primary'
    ],
    'asistente' => [
        'nombre'       => 'Lic. Sofía Elena Ramírez',
        'cargo'        => 'Asistente Administrativa',
        'departamento' => 'Asistencia de Coordinación',
        'correo'       => 's.ramirez@institucion.gob.mx',
        'extension'    => 'Ext. 1002',
        'ubicacion'    => 'Edificio Principal, Piso 3',
        'iniciales'    => 'SR',
        'color'        => 'info'
    ],
    'jefaturas' => [
        [
            'nombre'       => 'Mtra. Valeria Torres Vega',
            'cargo'        => 'Jefa de Departamento',
            'departamento' => 'Jefatura de Capital Humano',
            'correo'       => 'v.torres@institucion.gob.mx',
            'extension'    => 'Ext. 2010',
            'ubicacion'    => 'Edificio A, Planta Baja',
            'iniciales'    => 'VT',
            'color'        => 'success'
        ],
        [
            'nombre'       => 'Ing. Diego Armando Herrera',
            'cargo'        => 'Jefe de Departamento',
            'departamento' => 'Jefatura de Tecnologías de la Información',
            'correo'       => 'd.herrera@institucion.gob.mx',
            'extension'    => 'Ext. 2020',
            'ubicacion'    => 'Edificio B, Piso 1',
            'iniciales'    => 'DH',
            'color'        => 'dark'
        ],
        [
            'nombre'       => 'C.P. Mariana Ríos Salazar',
            'cargo'        => 'Jefa de Departamento',
            'departamento' => 'Jefatura de Recursos Financieros',
            'correo'       => 'm.rios@institucion.gob.mx',
            'extension'    => 'Ext. 2030',
            'ubicacion'    => 'Edificio A, Piso 2',
            'iniciales'    => 'MR',
            'color'        => 'warning'
        ]
    ]
];

// Función para escapar salida HTML de forma segura
function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

// Lógica de filtrado por búsqueda
$busqueda = trim($_GET['q'] ?? '');

function coincideBusqueda(array $persona, string $termino): bool
{
    if ($termino === '') {
        return true;
    }

    $textoCompleto = implode(' ', [
        $persona['nombre'],
        $persona['cargo'],
        $persona['departamento'],
        $persona['correo'],
        $persona['extension']
    ]);

    return mb_stripos($textoCompleto, $termino) !== false;
}

$mostrarCoordinador = coincideBusqueda($directorio['coordinador'], $busqueda);
$mostrarAsistente   = coincideBusqueda($directorio['asistente'], $busqueda);
$jefaturasFiltradas = array_filter(
    $directorio['jefaturas'],
    fn(array $jefa): bool => coincideBusqueda($jefa, $busqueda)
);

$totalResultados = ($mostrarCoordinador ? 1 : 0)
                 + ($mostrarAsistente ? 1 : 0)
                 + count($jefaturasFiltradas);

// Plantilla reutilizable para cada tarjeta del directorio
function renderTarjeta(array $persona, bool $destacada = false): string
{
    $borde = $destacada ? 'border-primary border-2' : 'border-0';
    $nombre = e($persona['nombre']);
    $cargo = e($persona['cargo']);
    $depto = e($persona['departamento']);
    $correo = e($persona['correo']);
    $ext = e($persona['extension']);
    $ubicacion = e($persona['ubicacion']);
    $iniciales = e($persona['iniciales']);
    $color = e($persona['color']);

    return <<<HTML
    <div class="card h-100 shadow-sm {$borde}">
        <div class="card-body d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle bg-{$color} text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                     style="width: 54px; height: 54px; font-size: 1.1rem;">
                    {$iniciales}
                </div>
                <div>
                    <span class="badge text-bg-{$color} mb-1">{$cargo}</span>
                    <h2 class="h5 card-title mb-0">{$nombre}</h2>
                </div>
            </div>

            <p class="text-body-secondary fw-medium mb-3">{$depto}</p>

            <ul class="list-unstyled small text-body-secondary mt-auto mb-0 d-flex flex-column gap-2">
                <li>
                    <i class="bi bi-envelope me-2 text-primary"></i>
                    <a href="mailto:{$correo}" class="text-decoration-none">{$correo}</a>
                </li>
                <li>
                    <i class="bi bi-telephone me-2 text-primary"></i>{$ext}
                </li>
                <li>
                    <i class="bi bi-geo-alt me-2 text-primary"></i>{$ubicacion}
                </li>
            </ul>
        </div>
    </div>
    HTML;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directorio Institucional - Bootstrap 6</title>
    <!-- Bootstrap 6 Alpha CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <header class="bg-primary text-white py-4 mb-4 shadow-sm">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-12 lg:col-7">
                    <h1 class="h3 mb-1">Directorio Organizacional</h1>
                    <p class="mb-0 opacity-75">Estructura de Coordinación, Asistencia y Jefaturas de Área</p>
                </div>
                <div class="col-12 lg:col-5">
                    <form method="GET" action="" class="d-flex flex-column sm:flex-row gap-2">
                        <input
                            type="search"
                            name="q"
                            class="form-control"
                            placeholder="Buscar por nombre, área o extensión..."
                            value="<?= e($busqueda) ?>"
                        >
                        <button type="submit" class="btn btn-light fw-medium">Buscar</button>
                        <?php if ($busqueda !== ''): ?>
                            <a href="?" class="btn btn-outline-light">Limpiar</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <?php if ($totalResultados === 0): ?>
            <div class="alert alert-warning text-center" role="alert">
                No se encontraron contactos que coincidan con <strong>"<?= e($busqueda) ?>"</strong>.
            </div>
        <?php else: ?>

            <!-- Nivel 1: Coordinación -->
            <?php if ($mostrarCoordinador): ?>
                <section class="mb-4">
                    <h2 class="h6 text-uppercase text-body-secondary fw-bold mb-3 text-center">Coordinación</h2>
                    <div class="row justify-content-center">
                        <div class="col-12 md:col-8 lg:col-6">
                            <?= renderTarjeta($directorio['coordinador'], true) ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Nivel 2: Asistencia Administrativa -->
            <?php if ($mostrarAsistente): ?>
                <section class="mb-5">
                    <h2 class="h6 text-uppercase text-body-secondary fw-bold mb-3 text-center">Apoyo Administrativo</h2>
                    <div class="row justify-content-center">
                        <div class="col-12 md:col-8 lg:col-6">
                            <?= renderTarjeta($directorio['asistente']) ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Nivel 3: Jefaturas (3 columnas en pantallas medianas y grandes) -->
            <?php if (!empty($jefaturasFiltradas)): ?>
                <section>
                    <h2 class="h6 text-uppercase text-body-secondary fw-bold mb-3 text-center">Jefaturas de Departamento</h2>
                    <div class="row g-4 justify-content-center">
                        <?php foreach ($jefaturasFiltradas as $jefatura): ?>
                            <div class="col-12 md:col-4">
                                <?= renderTarjeta($jefatura) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </main>

    <!-- Bootstrap 6 JavaScript (ESM) -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.min.js"></script>
</body>
</html>