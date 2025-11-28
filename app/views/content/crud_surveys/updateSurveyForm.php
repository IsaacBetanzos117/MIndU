<?php
// Variables del controlador
$surveyData = $surveyData ?? [];
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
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
    <title>Actualizar encuesta</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-pencil-alt me-2"></i>
            Actualizar encuesta.
        </h2>
        
        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'danger' ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=updateSurvey" method="POST">
                    <input type="hidden" name="survey_id_hidden" value="<?php echo htmlspecialchars($surveyData['survey_id'] ?? ''); ?>">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título de la encuesta <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" 
                               value="<?php echo htmlspecialchars($surveyData['title'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción breve</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?php echo htmlspecialchars($surveyData['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="closing_date" class="form-label">Fecha de cierre <span class="text-danger">*</span></label>
                            <?php
                            $closing_date = !empty($surveyData['closing_date']) ? date('Y-m-d', strtotime($surveyData['closing_date'])) : '';
                            ?>
                            <input type="date" name="closing_date" id="closing_date" class="form-control" 
                                   value="<?php echo $closing_date; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="state" id="state" class="form-select" required>
                                <option value="Activa" <?php echo (isset($surveyData['state']) && $surveyData['state'] == 'Activa') ? 'selected' : ''; ?>>
                                    Activa (Aceptando respuestas)
                                </option>
                                <option value="Cerrada" <?php echo (isset($surveyData['state']) && $surveyData['state'] == 'Cerrada') ? 'selected' : ''; ?>>
                                    Cerrada (No acepta respuestas)
                                </option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=view_surveys" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar a la lista
                        </a>
                        
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>