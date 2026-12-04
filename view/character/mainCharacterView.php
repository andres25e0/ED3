<section id="personajes" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Personajes</h2>
            <p class="text-muted">Héroes y personajes principales de Miraculous</p>
            <a href="./new" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Agregar personaje</a>
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="row g-4">
            <?php
            foreach($listCharacter as $character){?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="h5 fw-bold mb-0"><i class="fa-solid fa-mask text-primary me-2"></i><?=htmlspecialchars($character->getName())?></h3>
                                <span class="badge bg-dark rounded-pill"><?=htmlspecialchars($character->getAlias())?></span>
                            </div>
                            <p class="text-muted small mb-0"><?=htmlspecialchars($character->getDescription())?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex gap-2 px-4 pb-4">
                            <form method="post" action="./edit">
                                <input type="hidden" name="id" value="<?=$character->getId()?>">
                                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                            </form>
                            <form method="post" action="./delete" class="form-delete">
                                <input type="hidden" name="id" value="<?=$character->getId()?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php
            }
            ?>
            <?php if(empty($listCharacter)){ ?>
                <p class="text-center text-muted">No hay personajes registrados.</p>
            <?php } ?>
        </div>
    </div>
</section>
