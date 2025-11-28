<?php
// Variables del controlador.
$current = $resourceData ?? [];
$mensaje = $mensaje ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/update.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Actualizar recurso.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-edit me-2"></i> Actualizar recurso.
        </h2>

        <?php if($mensaje){ ?>
            <div class="alert alert-danger shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=updateResource" method="POST">
                    <input type="hidden" name="resource_id" value="<?= htmlspecialchars($current['resource_id']) ?>">
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo de recurso</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="Video" <?= ($current['type'] == 'Video') ? 'selected' : '' ?>>Video</option>
                            <option value="Audio" <?= ($current['type'] == 'Audio') ? 'selected' : '' ?>>Audio</option>
                            <option value="pdf" <?= ($current['type'] == 'pdf') ? 'selected' : '' ?>>Documento PDF</option>
                            <option value="Imagen" <?= ($current['type'] == 'Imagen') ? 'selected' : '' ?>>Imagen</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Título</label>
                        <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($current['title']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="url" class="form-label">URL (enlace)</label>
                        <input type="text" name="url" id="url" class="form-control" value="<?= htmlspecialchars($current['url']) ?>" required>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=consultRecurces" class="btn btn-secondary">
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