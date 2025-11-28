<?php
// --- Variables del Controlador ---
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Insertar recursos.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-plus-circle me-2"></i>
            Insertar nuevo recurso
        </h2>

        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'danger' ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=resourceForm" method="POST">
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo de recurso <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="">-- Seleccione el recurso --</option>
                            <option value="Audio">Audio</option>
                            <option value="Video">Video</option>
                            <option value="pdf">PDF</option>
                            <option value="link">Link</option>
                            <option value="Imagen">Imagen</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Título del recurso <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="url" class="form-label">URL (enlace) <span class="text-danger">*</span></label>
                        <input type="text" name="url" id="url" class="form-control" placeholder="https://ejemplo.com/recurso.mp3" required>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=consultRecurces" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar a la lista.
                        </a>
                            
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar recurso.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>