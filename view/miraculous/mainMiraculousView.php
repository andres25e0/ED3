<section id="miraculous" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Miraculous</h2>
            <p class="text-muted">Joyas mágicas, sus kwamis y sus poderes</p>
            <a href="./new" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Agregar Miraculous</a>
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="row g-4">
            <?php
            foreach($listMiraculous as $miraculous){?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous card-cat">
                        <div class="card-body p-4">
                            <h3 class="h5 fw-bold mb-2"><i class="fa-solid fa-gem text-primary me-2"></i><?=htmlspecialchars($miraculous->getName())?></h3>
                            <p class="mb-1"><span class="badge bg-success rounded-pill">Kwami: <?=htmlspecialchars($miraculous->getKwami())?></span>
                            <span class="badge bg-dark rounded-pill">Poder: <?=htmlspecialchars($miraculous->getPower())?></span></p>
                            <p class="text-muted small mb-0"><?=htmlspecialchars($miraculous->getDescription())?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex gap-2 px-4 pb-4">
                            <form method="post" action="./edit">
                                <input type="hidden" name="id" value="<?=$miraculous->getId()?>">
                                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                            </form>
                            <form method="post" action="./delete" class="form-delete">
                                <input type="hidden" name="id" value="<?=$miraculous->getId()?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php
            }
            ?>
            <?php if(empty($listMiraculous)){ ?>
                <p class="text-center text-muted">No hay Miraculous registrados.</p>
            <?php } ?>
        </div>
    </div>
</section>
