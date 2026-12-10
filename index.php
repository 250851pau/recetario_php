<?php
require 'datos.php';

// Lógica para filtrar por categoría si el usuario hace clic en algún botón
$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : 'Todas';
$recetasFiltradas = [];

foreach ($recetas as $receta) {
    if ($categoriaSeleccionada === 'Todas' || $receta['categoria'] === $categoriaSeleccionada) {
        $recetasFiltradas[] = $receta;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabor & Arte | Recetario Profesional</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header class="encabezado">
        <div class="contenedor">
            <h1>Sabor & Arte</h1>
            <p>Colección de recetas seleccionadas paso a paso</p>
        </div>
    </header>

    <main class="contenedor">
        <!-- Barra de filtros por categoría -->
        <nav class="filtros">
            <?php
            $categorias = ['Todas', 'Mexicana', 'Italiana', 'Mariscos', 'Saludable', 'Postres'];
            foreach ($categorias as $cat):
                $claseActiva = ($categoriaSeleccionada === $cat) ? 'activo' : '';
            ?>
                <a href="index.php?categoria=<?= urlencode($cat) ?>" class="btn-filtro <?= $claseActiva ?>">
                    <?= htmlspecialchars($cat) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Cuadrícula dinámica de recetas -->
        <section class="grid-recetas">
            <?php foreach ($recetasFiltradas as $receta): ?>
                <article class="tarjeta">
                    <div class="tarjeta-imagen">
                        <span class="etiqueta-categoria"><?= htmlspecialchars($receta['categoria']) ?></span>
                        <img src="<?= htmlspecialchars($receta['imagen']) ?>" alt="<?= htmlspecialchars($receta['titulo']) ?>">
                    </div>
                    <div class="tarjeta-contenido">
                        <div class="metadatos">
                            <span>⏱ <?= htmlspecialchars($receta['tiempo']) ?></span>
                            <span>📊 <?= htmlspecialchars($receta['dificultad']) ?></span>
                        </div>
                        <h2><?= htmlspecialchars($receta['titulo']) ?></h2>
                        <p><?= htmlspecialchars($receta['descripcion']) ?></p>
                        <a href="receta.php?id=<?= $receta['id'] ?>" class="btn-ver">Ver Receta Completa</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="pie">
        <p>© <?= date('Y') ?> Recetario Práctica PHP. Todos los derechos reservados.</p>
    </footer>

</body>
</html>