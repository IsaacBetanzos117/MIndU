<?php
$activity = $activity ?? null;
$status = $_GET['status'] ?? null;
$alertMessage = '';
if ($status === 'error_save') {
    $alertMessage = 'Error: No se pudo guardar. Asegúrate de seleccionar una puntuación.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Calificar actividad.</title>

    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            font-size: 2.5rem;
        }
        .star-rating input[type="radio"] {
            display: none;
        }
        .star-rating label {
            color: #ddd;
            cursor: pointer;
            padding: 0 0.2em;
            transition: color 0.2s;
        }
        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc107;
        }
        #rating-label {
            height: 1.5rem;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <?php if($activity){ ?>
            <h2 class="h4 fw-bold mb-1">Calificar actividad</h2>
            <p class="text-muted mb-4"><?php echo htmlspecialchars($activity['activity_name']); ?></p>

            <?php if($alertMessage){ ?>
            <div class="alert alert-danger shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo htmlspecialchars($alertMessage); ?>
            </div>
            <?php } ?>
            <?php if(!empty($activity['resource_url'])): ?>
                <div class="alert alert-info shadow-sm mb-4">
                    <h5 class="alert-heading h6 fw-bold">Recurso de la Actividad</h5>
                    <p>Para completar esta actividad, revisa el siguiente recurso:</p>
                    <a href="<?php echo htmlspecialchars($activity['resource_url']); ?>" class="btn btn-info btn-sm" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>
                        Abrir: <?php echo htmlspecialchars($activity['resource_title'] ?? 'Recurso'); ?> (<?php echo htmlspecialchars($activity['resource_type']); ?>)
                    </a>
                </div>
            <?php endif; ?>
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="index.php?action=submit_activity_rating" method="POST"></form>
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="index.php?action=submit_activity_rating" method="POST">
                        <input type="hidden" name="student_activity_id" value="<?php echo htmlspecialchars($activity['student_activity_id']); ?>">

                        <div class="mb-3 text-center">
                            <label class="form-label">Calificación <span class="text-danger">*</span></label>
                            <div class="star-rating">
                                <input type="radio" id="star5" name="rating" value="5" required><label for="star5" title="5 - Muy útil"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star4" name="rating" value="4" required><label for="star4" title="4 - Útil"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star3" name="rating" value="3" required><label for="star3" title="3 - Neutral"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star2" name="rating" value="2" required><label for="star2" title="2 - Poco útil"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star1" name="rating" value="1" required><label for="star1" title="1 - Nada útil"><i class="fas fa-star"></i></label>
                            </div>
                            <div id="rating-label" class="form-text text-center fw-bold mt-2">&nbsp;</div>
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label">Comentarios (Opcional)</label>
                            <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="¿Qué te pareció la actividad?"></textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?action=list_student_activities" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar.
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-1"></i> Enviar calificación.
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php }else{ ?>
            <h2 class="h4 fw-bold mb-1">Error</h2>
            <div class="alert alert-danger shadow-sm" role="alert">No se pudo encontrar la actividad solicitada.</div>
        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/star-rating.js"></script>
    
</body>
</html>