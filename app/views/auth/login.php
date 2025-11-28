<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/login.css">
    <title>Inicio de sesión - Mindfulness</title>
</head>
<body>
    <div class="login-container">
        <h1>Mindfulness</h1>
        <p>Inicio de sesión</p>
        <hr>
        
        <?php if(isset($error) && !empty($error)){?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>
        <form action="index.php?action=login" method="POST">
            <label for="role">Tipo de usuario</label>
            <select name="role" id="role" required>
                <option value="">Seleccione...</option>
                <option value="student">Estudiante.</option>
                <option value="teacher">Docente.</option>
                <option value="admin">Administrador.</option>
            </select>

            <label for="username">Usuario</label>
            <input type="text" name="username" id="username" placeholder="Ingrese su usuario" required>
            <br><br>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" placeholder="Ingrese su contraseña" required>
            <br><br>

            <button type="submit">Ingresar</button>
        </form>

        <div class="footer">
            ¿No tienes cuenta de estudiante?
            <a href="index.php?action=studentForm">Regístrate aquí.</a>
        </div>
        <br>
        <div class="footer">
            ¿No tienes cuenta de maestro?
            <a href="index.php?action=teachingForm">Regístrate aquí.</a>
        </div>
    </div>
</body>
</html>
