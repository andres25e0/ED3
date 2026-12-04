<section id="episodios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="max-w-700 mx-auto">
            <h2 class="h3 fw-bold text-center mb-2"><?=$titleDlg?></h2>
            <p class="text-muted text-center">Proporciona los datos del episodio</p>

            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>

            <form method="post" action="./new" class="card card-body shadow-sm border-0 card-miraculous p-4 form-data">
                <input type="hidden" id="id" name="id" value="<?=$objEpisode->getId()?>">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="seasonId" class="form-label fw-semibold">Temporada</label>
                        <select id="seasonId" name="seasonId" class="form-select" required>
                            <option value="">Selecciona una temporada</option>
                            <?php foreach($listSeason as $season){ ?>
                                <option value="<?=$season->getId()?>" <?=$season->getId() == $objEpisode->getSeasonId() ? "selected" : ""?>><?=htmlspecialchars($season->getName())?> (<?=$season->getYear()?>)</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="episodeNumber" class="form-label fw-semibold">Número</label>
                        <input type="number" id="episodeNumber" name="episodeNumber" class="form-control" min="1" placeholder="Ej. 1" value="<?=$objEpisode->getEpisodeNumber() ?: ""?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Título</label>
                    <input type="text" id="name" name="name" class="form-control" maxlength="150" placeholder="Título del episodio" value="<?=htmlspecialchars($objEpisode->getName())?>" required>
                </div>
                <div class="mb-4">
                    <label for="synopsis" class="form-label fw-semibold">Sinopsis</label>
                    <textarea id="synopsis" name="synopsis" class="form-control" rows="4" placeholder="¿Qué pasa en este episodio?" required><?=htmlspecialchars($objEpisode->getSynopsis())?></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
