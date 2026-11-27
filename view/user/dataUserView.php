<!-- Formulario de Usuario -->
<section id="usuarios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Proporciona los datos del usuario</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objUser->getId()?>">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nombre</label>
                    <input type="text" id="name" name="name" class="form-control" maxlength="100" placeholder="Nombre completo" value="<?=htmlspecialchars($objUser->getName())?>" required>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" class="form-control" maxlength="100" placeholder="correo@ejemplo.com" value="<?=htmlspecialchars($objUser->getEmail())?>" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="phone" class="form-label fw-semibold">Teléfono</label>
                        <input type="tel" id="phone" name="phone" class="form-control" maxlength="20" placeholder="7771234567" value="<?=htmlspecialchars($objUser->getPhone())?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Contraseña</label>
                    <!-- la contraseña nunca se muestra; al editar se deja vacía para conservar la actual -->
                    <input type="<?=$tipoPassword?>" id="password" name="password" class="form-control" autocomplete="new-password"
                        placeholder="<?=$objUser->getId() == 0 ? "Escribe una contraseña" : "Deja vacío para conservar la contraseña actual"?>" <?=$objUser->getId() == 0 ? "required" : ""?>>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
