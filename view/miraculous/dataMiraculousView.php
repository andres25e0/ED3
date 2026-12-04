<section id="miraculous" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Proporciona los datos del Miraculous</p>

            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous card-cat p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objMiraculous->getId()?>">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nombre</label>
                    <input type="text" id="name" name="name" class="form-control" maxlength="100" placeholder="Ej. Miraculous del zorro" value="<?=htmlspecialchars($objMiraculous->getName())?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kwami" class="form-label fw-semibold">Kwami</label>
                        <input type="text" id="kwami" name="kwami" class="form-control" maxlength="100" placeholder="Ej. Trixx" value="<?=htmlspecialchars($objMiraculous->getKwami())?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="power" class="form-label fw-semibold">Poder</label>
                        <input type="text" id="power" name="power" class="form-control" maxlength="200" placeholder="Ej. Ilusión" value="<?=htmlspecialchars($objMiraculous->getPower())?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Descripción</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="¿Qué forma tiene y quién lo usa?" required><?=htmlspecialchars($objMiraculous->getDescription())?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
