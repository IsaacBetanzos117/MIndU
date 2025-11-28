<?php
// Variables del controlador
$activity = $activity ?? null;
$comments = $comments ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css"> 
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Foro de actividad</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 900px;">
        <div class="mb-4">
            <h2 class="h4 fw-bold mb-1">
                <i class="fas fa-comments me-2"></i>
                Foro de la actividad.
            </h2>
            <p class="fs-5 text-muted">
                <?php echo htmlspecialchars($activity['activity_name'] ?? 'Actividad'); ?>
            </p>
            <p class="col-description">
                <?php echo htmlspecialchars($activity['description'] ?? 'Comentarios sobre esta actividad.'); ?>
            </p>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <form action="index.php?action=post_comment" method="POST">
                    <input type="hidden" name="activity_id" value="<?php echo htmlspecialchars($activity['mindfulness_activity_id']); ?>">
                    <div class="mb-3">
                        <label for="comment_text" class="form-label fw-medium">Escribe un comentario:</label>
                        <textarea class="form-control" id="comment_text" name="comment_text" rows="3" placeholder="Comparte tu experiencia o haz una pregunta..." required></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Publicar.
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <h5 class="h5 fw-bold mb-3">Comentarios recientes.</h5>
        
        <?php if(empty($comments)){ ?>
            <div class="card shadow-sm border-0">
                <div class="card-body text-center text-muted p-5">
                    <i class="fas fa-comment-dots fs-3 mb-2"></i>
                    <p class="mb-0">Aún no hay comentarios. ¡Sé el primero en publicar!</p>
                </div>
            </div>
        <?php }else{ ?>
            <?php foreach($comments as $comment){ ?>
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex mb-2">
                            <div class="flex-shrink-0">
                                <span class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <span class="fw-bold d-block"><?php echo htmlspecialchars($comment['author_name']); ?></span>
                                <small class="text-muted"><?php echo date('d/m/Y \a \l\a\s H:i', strtotime($comment['created_at'])); ?>h</small>
                            </div>
                        </div>
                        <p class="card-text mb-0">
                            <?php echo htmlspecialchars($comment['comment_text']); ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <div class="text-center mt-4">
             <a href="index.php?action=view_activities" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar a actividades.
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>