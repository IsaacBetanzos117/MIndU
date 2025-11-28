<?php
// Variables del controlador (vienen de ActivityController::showForumIndex)
$activities = $activities ?? [];
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css"> <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Índice de foros.</title>
</head>
<body>
    <div class="container-lg py-4">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-comments me-2"></i>
            Índice de foros.
        </h2>
        <p class="text-muted mb-4">Selecciona una actividad para ver sus comentarios.</p>
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Actividad.</th>
                                <th class="d-none d-lg-table-cell">Propósito.</th>
                                <th class="text-end text-nowrap">Acción.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($activities)){ ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No hay actividades registradas.
                                    </td>
                                </tr>
                            <?php }else{
                                foreach($activities as $row){
                            ?>
                                <tr>
                                    <td class="fw-medium"><?php echo htmlspecialchars($row['activity_name']); ?></td>
                                    <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars($row['purpose']); ?></td>
                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=activity_forum&id=<?php echo $row['mindfulness_activity_id']; ?>"
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-arrow-right me-1"></i> Entrar al foro.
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