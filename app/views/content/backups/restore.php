<?php
$status = $_GET['status'] ?? null;
$alertMessage = '';
$alertType = '';

if ($status === 'success_restore') {
    $alertType = 'success';
    $alertMessage = '¡Base de datos restaurada correctamente!';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restauraciónde la base de datos.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4 fw-bold"><i class="fas fa-database me-2"></i>Restauración de la base de datos.</h2>
        
        <?php if($alertMessage){ ?>
            <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($alertMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-light py-3"><h5 class="mb-0">Restaurar Base de Datos</h5></div>
                    <div class="card-body p-5">
                        <i class="fas fa-upload fa-2x text-danger mb-3 d-block text-center"></i>
                        <p class="text-muted text-center small mb-4">
                            ⚠️ Cuidado: Esto borrará los datos actuales y los reemplazará con el archivo que subas.
                        </p>
                        
                        <form action="index.php?action=backup_import" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Selecciona archivo (.sql o .zip)</label>
                                <input type="file" name="backup_file" class="form-control" required accept=".sql,.zip">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('ESTA ACCIÓN ES IRREVERSIBLE. ¿Estás seguro de que quieres restaurar la base de datos?');">
                                    <i class="fas fa-trash-restore me-2"></i> Restaurar ahora.
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
             <a href="index.php?action=dashboardAdmin" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Regresar al menú
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>