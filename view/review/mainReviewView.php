<!-- Reseñas (sección solo para usuarios autenticados) -->
<section id="resenas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Reseñas de temporadas</h2>
            <p class="text-muted">Opiniones y calificaciones de cada temporada de Miraculous</p>
            <a href="./new" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Escribir reseña</a>
            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="row g-4">
            <?php
            foreach($listReview as $review){?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous card-cat">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary rounded-pill"><?=htmlspecialchars($seasonNames[$review->getSeasonId()] ?? "Sin temporada")?></span>
                                <span class="stars" title="<?=$review->getRating()?> de 5">
                                    <?php for($i = 1; $i <= 5; $i++){ ?><i class="fa-<?=$i <= $review->getRating() ? "solid" : "regular"?> fa-star"></i><?php } ?>
                                </span>
                            </div>
                            <blockquote class="mb-2">“<?=htmlspecialchars($review->getComment())?>”</blockquote>
                            <p class="text-muted small mb-0"><i class="fa-solid fa-user me-1"></i> <?=htmlspecialchars($review->getAuthor())?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex gap-2 px-4 pb-4">
                            <form method="post" action="./edit">
                                <input type="hidden" name="id" value="<?=$review->getId()?>">
                                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                            </form>
                            <form method="post" action="./delete" class="form-delete">
                                <input type="hidden" name="id" value="<?=$review->getId()?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php
            }
            ?>
            <?php if(empty($listReview)){ ?>
                <p class="text-center text-muted">Aún no hay reseñas registradas.</p>
            <?php } ?>
        </div>
    </div>
</section>
