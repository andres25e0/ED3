<section id="personajes" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Proporciona los datos del personaje</p>

            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objCharacter->getId()?>">
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre</label>
                        <input type="text" id="name" name="name" class="form-control" maxlength="100" placeholder="Ej. Alya Césaire" value="<?=htmlspecialchars($objCharacter->getName())?>" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="alias" class="form-label fw-semibold">Identidad de héroe</label>
                        <input type="text" id="alias" name="alias" class="form-control" maxlength="100" placeholder="Ej. Rena Rouge" value="<?=htmlspecialchars($objCharacter->getAlias())?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Descripción</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="¿Quién es este personaje?" required><?=htmlspecialchars($objCharacter->getDescription())?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
