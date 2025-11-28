<?php
// Variables del controlador
$pending_activities = $pending_activities ?? [];
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Entregas pendientes de calificar.</title>
</head>
<body>
    <div class="container-lg py-4">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-user-check me-2"></i>
            Entregas pendientes de calificar.
        </h2>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Estudiante</th>
                                <th scope="col">Actividad</th>
                                <th scope="col" class="d-none d-lg-table-cell">Calificación Alumno</th>
                                <th scope="col" class="d-none d-lg-table-cell">Comentario Alumno</th>
                                <th scope="col" class="text-end text-nowrap">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($pending_activities)){ ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-check-circle me-2"></i>
                                        ¡Excelente! No tienes actividades pendientes por calificar.
                                    </td>
                                </tr>
                            <?php }else{
                                    foreach($pending_activities as $row){
                            ?>
                                    <tr>
                                        <td class="fw-medium">
                                            <?php echo htmlspecialchars($row['student_name'] . ' ' . $row['student_lastname']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['activity_name']); ?></td>
                                        <td class="d-none d-lg-table-cell text-center">
                                            <i class="fas fa-star text-warning"></i>
                                            <?php echo htmlspecialchars($row['student_rating']); ?> / 5
                                        </td>
                                        <td class="d-none d-lg-table-cell col-description fst-italic">
                                            "<?php echo htmlspecialchars($row['student_comments']); ?>"
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="index.php?action=teacher_rate_form&id=<?php echo $row['student_activity_id']; ?>" 
                                            class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit me-1"></i> Revisar y calificar.
                                            </a>
                                        </td>
                                    </tr>
                                <?php 
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
             <a href="index.php?action=<?php echo htmlspecialchars($return_dashboard_action); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar al menú.
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>