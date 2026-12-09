<?php

    require_once "funciones.php";
    require_once "datos.php";

    $libro = [];
    $id =0;

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Libros</title>

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<header>
    <div class="contenedor">

        <h1>Mini Biblioteca</h1>

        <nav>
            <a href="index.php">Libros</a>
        </nav>

    </div>
</header>


<main class="contenedor">

    <h2>Catálogo de libros</h2>

    <section class="libros">

        <?php if ($libro["id"] === $id){ ?>

            <article class="libro">
                <h3><?= escapar($libro["titulo"]) ?></h3>
                <p>Autor: <?= escapar($libro["autor"]) ?></p>
                <p class="precio"> <?= formatearPrecio($libro["precio"]) ?> €</p>
                <p>Ejemplares: <?= $libro["ejemplares"] ?></p>
                <p>
                    Estado:
                    <span class="estado <?= obtenerEstadoClase($libro["ejemplares"]) ?>"><?= obtenerEstado($libro["ejemplares"]) ?></span>
                </p>
                <a href="libro.php?id=<?= $libro["id"] ?>">Ver Libro</a>
            </article>

        <?php }elseif(){ ?>

            <p></p>

        <?php } ?>
    </section>

</main>


<footer>
    <div class="contenedor">
        Desarrollo Web en Entorno Servidor
    </div>
</footer>

</body>

</html>