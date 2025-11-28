<?php
// Variables del controlador (vienen de UserController::listActivitiesForStudent)
$activities = $activities ?? [];
$status = $_GET['status'] ?? null;
$alertMessage = '';

if ($status === 'rating_success') {
    $alertMessage = '¡Gracias! Tu calificación ha sido guardada.';
} elseif ($status === 'error_no_id' || $status === 'error_not_found') {
    $alertMessage = 'Error: No se pudo encontrar la actividad solicitada.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Mis actividades.</title>
</head>
<body>
    <div class="container-lg py-4">

        <?php if ($alertMessage){ ?>
        <div class="alert alert-<?php echo ($status === 'rating_success' ? 'success' : 'danger'); ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas <?php echo ($status === 'rating_success' ? 'fa-check-circle' : 'fa-exclamation-triangle'); ?> me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <h2 class="h4 fw-bold mb-4">Mis actividades asignadas.</h2>
        
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nombre de la actividad.</th>
                                <th class="d-none d-lg-table-cell">Descripción</th>
                                <th>Estado</th>
                                <th class="d-none d-lg-table-cell">Revisión del docente</th>
                                <th class="text-end text-nowrap">Acción</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if(empty($activities)){ ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No tienes actividades asignadas.
                                    </td>
                                </tr>
                                <?php }else{
                                        foreach($activities as $act){ ?>
                                    <tr>
                                        <td class="fw-medium">
                                            <?php echo htmlspecialchars($act['activity_name']); ?>
                                            <?php if(!empty($act['resource_url'])){ ?>
                                                <a href="<?php echo htmlspecialchars($act['resource_url']); ?>" class="d-block small" target="_blank" title="<?php echo htmlspecialchars($act['resource_title']); ?>">
                                                    <i class="fas fa-play me-1"></i> Ver recurso (<?php echo htmlspecialchars($act['resource_type']); ?>)
                                                </a>
                                            <?php } ?>
                                        </td>
                                        
                                        <td class="d-none d-lg-table-cell col-description">
                                            <?php echo htmlspecialchars($act['description']); ?>
                                        </td>

                                        <td>
                                            <?php if($act['status'] == 'Completada'){ ?>
                                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">Completada</span>
                                            <?php }else{ ?>
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill">Pendiente</span>
                                            <?php } ?>
                                        </td>
                                        
                                        <td class="d-none d-lg-table-cell">
                                            <?php if(!empty($act['teacher_rating']) && $act['teacher_rating'] > 0){ ?>
                                                <span class="fw-bold"><?php echo htmlspecialchars($act['teacher_rating']); ?>/10</span>
                                                <p class="mb-0 small fst-italic">"<?php echo htmlspecialchars($act['comments_teacher']); ?>"</p>
                                            <?php }elseif($act['status'] == 'Completada'){ ?>
                                                <span class="text-muted small">Pendiente de revisión</span>
                                            <?php }else{ ?>
                                                <span class="text-muted small">---</span>
                                            <?php } ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <?php if($act['status'] == 'Completada'){ ?>
                                                <span class="text-muted" title="Tu calificación">
                                                    <i class="fas fa-star text-warning"></i>
                                                    <?php echo htmlspecialchars($act['student_rating']); ?>/5
                                                </span>
                                            <?php }else{ ?>
                                                <a href="index.php?action=rate_activity_form&id=<?php echo $act['student_activity_id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit me-1"></i> Completar y calificar.
                                                </a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
             <a href="index.php?action=dashboard" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Regresar al Dashboard
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>