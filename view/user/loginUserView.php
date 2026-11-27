<!-- Inicio de sesión -->
<section id="login" class="py-5 bg-light border-top">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-sm border-0 card-miraculous">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <img src="./resources/imagenes/ladybug.svg" alt="" width="56" height="56">
                            <h2 class="h3 fw-bold mt-2 mb-1">Iniciar sesión</h2>
                            <p class="text-muted small mb-0">Ingresa con tu email y contraseña para administrar las reseñas</p>
                        </div>

                        <!-- Sección de errores -->
                        <?php foreach($errors as $error){ ?>
                            <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
                        <?php } ?>

                        <form method="post" action="./login" class="form-data">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="correo@ejemplo.com" autocomplete="username" value="<?=htmlspecialchars($_POST["email"] ?? "")?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Contraseña</label>
                                <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-right-to-bracket me-1"></i> Entrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
