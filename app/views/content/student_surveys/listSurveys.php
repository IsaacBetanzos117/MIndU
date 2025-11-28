<?php
// Variables del controlador
$surveys = $surveys ?? []; 
$return_dashboard_action = 'dashboard';
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'not_found' || $status === 'no_id'){
    $alertType = 'danger';
    $alertMessage = 'Error: La encuesta seleccionada no es válida o ya no está disponible.';
}elseif($status === 'error_submit' || $status === 'error_duplicate'){
    $alertType = 'warning';
    $alertMessage = 'Error al enviar la encuesta. Es posible que ya la hayas respondido.';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css"> 
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Encuestas disponibles</title>
</head>
<body>
    <div class="container-lg py-4">
        <?php if($alertMessage){ ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'danger' ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?> me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>
        
        <div class="mb-4">
            <h2 class="h4 fw-bold mb-0">
                <i class="fas fa-poll-h me-2"></i>
                Encuestas disponibles.
            </h2>
            <p class="text-muted">Estas son las encuestas activas que puedes responder.</p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Título</th>
                                <th scope="col" class="d-none d-lg-table-cell">Descripción</th>
                                <th scope="col" class="d-none d-lg-table-cell">Disponible hasta</th>
                                <th scope="col" class="text-end text-nowrap">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($surveys)){ ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        ¡Buen trabajo! No tienes encuestas pendientes por responder.
                                    </td>
                                </tr>
                            <?php }else{
                                foreach($surveys as $row){
                            ?>
                                <tr>
                                    <td class="fw-medium"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td class="d-none d-lg-table-cell col-description">
                                        <?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?><?php echo strlen($row['description']) > 100 ? '...' : ''; ?>
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        <?php echo htmlspecialchars(date('d/m/Y', strtotime($row['closing_date']))); ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=take_survey&survey_id=<?php echo $row['survey_id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit me-1"></i> Responder Encuesta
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
                Regresar al menú principal
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>