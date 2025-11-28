<?php
// Es la página de gestión de preguntas
// Variables del controlador
$survey = $survey ?? null;
$questions = $questions ?? [];
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'survey_created'){
    $alertType = 'success';
    $alertMessage = '¡Encuesta creada con éxito! Ahora, añade las preguntas.';
}elseif($status === 'success_question'){
    $alertType = 'success';
    $alertMessage = '¡Pregunta guardada correctamente!';
}elseif($status === 'success_delete'){
    $alertType = 'success';
    $alertMessage = '¡Pregunta eliminada!';
}elseif($status === 'error_delete'){
    $alertType = 'danger';
    $alertMessage = 'Error al eliminar la pregunta.';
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
    <title>Gestionar preguntas.</title>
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
            <div>
                <h2 class="h4 fw-bold mb-0">Gestionar preguntas.</h2>
                <span class="text-muted">
                    Para la encuesta: "<?php echo htmlspecialchars($survey['title'] ?? 'N/A'); ?>"
                </span>
            </div>
            
            <a href="index.php?action=questionForm&survey_id=<?php echo $survey['survey_id']; ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>
                Crear nueva pregunta
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Texto de la Pregunta</th>
                                <th scope="col">Tipo de Respuesta</th>
                                <th scope="col" class="text-end text-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($questions)){ ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Esta encuesta aún no tiene preguntas. ¡Crea la primera!
                                    </td>
                                </tr>
                            <?php }else{
                                foreach($questions as $row){ ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($row['question_id']); ?></th>
                                    <td class="col-description"><?php echo htmlspecialchars($row['question_text']); ?></td>
                                    
                                    <td>
                                        <!-- Mostramos el tipo de respuesta (Escala, Opcion, Abierta) -->
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill">
                                            <?php echo htmlspecialchars($row['option_set_name']); // 'option_set_name' viene del JOIN en el Modelo ?>
                                        </span>
                                    </td>

                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=updateQuestion&survey_id=<?php echo $row['survey_id']; ?>&question_id=<?php echo $row['question_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary mx-1" title="Editar pregunta">
                                            <i class="fas fa-pencil-alt me-1"></i> Editar
                                        </a>
                                        
                                        <a href="index.php?action=deleteQuestion&survey_id=<?php echo $row['survey_id']; ?>&question_id=<?php echo $row['question_id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" title="Eliminar pregunta"
                                           onclick="return confirm('¿Eliminar esta pregunta? (Las respuestas de los alumnos se conservarán pero no estarán asociadas a esta pregunta)');">
                                            <i class="fas fa-trash-alt me-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
             <a href="index.php?action=view_surveys" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar a la lista de encuestas.
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>