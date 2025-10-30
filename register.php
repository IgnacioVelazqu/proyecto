<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h2>Crear usuario</h2>
    <form method="post" action="procesar_registro.php">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" required><br><br>

        <label for="clave">Contraseña:</label>
        <input type="password" name="clave" required><br><br>

        <button type="submit">Registrar</button>
    </form>
</body>
</html>
