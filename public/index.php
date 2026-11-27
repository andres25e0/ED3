<?php
//Controlador frontal: todas las peticiones llegan a este archivo (public/index.php)
session_start();//Manejo de la sesión del usuario ($_SESSION)
ob_start();//Búfer de salida para que los controladores puedan redireccionar con header()
chdir(dirname(__DIR__));//Se trabaja desde la raíz del proyecto (./src, ./view, ./logs)
require_once("./src/loader.php");
//En que ruta se ejecuta el script (sin la carpeta public)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '/');

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Miraculous - Reseñas de Temporadas</title>
        <link rel="icon" type="image/svg+xml" href="<?=$base?>/resources/imagenes/ladybug.svg">
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">        
        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">      
        <!-- Tipografía (Google Fonts) -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap">
        <!-- Hoja de Estilos Personalizada -->
        <link rel="stylesheet" href="<?=$base?>/resources/css/style.css">
    </head>

    <body class="d-flex flex-column min-vh-100">
        <!-- Imprime la ruta en la etiqueta h1 -->
        
        <!-- rutas estaticas -->
        <?php include_once("./view/static/header.php") ?>
        <?php include_once("./view/static/navigator.php") ?>
    
        <!-- Contenido Principal -->
        <main id="inicio" class="flex-grow-1">
            <?php
            //delega la lógica al objeto $frontController. El método getRoute($ruta) 
            //evalúa la URL capturada en $ruta y decide qué vista o controlador 
            //interno debe ejecutarse e imprimirse en ese espacio.
            $frontController->getRoute();
            ?>
        </main>
        <!-- rutas estaticas -->
        <?php include_once("./view/static/footer.php") ?>
    
        <!-- Script Bootstrap 5 Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Script Personalizado JS -->
        <script src="<?=$base?>/resources/js/main.js"></script>
    </body>
</html>