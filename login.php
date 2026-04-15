<?php 
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);
    
    try {
        // Autenticación (RF7)
        $stmt = $pdo->prepare("SELECT * FROM Usuario WHERE usuario = ? AND clave = ?");
        $stmt->execute([$usuario, $clave]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Autenticación exitosa. Almacenar datos en sesión
            $_SESSION['user_id'] = $user['ID'];
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol']; // Clave para la autorización (RF7, RF13)

            if ($user['rol'] === 'Admin' || $user['rol'] === 'Recepcion') {
                // Redirigir al panel administrativo (RF7)
                header("Location: admin_panel.php"); 
            } else {
                // Rol inesperado, redirigir al inicio por seguridad
                header("Location: index.php"); 
            }
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $error = "Error en el servidor: " . $e->getMessage();
    }
}

// Incluir header sin la navegación estándar del cliente
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staff - Hotel Smart Love</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/unified-design.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="form-container">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="margin: 0;">🔐 Acceso Staff</h2>
                <p style="color: var(--secondary-color); margin: 10px 0 0 0;">Recepcionista / Administrador</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" style="margin-top: 25px;">
                <div class="form-group">
                    <label for="usuario">
                        <i class="fas fa-user" style="margin-right: 8px; color: var(--primary-color);"></i>
                        Usuario
                    </label>
                    <input type="text" id="usuario" name="usuario" required placeholder="Ingrese su usuario">
                </div>

                <div class="form-group">
                    <label for="clave">
                        <i class="fas fa-lock" style="margin-right: 8px; color: var(--primary-color);"></i>
                        Contraseña
                    </label>
                    <input type="password" id="clave" name="clave" required placeholder="Ingrese su contraseña">
                </div>

                <button type="submit" name="login" class="btn btn-primary btn-block" style="margin-top: 20px;">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    Ingresar (RF7)
                </button>
            </form>

            <div class="form-divider" style="margin-top: 25px; margin-bottom: 15px;">
                <span>Información</span>
            </div>

            <p style="text-align: center; font-size: 0.9em; color: var(--secondary-color); margin-top: 20px;">
                <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                Si no tienes credenciales, contacta con administración.
            </p>
        </div>
    </div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>