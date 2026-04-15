<?php
require_once 'header.php';

$reserva = null;
$error = '';
$mensaje_exito = '';

// Si viene de la confirmación, usar el código de la URL
$codigo_busqueda = $_GET['codigo'] ?? null;
$apellido_busqueda = $_POST['apellido_busqueda'] ?? '';

// ----------------------------------------------------
// Lógica de BÚSQUEDA
// ----------------------------------------------------
if (isset($_POST['buscar_reserva']) || $codigo_busqueda) {
    if (!$codigo_busqueda) {
        $codigo_busqueda = $_POST['codigo_busqueda'] ?? '';
    }

    if (empty($codigo_busqueda)) {
        $error = "Debe ingresar el Código de Reserva para buscar.";
    } else {
        try {
            // Búsqueda segura (RF5 / RNF-6.1)
            $stmt = $pdo->prepare("
                SELECT R.*, H.tipo, H.precio_base 
                FROM Reserva R
                JOIN Habitacion H ON R.habitacion_id = H.ID
                WHERE R.codigo_reserva = ? AND R.estado != 'Cancelada' AND R.estado != 'Finalizada' 
            ");
            $stmt->execute([$codigo_busqueda]);
            $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$reserva) {
                $error = "Reserva no encontrada, código incorrecto, o la reserva ya fue cancelada/finalizada.";
            }

        } catch (PDOException $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    }
}

// ----------------------------------------------------
// Lógica de ACCIONES (Cancelar/Pagar) (RF5, Punto 3)
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_reserva'])) {
    $id_reserva = $_POST['id_reserva'];
    
    try {
        if (isset($_POST['cancelar_reserva'])) {
            // Cancelar Reserva (RF5 / Punto 3)
            $stmt_update = $pdo->prepare("
                UPDATE Reserva SET estado = 'Cancelada' WHERE ID = ?
            ");
            $stmt_update->execute([$id_reserva]);
            $mensaje_exito = "¡Reserva cancelada con éxito! La habitación ha sido liberada.";
        } 
        
        // Redireccionar para evitar reenvío del formulario
        header("Location: gestion_reserva.php?exito=" . urlencode($mensaje_exito));
        exit;

    } catch (PDOException $e) {
        $error = "Error al procesar la acción: " . $e->getMessage();
    }
}
?>

<div class="container">
    <h2>📋 Mis Reservas (Punto 3)</h2>

    <div class="search-box">
        <h3 style="margin-top: 0;">
            <i class="fas fa-search" style="margin-right: 8px; color: var(--primary-color);"></i>
            Buscar Reserva
        </h3>
        <form method="POST" class="search-form">
            <div>
                <label for="codigo_busqueda">Código de Reserva</label>
                <input type="text" id="codigo_busqueda" name="codigo_busqueda" required value="<?php echo htmlspecialchars($codigo_busqueda ?? ''); ?>" placeholder="Ej: SL1234">
            </div>
            <button type="submit" name="buscar_reserva" class="btn btn-primary">
                <i class="fas fa-search" style="margin-right: 5px;"></i>
                Buscar
            </button>
        </form>
    </div>

    <?php 
    // Mostrar mensajes de éxito/error después de la redirección
    if (isset($_GET['exito'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
            <?php echo htmlspecialchars($_GET['exito']); ?>
        </div>
    <?php endif; 

    if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($reserva): ?>
        <div style="margin-top: 40px;">
            <h3 style="margin-bottom: 25px;">
                <i class="fas fa-ticket-alt" style="margin-right: 10px; color: var(--primary-color);"></i>
                Reserva: <span style="color: var(--accent-color);"><?php echo htmlspecialchars($reserva['codigo_reserva']); ?></span>
            </h3>

            <div class="card">
                <div class="card-body">
                    <div class="grid-2">
                        <div>
                            <h4 style="margin-top: 0;">Información del Huésped</h4>
                            <p>
                                <strong>Nombre:</strong> <?php echo htmlspecialchars($reserva['representante_nombre'] . ' ' . $reserva['representante_apellido']); ?>
                            </p>
                            <p>
                                <strong>Email:</strong> <?php echo htmlspecialchars($reserva['representante_email'] ?? 'No registrado'); ?>
                            </p>
                            <p>
                                <strong>Teléfono:</strong> <?php echo htmlspecialchars($reserva['representante_telefono'] ?? 'No registrado'); ?>
                            </p>
                        </div>

                        <div>
                            <h4 style="margin-top: 0;">Detalles de la Estancia</h4>
                            <p>
                                <strong>Habitación:</strong> <?php echo htmlspecialchars($reserva['tipo']); ?> <span style="background-color: var(--primary-light); padding: 2px 8px; border-radius: 4px;">#<?php echo $reserva['habitacion_id']; ?></span>
                            </p>
                            <p>
                                <strong>Check-in:</strong> <?php echo date('d/m/Y', strtotime($reserva['fecha_entrada'])); ?>
                            </p>
                            <p>
                                <strong>Check-out:</strong> <?php echo date('d/m/Y', strtotime($reserva['fecha_salida'])); ?>
                            </p>
                        </div>
                    </div>

                    <hr style="margin: 25px 0;">

                    <div class="grid-2">
                        <div>
                            <p>
                                <strong>Total de la Reserva:</strong>
                                <span class="room-price">S/ <?php echo number_format($reserva['total_reserva'], 2); ?></span>
                            </p>
                        </div>
                        <div>
                            <p style="margin: 0;">
                                <strong>Estado de la Reserva:</strong><br>
                                <span class="status-tag status-<?php echo $reserva['estado']; ?>">
                                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                                    <?php echo htmlspecialchars($reserva['estado']); ?>
                                </span>
                            </p>
                        </div>
                    </div>

                    <p style="margin-top: 15px;">
                        <strong>Estado de Pago:</strong><br>
                        <span class="status-tag status-<?php echo ($reserva['estado_pago'] == 'Pagado' ? 'Confirmada' : 'Pendiente'); ?>">
                            <i class="fas fa-credit-card" style="margin-right: 5px;"></i>
                            <?php echo htmlspecialchars($reserva['estado_pago']); ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="action-group" style="margin-top: 30px;">
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id_reserva" value="<?php echo $reserva['ID']; ?>">
                    <input type="hidden" name="apellido_busqueda" value="<?php echo htmlspecialchars($reserva['representante_apellido']); ?>">
                    <input type="hidden" name="codigo_busqueda" value="<?php echo htmlspecialchars($reserva['codigo_reserva']); ?>">

                    <?php if ($reserva['estado'] !== 'Cancelada' && $reserva['estado'] !== 'Finalizada'): ?>
                        
                        <button type="submit" name="cancelar_reserva" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea CANCELAR esta reserva? Esta acción no se puede deshacer.');">
                            <i class="fas fa-ban" style="margin-right: 8px;"></i>
                            Cancelar Reserva
                        </button>

                        <?php if ($reserva['estado_pago'] === 'Pendiente'): ?>
                            <a href="pago_confirmacion.php?action=reserva_existente&id=<?php echo $reserva['ID']; ?>" class="btn btn-primary">
                                <i class="fas fa-credit-card" style="margin-right: 8px;"></i>
                                Pagar Ahora
                            </a>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <p style="color: var(--danger-color); font-weight: bold; margin-bottom: 0;">
                            <i class="fas fa-lock" style="margin-right: 8px;"></i>
                            Acciones no disponibles para reservas <?php echo htmlspecialchars($reserva['estado']); ?>.
                        </p>
                    <?php endif; ?>
                </form>
            </div>
        </div>

    <?php else: ?>
        <div style="text-align: center; padding: 60px 20px;">
            <p style="color: var(--secondary-color); font-size: 1.1em;">
                <i class="fas fa-search" style="font-size: 3em; color: var(--primary-light); margin-bottom: 20px; display: block;"></i>
                Ingresa el código de tu reserva para ver los detalles
            </p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>