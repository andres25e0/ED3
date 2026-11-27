<!-- Formulario de Reseña -->
<section id="resenas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Elige la temporada, califícala y comparte tu opinión</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous card-cat p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objReview->getId()?>">
                <div class="mb-3">
                    <label for="seasonId" class="form-label fw-semibold">Temporada</label>
                    <select id="seasonId" name="seasonId" class="form-select" required>
                        <option value="">Selecciona una temporada</option>
                        <?php foreach($listSeason as $season){ ?>
                            <option value="<?=$season->getId()?>" <?=$season->getId() == $objReview->getSeasonId() ? "selected" : ""?>><?=htmlspecialchars($season->getName())?> (<?=$season->getYear()?>)</option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="author" class="form-label fw-semibold">Autor</label>
                        <input type="text" id="author" name="author" class="form-control" maxlength="100" placeholder="Tu nombre" value="<?=htmlspecialchars($objReview->getAuthor())?>" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="rating" class="form-label fw-semibold">Calificación</label>
                        <select id="rating" name="rating" class="form-select" required>
                            <?php for($i = 5; $i >= 1; $i--){ ?>
                                <option value="<?=$i?>" <?=$i == $objReview->getRating() ? "selected" : ""?>><?=str_repeat("★", $i)?> (<?=$i?>)</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="comment" class="form-label fw-semibold">Comentario</label>
                    <textarea id="comment" name="comment" class="form-control" rows="4" placeholder="¿Qué te pareció la temporada?" required><?=htmlspecialchars($objReview->getComment())?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
