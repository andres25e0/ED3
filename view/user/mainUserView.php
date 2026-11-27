<!-- Administración de Usuarios (sección solo para usuarios autenticados) -->
<section id="usuarios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Usuarios</h2>
            <p class="text-muted">Personas que pueden iniciar sesión y administrar las reseñas</p>
            <a href="./new" class="btn btn-primary"><i class="fa-solid fa-user-plus me-1"></i> Agregar usuario</a>
            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger py-2 mt-3" role="alert"><i class="fa-solid fa-circle-exclamation me-1"></i> <?=htmlspecialchars($error)?></div>
            <?php } ?>
        </div>

        <div class="card shadow-sm border-0 card-miraculous">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Email</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($listUser as $user){?>
                            <tr>
                                <td><?=$user->getId()?></td>
                                <td><?=htmlspecialchars($user->getName())?></td>
                                <td><?=htmlspecialchars($user->getEmail())?></td>
                                <td><?=htmlspecialchars($user->getPhone())?></td>
                                <td class="text-end text-nowrap">
                                    <form method="post" action="./edit" class="d-inline">
                                        <input type="hidden" name="id" value="<?=$user->getId()?>">
                                        <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Editar</button>
                                    </form>
                                    <?php if($user->getId() != $_SESSION["userId"]){ ?>
                                    <form method="post" action="./delete" class="d-inline form-delete">
                                        <input type="hidden" name="id" value="<?=$user->getId()?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Eliminar</button>
                                    </form>
                                    <?php }else{ ?>
                                    <span class="badge bg-secondary ms-1">Tu cuenta</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
