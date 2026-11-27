<!-- Temporadas -->
<section id="temporadas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Temporadas de Miraculous</h2>
            <p class="text-muted">Conoce cada temporada de Las aventuras de Ladybug y Cat Noir</p>
            <div class="row justify-content-center g-2 mt-3">
                <div class="col-md-7">
                    <input type="text" id="filter-temporadas" class="form-control" placeholder="🔍 Filtrar temporada (ej. Temporada 2)..." aria-label="Filtrar temporadas">
                </div>
                <?php if(isset($_SESSION["login"])){ ?>
                <div class="col-md-auto">
                    <a href="./new" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Agregar temporada</a>
                </div>
                <?php } ?>
            </div>
            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="row g-4" id="temporadas-list">
            <?php
            foreach($listSeason as $season){?>
                <div class="col-md-6 col-lg-4 temporada-card" data-nombre="<?=htmlspecialchars($season->getName())?>">
                    <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="h5 fw-bold mb-0"><i class="fa-solid fa-tv text-primary me-2"></i><?=htmlspecialchars($season->getName())?></h3>
                                <span class="badge bg-dark rounded-pill"><?=$season->getYear()?></span>
                            </div>
                            <p class="text-muted small mb-0"><?=htmlspecialchars($season->getDescription())?></p>
                        </div>
                        <?php if(isset($_SESSION["login"])){ ?>
                        <div class="card-footer bg-transparent border-0 d-flex gap-2 px-4 pb-4">
                            <form method="post" action="./edit">
                                <input type="hidden" name="id" value="<?=$season->getId()?>">
                                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                            </form>
                            <form method="post" action="./delete" class="form-delete" data-confirm="¿Eliminar esta temporada? También se eliminarán sus reseñas.">
                                <input type="hidden" name="id" value="<?=$season->getId()?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                            </form>
                        </div>
                        <?php } ?>
                    </article>
                </div>
            <?php
            }
            ?>
            <?php if(empty($listSeason)){ ?>
                <p class="text-center text-muted">No hay temporadas registradas.</p>
            <?php } ?>
        </div>
    </div>
</section>
