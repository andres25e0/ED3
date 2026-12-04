<?php
$uri = rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
$lock = isset($_SESSION["login"]) ? "" : '<i class="fa-solid fa-lock ms-1 small" title="Requiere iniciar sesión"></i>';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?=$base?>/">Miraculous</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link <?=rtrim($uri, "/") === $base ? "active" : ""?>" href="<?=$base?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/temporadas/") ? "active" : ""?>" href="<?=$base?>/temporadas/main"><i class="fa-solid fa-tv me-1"></i> Temporadas</a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/resenas/") ? "active" : ""?>" href="<?=$base?>/resenas/main"><i class="fa-solid fa-star me-1"></i> Reseñas<?=$lock?></a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/personajes/") ? "active" : ""?>" href="<?=$base?>/personajes/main"><i class="fa-solid fa-mask me-1"></i> Personajes<?=$lock?></a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/episodios/") ? "active" : ""?>" href="<?=$base?>/episodios/main"><i class="fa-solid fa-film me-1"></i> Episodios<?=$lock?></a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/miraculous/") ? "active" : ""?>" href="<?=$base?>/miraculous/main"><i class="fa-solid fa-gem me-1"></i> Miraculous<?=$lock?></a></li>
                <li class="nav-item"><a class="nav-link <?=str_contains($uri, "/usuarios/") ? "active" : ""?>" href="<?=$base?>/usuarios/main"><i class="fa-solid fa-users me-1"></i> Usuarios<?=$lock?></a></li>
            </ul>
        </div>
    </div>
</nav>
