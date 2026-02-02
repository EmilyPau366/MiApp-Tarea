<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-3">Listado de Alumnos</h2>
    <p class="text-muted">Cantidad de registros: <?= $cantidad ?></p>

    <table class="table table-bordered table-hover table-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($alumnos)): ?>
            <?php foreach ($alumnos as $a): ?>
                <tr>
                    <td><?= $a['ID'] ?></td>
                    <td><?= $a['Cedula'] ?></td>
                    <td><?= $a['Nombres'] ?></td>
                    <td><?= $a['Apellidos'] ?></td>
                    <td><?= $a['Correo'] ?></td>
                    <td><?= $a['Telefono'] ?></td>
                    <td><?= $a['FechaNacimiento'] ?></td>
                    <td class="text-center">
                        <!-- VER -->
                        <a href="index.php?accion=verAlumno&id=<?= $a['ID'] ?>"
                           class="btn btn-outline-info btn-sm" title="Ver">
                            <i class="bi bi-eye"></i>
                        </a>

                        <!-- EDITAR -->
                        <a href="index.php?accion=editarAlumno&id=<?= $a['ID'] ?>"
                           class="btn btn-outline-warning btn-sm" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <!-- ELIMINAR -->
                        <a href="index.php?accion=eliminarAlumno&id=<?= $a['ID'] ?>"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('¿Está seguro de eliminar este alumno?')"
                           title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-danger">
                    No existen registros
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    <a class="btn btn-outline-primary" href="index.php?accion=menu">Volver</a>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>