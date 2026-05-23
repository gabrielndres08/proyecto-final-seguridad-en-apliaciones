<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "Gracof.co"; ?></title>
   <link rel="stylesheet" href="/Gracof_php/gracof.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="imagenes pagina inicio/Icono.png">
</head>
<body>

    <div class="top-bar">
        ENVÍO GRATIS POR COMPRAS SUPERIORES A $130.000
    </div>

    <header>
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="home_gracof.php">Inicio</a></li>
                <li><a href="#">Productos</a></li>
                <div class="logo">
                    <img src="imagenes pagina inicio/grafiti logo gracof.png" alt="Logo gracof grafiti" height="45px">
                </div>
                <li><a href="Nosotros.php">Nosotros</a></li>
                <li><a href="Contactanos.php">Contáctanos</a></li>
            </ul>
        </nav>
    </header>