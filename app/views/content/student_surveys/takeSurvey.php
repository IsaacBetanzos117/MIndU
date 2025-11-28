<?php
// Solo el estudiante la tomara.
// Variables que vienen del controlador
$survey = $survey ?? null;
$questions = $questions ?? [];
$all_choices = $all_choices ?? [];
$mensaje = $mensaje ?? null;
$alertType = '';
$status = $_GET['status'] ?? null;

if($status === 'error_duplicate' || $status === 'error_submit'){
    $alertType = 'danger';
    $mensaje = 'Error: Ya has respondido esta encuesta o hubo un problema al enviar tus respuestas.';
}elseif($status === 'not_found' || $status === 'no_id') {
    $alertType = 'danger';
    $mensaje = 'Error: La encuesta solicitada no se encontró o no es válida.';
}
$pageTitle = $survey ? htmlspecialchars($survey['title']) : 'Responder Encuesta';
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
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title><?php echo $pageTitle; ?></title>
    <style>
        .survey-options .form-check-inline{
            margin-right: 1.5rem; /* Más espacio para escalas 1-5 */
        }
        .survey-options .form-check {
            margin-bottom: 0.5rem; /* Espacio entre opciones de radio apiladas */
        }
    </style>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold mb-1"><?php echo htmlspecialchars($survey['title'] ?? 'Encuesta'); ?></h2>
            <p class="text-muted fs-5">
                <?php echo htmlspecialchars($survey['description'] ?? 'Por favor, responde las siguientes preguntas.'); ?>
            </p>
        </div>

        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
            <br>
            <a href="index.php?action=student_surveys" class="btn btn-sm btn-outline-danger mt-2">
                <i class="fas fa-arrow-left me-1"></i> Volver a la lista.
            </a>
        </div>
        <?php } ?>

        <?php if(!$mensaje && !empty($questions)){ ?>
        <form action="index.php?action=submitSurvey" method="POST">
            <input type="hidden" name="survey_id" value="<?php echo htmlspecialchars($survey['survey_id']); ?>">
            <?php foreach($questions as $index => $question){ ?>
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-light py-3">
                        <h5 class="mb-0 fw-medium">
                            Pregunta. <?php echo $index + 1; ?>
                        </h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <p class="lead fs-5 mb-3">
                            <?php echo htmlspecialchars($question['question_text']); ?>
                            <span class="text-danger">*</span>
                        </p>
                        <hr>
                        
                        <div class="survey-options">
                            <?php
                            $choices = $all_choices[$question['option_set_id']] ?? [];
                            $setType = $question['set_type'] ?? 'abierta';
                            if(strtolower($setType) === 'abierta'){
                            ?>
                                <textarea name="q[<?php echo $question['question_id']; ?>]" 
                                          class="form-control" 
                                          rows="3" 
                                          placeholder="Escribe tu respuesta aquí..."
                                          required></textarea>
                            <?php
                            }elseif(!empty($choices)){
                                $isScale = ($setType === 'escala');
                                foreach($choices as $choice){
                                    $choice_id_val = $choice['choice_value'] ?? $choice['choice_label'];
                                    $choice_id = 'choice_' . $question['question_id'] . '_' . htmlspecialchars($choice_id_val);
                                    $value_to_submit = ($setType == 'escala') 
                                                        ? htmlspecialchars($choice['choice_value']) 
                                                        : htmlspecialchars($choice['choice_label']);
                            ?>
                                    <div class="form-check <?php echo $isScale ? 'form-check-inline' : ''; ?>">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="q[<?php echo $question['question_id']; ?>]" 
                                               id="<?php echo $choice_id; ?>" 
                                               value="<?php echo $value_to_submit; ?>"  required>
                                        <label class="form-check-label" for="<?php echo $choice_id; ?>">
                                            <?php echo htmlspecialchars($choice['choice_label']); ?>
                                        </label>
                                    </div>
                            <?php
                                }
                            }else{
                            ?>
                                <p class="text-danger">Error: No se encontraron opciones de respuesta para esta pregunta.</p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <hr class="my-4">
            <div class="d-flex justify-content-between p-3 bg-light rounded shadow-sm">
                <a href="index.php?action=student_surveys" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times me-2"></i>
                    Cancelar.
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-check-circle me-2"></i>
                    Enviar respuestas.
                </button>
            </div>
        </form>
        <?php } ?>
    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>