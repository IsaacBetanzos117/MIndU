<?php
//  Variables del controlador.
$surveys = $surveys ?? []; 
$criterium = $criterium ?? null;
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'success_create'){
    $alertType = 'success';
    $alertMessage = '¡Encuesta creada correctamente!';
}elseif($status === 'success_update'){
    $alertType = 'success';
    $alertMessage = '¡Encuesta actualizada con éxito!';
}elseif($status === 'success_delete'){
    $alertType = 'success';
    $alertMessage = '¡Encuesta eliminada correctamente!';
}elseif($status === 'error_delete'){
    $alertType = 'danger';
    $alertMessage = 'Error: No se pudo eliminar la encuesta. Es posible que tuviera datos asociados.';
}elseif($status === 'error_no_id'){
    $alertType = 'danger';
    $alertMessage = 'Error: No se especificó ningún ID para la operación.';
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
    <title>Gestión de encuestas</title>
</head>
<body>
    <div class="container-lg py-4">
        <?php if ($alertMessage){ ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="h4 fw-bold mb-0">
                <i class="fas fa-poll-h me-2"></i>
                Gestión de encuestas.
            </h2>

            <a href="index.php?action=surveyForm" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>
                Crear nueva encuesta.
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <!-- Barra de búsqueda -->
                <form action="index.php?action=view_surveys" method="POST" class="mb-3">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search_term" 
                               placeholder="Buscar por título o descripción..." 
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
                                <th scope="col">Título</th>
                                <th scope="col" class="d-none d-lg-table-cell">Profesor</th>
                                <th scope="col" class="d-none d-lg-table-cell">Fecha Cierre</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="text-end text-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php if(empty($surveys)){ ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <?php if($criterium){ ?>
                                            No se encontraron encuestas con el término "<?php echo htmlspecialchars($criterium); ?>".
                                        <?php }else{ ?>
                                            No hay encuestas registradas. 
                                            <a href="index.php?action=surveyForm">¡Crea la primera!</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            
                            <?php }else{
                                foreach($surveys as $row){
                            ?>
                                <tr>
                                    <th scope="row" class="fw-bold"><?php echo htmlspecialchars($row['survey_id']); ?></th>
                                    <td class="fw-medium"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars($row['teacher_name']); ?></td>
                                    <td class="d-none d-lg-table-cell">
                                        <?php echo htmlspecialchars(date('d/m/Y', strtotime($row['closing_date']))); ?>
                                    </td>
                                    
                                    <td>
                                        <!-- Badge de estado (Activa/Cerrada) -->
                                        <?php if($row['state'] === 'Activa'){ ?>
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">
                                                <i class="fas fa-check-circle me-1"></i>Activa.
                                            </span>
                                        <?php }else{ ?>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill">
                                                <i class="fas fa-times-circle me-1"></i>Cerrada.
                                            </span>
                                        <?php } ?>
                                    </td>
                                    
                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=manageQuestions&survey_id=<?php echo $row['survey_id']; ?>" 
                                           class="btn btn-sm btn-outline-secondary mx-1" 
                                           title="Gestionar preguntas">
                                            <i class="fas fa-tasks me-1"></i> Preguntas
                                        </a>
                                        <a href="index.php?action=updateSurvey&survey_id=<?php echo $row['survey_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary mx-1" 
                                           title="Editar encuesta">
                                            <i class="fas fa-pencil-alt me-1"></i> Editar
                                        </a>
                                        <a href="index.php?action=view_results&survey_id=<?php echo $row['survey_id']; ?>"
                                            class="btn btn-sm btn-outline-success mx-1" 
                                            title="Ver resultados">
                                            <i class="fas fa-chart-bar me-1"></i> Resultados
                                        </a>                                        
                                        <a href="index.php?action=deleteSurvey&survey_id=<?php echo $row['survey_id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Eliminar encuesta"
                                           onclick="return confirm('¿Eliminar la encuesta \'<?php echo htmlspecialchars(addslashes($row['title'])); ?>\'? Se borrarán TODAS sus preguntas y respuestas.');">
                                            <i class="fas fa-trash-alt me-1"></i>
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