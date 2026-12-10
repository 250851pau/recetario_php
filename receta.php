<?php
session_start();
require 'datos.php';

if (!isset($_SESSION['favoritos'])) {
    $_SESSION['favoritos'] = [];
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Multiplicador de porciones (solo permite 1, 2 o 3; por defecto 1)
$multiplicador = isset($_GET['mult']) && in_array((int)$_GET['mult'], [1, 2, 3]) ? (int)$_GET['mult'] : 1;

$recetaActual = null;
foreach ($recetas as $receta) {
    if ($receta['id'] === $id) {
        $recetaActual = $receta;
        break;
    }
}

if (!$recetaActual) {
    header('Location: index.php');
    exit;
}

$esFavorita = in_array($recetaActual['id'], $_SESSION['favoritos']);

// Función PHP para escalar cantidades (enteros y fracciones) automáticamente
function escalarTexto($texto, $mult) {
    if ($mult === 1) return $texto;
    return preg_replace_callback('/^(\d+\/\d+|\d+)/', function($coincidencia) use ($mult) {
        $valor = $coincidencia[1];
        if (strpos($valor, '/') !== false) {
            list($num, $den) = explode('/', $valor);
            $resultado = ($num / $den) * $mult;
        } else {
            $resultado = (float)$valor * $mult;
        }
        // Formatear para evitar decimales largos innecesarios
        return (floor($resultado) == $resultado) ? (string)$resultado : number_format($resultado, 1);
    }, $texto);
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
        <div class="contenedor barra-superior-detalle">
            <a href="index.php" class="btn-volver">← Volver al recetario</a>
            <a href="favoritos.php?id=<?= $recetaActual['id'] ?>" class="btn-fav-detalle <?= $esFavorita ? 'fav-activo' : '' ?>">
                <?= $esFavorita ? '❤️ Guardada en Favoritas' : '🤍 Guardar en Favoritas' ?>
            </a>
        </div>
    </header>

    <main class="contenedor detalle-receta">
        <div class="detalle-cabecera">
            <span class="etiqueta-categoria-fija"><?= htmlspecialchars($recetaActual['categoria']) ?></span>
            <h1><?= htmlspecialchars($recetaActual['titulo']) ?></h1>
            <p class="descripcion-destacada"><?= htmlspecialchars($recetaActual['descripcion']) ?></p>
            
            <div class="info-rapida">
                <div><strong>⏱ Tiempo:</strong> <?= htmlspecialchars($recetaActual['tiempo']) ?></div>
                <div><strong>🍽 Porciones:</strong> <?= htmlspecialchars(escalarTexto($recetaActual['porciones'], $multiplicador)) ?></div>
                <div><strong>📊 Dificultad:</strong> <?= htmlspecialchars($recetaActual['dificultad']) ?></div>
            </div>

            <!-- Calculadora dinámica de porciones -->
            <div class="calculadora-porciones">
                <span><strong>Calcular ingredientes para:</strong></span>
                <div class="botones-mult">
                    <a href="receta.php?id=<?= $id ?>&mult=1" class="btn-mult <?= $multiplicador === 1 ? 'activo' : '' ?>">1x (Original)</a>
                    <a href="receta.php?id=<?= $id ?>&mult=2" class="btn-mult <?= $multiplicador === 2 ? 'activo' : '' ?>">2x (Doble)</a>
                    <a href="receta.php?id=<?= $id ?>&mult=3" class="btn-mult <?= $multiplicador === 3 ? 'activo' : '' ?>">3x (Triple)</a>
                </div>
            </div>
        </div>

        <img src="<?= htmlspecialchars($recetaActual['imagen']) ?>" alt="<?= htmlspecialchars($recetaActual['titulo']) ?>" class="imagen-principal">

        <div class="columnas-preparacion">
            <section class="bloque-ingredientes">
                <h2>Ingredientes <?= $multiplicador > 1 ? "(x$multiplicador)" : '' ?></h2>
                <ul>
                    <?php foreach ($recetaActual['ingredientes'] as $ingrediente): ?>
                        <li><?= htmlspecialchars(escalarTexto($ingrediente, $multiplicador)) ?></li>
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