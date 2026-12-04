<section id="episodios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Episodios</h2>
            <p class="text-muted">Capítulos de cada temporada de Miraculous</p>
            <a href="./new" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Agregar episodio</a>
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="card shadow-sm border-0 card-miraculous">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Temporada</th>
                            <th scope="col">No.</th>
                            <th scope="col">Título</th>
                            <th scope="col">Sinopsis</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($listEpisode as $episode){?>
                            <tr>
                                <td><?=htmlspecialchars($seasonNames[$episode->getSeasonId()] ?? "Sin temporada")?></td>
                                <td><?=$episode->getEpisodeNumber()?></td>
                                <td><?=htmlspecialchars($episode->getName())?></td>
                                <td class="small text-muted"><?=htmlspecialchars($episode->getSynopsis())?></td>
                                <td class="text-end text-nowrap">
                                    <form method="post" action="./edit" class="d-inline">
                                        <input type="hidden" name="id" value="<?=$episode->getId()?>">
                                        <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                                    </form>
                                    <form method="post" action="./delete" class="d-inline form-delete">
                                        <input type="hidden" name="id" value="<?=$episode->getId()?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if(empty($listEpisode)){ ?>
                <p class="text-center text-muted p-3 mb-0">No hay episodios registrados.</p>
            <?php } ?>
        </div>
    </div>
</section>
