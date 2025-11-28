<?php
// Variables del controlador
$survey = $survey ?? null;
$groupedResults = $groupedResults ?? [];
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
    <title>Resultados de la encuesta</title>
</head>
<body>
    <div class="container-lg py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="h4 fw-bold mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Resultados de la encuesta.
                </h2>
                <span class="text-muted">
                    "<?php echo htmlspecialchars($survey['title'] ?? 'N/A'); ?>"
                </span>
            </div>
        </div>

        <?php if(empty($groupedResults)){ ?>
            <div class="alert alert-info shadow-sm" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                Aún no hay respuestas para esta encuesta.
            </div>
        <?php }else{ ?>
            <?php $q_index = 1; ?>
            <?php foreach($groupedResults as $question){ ?>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light py-3">
                        <h5 class="mb-0 fw-bold">
                            Pregunta <?php echo $q_index++; ?>: <?php echo htmlspecialchars($question['text']); ?>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- PREGUNTA DE ESCALA (1-5) -->
                        <?php if(strtolower($question['type']) == 'escala'){ ?>
                            <h6 class="text-muted">Tipo: Escala.</h6>
                            <div class="display-4 fw-bold text-primary">
                                <?php echo number_format($question['average'], 1); ?>
                            </div>
                            <span class="fs-5 text-muted">Promedio de <?php echo count($question['answers']); ?> respuestas.</span>
                        <!-- PREGUNTA DE OPCIÓN MÚLTIPLE -->
                        <?php }elseif(strtolower($question['type']) == 'opcion'){ ?>
                            <h6 class="text-muted mb-3">Tipo: Opción múltiple.</h6>
                            <ul class="list-group">
                                <?php foreach($question['answers'] as $answer){ ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo htmlspecialchars($answer['text_value']); ?>
                                        <span class="badge bg-primary rounded-pill">
                                            <?php echo htmlspecialchars($answer['response_count']); ?> Votos
                                        </span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <!-- PREGUNTA ABIERTA -->
                        <?php }elseif(strtolower($question['type']) == 'abierta'){ ?>
                            <h6 class="text-muted mb-3">Tipo: Abierta. (<?php echo count($question['answers']); ?> respuestas)</h6>
                            <ul class="list-group list-group-flush">
                                <?php foreach($question['answers'] as $answer){ ?>
                                    <li class="list-group-item">
                                        "<?php echo htmlspecialchars($answer['text_value']); ?>"
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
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