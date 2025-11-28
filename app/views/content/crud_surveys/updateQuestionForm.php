<?php
// Variables del controlador.
$survey = $survey ?? null;
$questionData = $questionData ?? [];
$option_sets = $option_sets ?? [];
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
$alertIcon = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'fa-exclamation-triangle' : 'fa-check-circle';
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
    <link rel="stylesheet" href="public/css/update.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Actualizar pregunta.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">

        <h2 class="h4 fw-bold mb-1">
            <i class="fas fa-pencil-alt me-2"></i>
            Actualizar pregunta.
        </h2>
        <p class="text-muted mb-4">
            Para la encuesta: "<?php echo htmlspecialchars($survey['title'] ?? 'N/A'); ?>"
        </p>

        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertIcon; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=updateQuestion" method="POST">
                    <input type="hidden" name="survey_id" value="<?php echo htmlspecialchars($questionData['survey_id'] ?? $survey['survey_id']); ?>">
                    <input type="hidden" name="question_id" value="<?php echo htmlspecialchars($questionData['question_id'] ?? ''); ?>">
                    <div class="mb-3">
                        <label for="question_text" class="form-label">Texto de la pregunta <span class="text-danger">*</span></label>
                        <textarea name="question_text" id="question_text" class="form-control" rows="3" required><?php echo htmlspecialchars($questionData['question_text'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="option_set_id" class="form-label">Tipo de respuesta <span class="text-danger">*</span></label>
                        <select name="option_set_id" id="option_set_id" class="form-select" required>
                            <option value="">-- Seleccione un tipo de respuesta --</option>
                            <?php foreach($option_sets as $set){ ?>
                                <?php
                                // Se comprueba si este es el set actual de la pregunta
                                $isSelected = (isset($questionData['option_set_id']) && $questionData['option_set_id'] == $set['set_id']);
                                ?>
                                <option value="<?php echo htmlspecialchars($set['set_id']); ?>" <?php echo $isSelected ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($set['set_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=manageQuestions&survey_id=<?php echo htmlspecialchars($questionData['survey_id'] ?? $survey['survey_id']); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar a la lista.
                        </a>
                        
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar cambios.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>