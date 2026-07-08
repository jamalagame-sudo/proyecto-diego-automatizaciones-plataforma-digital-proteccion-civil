<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Protección Civil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-box">
        <h2>Protección Civil</h2>
        <?php echo $mensaje; ?>
        <form method="POST" action="index.php">
            <label>Cédula de Identidad</label>
            <input type="text" name="cedula" required>
            
            <label>Contraseña</label>
            <input type="password" name="password" required>
            
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>
