<?php
require 'datos.php';

// Obtener el ID de la receta desde la URL (ej. receta.php?id=1)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$recetaActual = null;

foreach ($recetas as $receta) {
    if ($receta['id'] === $id) {
        $recetaActual = $receta;
        break;
    }
}

// Si alguien escribe un ID que no existe en la URL, redirigir al inicio
if (!$recetaActual) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recetaActual['titulo']) ?> | Sabor & Arte</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header class="encabezado encabezado-compacto">
        <div class="contenedor">
            <a href="index.php" class="btn-volver">← Volver al recetario</a>
        </div>
    </header>

    <main class="contenedor detalle-receta">
        <div class="detalle-cabecera">
            <span class="etiqueta-categoria-fija"><?= htmlspecialchars($recetaActual['categoria']) ?></span>
            <h1><?= htmlspecialchars($recetaActual['titulo']) ?></h1>
            <p class="descripcion-destacada"><?= htmlspecialchars($recetaActual['descripcion']) ?></p>
            
            <div class="info-rapida">
                <div><strong>⏱ Tiempo:</strong> <?= htmlspecialchars($recetaActual['tiempo']) ?></div>
                <div><strong>🍽 Porciones:</strong> <?= htmlspecialchars($recetaActual['porciones']) ?></div>
                <div><strong>📊 Dificultad:</strong> <?= htmlspecialchars($recetaActual['dificultad']) ?></div>
            </div>
        </div>

        <img src="<?= htmlspecialchars($recetaActual['imagen']) ?>" alt="<?= htmlspecialchars($recetaActual['titulo']) ?>" class="imagen-principal">

        <div class="columnas-preparacion">
            <section class="bloque-ingredientes">
                <h2>Ingredientes</h2>
                <ul>
                    <?php foreach ($recetaActual['ingredientes'] as $ingrediente): ?>
                        <li><?= htmlspecialchars($ingrediente) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="bloque-pasos">
                <h2>Preparación</h2>
                <ol>
                    <?php foreach ($recetaActual['pasos'] as $paso): ?>
                        <li><?= htmlspecialchars($paso) ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        </div>
    </main>

    <footer class="pie">
        <p>© <?= date('Y') ?> Recetario Práctica PHP. Todos los derechos reservados.</p>
    </footer>

</body>
</html>