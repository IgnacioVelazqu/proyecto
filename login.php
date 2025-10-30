ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $plain = $_POST['password'];

    // Consulta segura por email (no incluimos la contraseña en el WHERE)
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();

        // Detectar la columna de contraseña que exista en la fila
        $stored = $user['password'] ?? $user['contrasena'] ?? null;

        if ($stored === null) {
            // No hay columna reconocible de contraseña
            echo "<script>alert('Error: columna de contraseña no encontrada en la tabla usuarios. Verifica el esquema.'); window.location='login.php';</script>";
            exit;
        }

        // Verificar: acepta password_hash o md5 (compatibilidad)
        $ok = false;
        if (password_verify($plain, $stored)) {
            $ok = true;
        } elseif (md5($plain) === $stored) {
            $ok = true;
        }

        if ($ok) {
            $_SESSION['id_usuario'] = $user['id_usuario'] ?? $user['id'] ?? null;
            $_SESSION['rol'] = $user['rol'] ?? 'user';
            $_SESSION['usuario'] = $user['email'] ?? $user['usuario'] ?? '';

            if ($_SESSION['rol'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="">
        <label>Email:</label>
        <input type="email" name="email" required><br><br>
        <label>Contraseña:</label>
        <input type="password" name="password" required><br><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>