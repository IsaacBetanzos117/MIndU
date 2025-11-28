<?php
$activities = $activities ?? [];
$criterium = $criterium ?? null;
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'success_delete'){
    $alertType = 'success';
    $alertMessage = '¡Actividad eliminada correctamente!';
}elseif($status === 'error_delete'){
    $alertType = 'danger';
    $alertMessage = 'Error: No se pudo eliminar la actividad. Es posible que esté siendo utilizada.';
}elseif ($status === 'success_update'){
    $alertType = 'success';
    $alertMessage = '¡Actividad actualizada con éxito!';
}
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Consulta de actividades</title>
</head>
<body>
    <div class="container-lg py-4">
        <?php if($alertMessage){ ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="h4 fw-bold mb-0">
                <i class="fas fa-tasks me-2"></i>
                Gestión de actividades
            </h2>
            <a href="index.php?action=activityForm" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>
                Crear nueva actividad.
            </a>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="index.php?action=view_activities" method="POST" class="mb-3">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search_term" 
                               placeholder="Buscar por nombre o propósito..." 
                               value="<?= htmlspecialchars($criterium ?? '') ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search me-1"></i> Buscar
                        </button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" class="col-description">Descripción</th>
                                <th scope="col">Duración</th>
                                <th scope="col" class="d-none d-lg-table-cell">Propósito</th>
                                <th scope="col" class="d-none d-lg-table-cell">Dificultad</th>
                                <th scope="col" class="d-none d-lg-table-cell">Recurso ID</th>
                                <th scope="col" class="d-none d-lg-table-cell">Rating</th>
                                <th scope="col" class="d-none d-lg-table-cell">Estado</th>
                                <th scope="col" class="text-end text-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($activities)){ ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <?php if($criterium){ ?>
                                            No se encontraron actividades con el término "<?= htmlspecialchars($criterium) ?>".
                                        <?php }else{ ?>
                                            No hay actividades registradas. <a href="index.php?action=activityForm">¡Crea la primera!</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php }else{ ?>
                                <?php foreach($activities as $row){ ?>
                                    <tr>
                                        <th scope="row" class="fw-bold"><?= htmlspecialchars($row['mindfulness_activity_id']) ?></th>
                                        <td class="fw-medium text-nowrap"><?= htmlspecialchars($row['activity_name']) ?></td>
                                        <td class="col-description">
                                            <?= htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : '') ?>
                                        </td>
                                        <td class="text-center"><?= htmlspecialchars($row['duration']) ?> min</td>
                                        <td class="d-none d-lg-table-cell"><?= htmlspecialchars($row['purpose']) ?></td>
                                        <td class="d-none d-lg-table-cell"><?= htmlspecialchars($row['difficulty_level']) ?></td>
                                        <td class="d-none d-lg-table-cell text-center"><?= htmlspecialchars($row['resource_id']) ?></td>
                                        <td class="d-none d-lg-table-cell text-center"><?= htmlspecialchars($row['rating']) ?></td>
                                        <td class="d-none d-lg-table-cell"><?= htmlspecialchars($row['status']) ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="index.php?action=updateActivitiesMindfulness&mindfulness_activity_id=<?= $row['mindfulness_activity_id'] ?>"
                                               class="btn btn-sm btn-outline-primary mx-1" title="Editar">
                                                <i class="fas fa-pencil-alt me-1"></i> Actualizar
                                            </a>
                                            <a href="index.php?action=deleteActivitiesMindfulness&mindfulness_activity_id=<?= $row['mindfulness_activity_id'] ?>"
                                               class="btn btn-sm btn-outline-danger" title="Eliminar"
                                               onclick="return confirm('¿Seguro que desea eliminar <?= htmlspecialchars(addslashes($row['activity_name'])) ?>?');">
                                                <i class="fas fa-trash-alt me-1"></i> Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div> 
            </div> 
        </div>
        <div class="text-center mt-4">
             <a href="index.php?action=<?= htmlspecialchars($return_dashboard_action) ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar al menú
            </a>
        </div>
    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>