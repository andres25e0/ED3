<!-- Formulario de Temporada -->
<section id="temporadas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Proporciona los datos de la temporada</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objSeason->getId()?>">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nombre</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Temporada 6" maxlength="100" value="<?=htmlspecialchars($objSeason->getName())?>" required>
                </div>
                <div class="mb-3">
                    <label for="year" class="form-label fw-semibold">Año de estreno</label>
                    <input type="number" id="year" name="year" class="form-control" placeholder="Ej. 2025" min="2015" value="<?=$objSeason->getYear() ?: ""?>" required>
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Descripción</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="¿De qué trata la temporada?" required><?=htmlspecialchars($objSeason->getDescription())?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
