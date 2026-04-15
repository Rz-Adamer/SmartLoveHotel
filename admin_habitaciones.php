<?php 
require_once 'header.php';

// ----------------------------------------------------
// VERIFICACIÓN DE ACCESO (RF14 - SOLO ADMIN)
// ----------------------------------------------------
if ($_SESSION['rol'] !== 'Admin') {
    header("Location: admin_panel.php");
    exit;
}

$error = '';
$mensaje_exito = $_GET['exito'] ?? '';

// ----------------------------------------------------
// Lógica de Modificación (RF14)
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_habitacion'])) {
    $id = $_POST['id_habitacion'];
    $nuevo_precio = floatval($_POST['precio_base']);
    $nuevo_estado = $_POST['estado'];
    
    if ($nuevo_precio <= 0) {
        $error = "El precio debe ser un valor positivo.";
    } else {
        try {
            // Actualización en la tabla Habitacion (RF14)
            $stmt_update = $pdo->prepare("
                UPDATE Habitacion 
                SET precio_base = ?, estado = ? 
                WHERE ID = ?
            ");
            $stmt_update->execute([$nuevo_precio, $nuevo_estado, $id]);
            $mensaje_exito = "Habitación ID $id actualizada con éxito (RF14).";
            
            // Redirección para limpiar el POST y mostrar el mensaje
            header("Location: admin_habitaciones.php?exito=" . urlencode($mensaje_exito));
            exit;
            
        } catch (PDOException $e) {
            $error = "Error al actualizar: " . $e->getMessage();
        }
    }
}

// ----------------------------------------------------
// Listado de Habitaciones para Edición
// ----------------------------------------------------
try {
    $stmt = $pdo->query("SELECT * FROM Habitacion ORDER BY ID ASC");
    $habitaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al cargar las habitaciones: " . $e->getMessage();
    $habitaciones = [];
}
?>

<div class="container">
    <h2>🏨 Administración de Habitaciones (RF14)</h2>
    <p style="color: var(--secondary-color); margin-bottom: 30px;">
        Gestiona los precios y estados de las 21 habitaciones del hotel.
    </p>

    <?php if ($mensaje_exito): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
            <?php echo htmlspecialchars($mensaje_exito); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 15%;">Tipo</th>
                    <th style="width: 10%;">Capacidad</th>
                    <th style="width: 12%;">Precio Actual</th>
                    <th style="width: 12%;">Nuevo Precio</th>
                    <th style="width: 12%;">Estado Actual</th>
                    <th style="width: 12%;">Nuevo Estado</th>
                    <th style="width: 19%;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($habitaciones)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px;">
                            <i class="fas fa-inbox" style="font-size: 2em; color: var(--primary-light); display: block; margin-bottom: 10px;"></i>
                            No hay habitaciones registradas.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($habitaciones as $h): ?>
                        <tr>
                            <form method="POST" style="display: contents;">
                                <input type="hidden" name="id_habitacion" value="<?php echo $h['ID']; ?>">
                                
                                <td style="font-weight: 600;">
                                    <span style="background-color: var(--primary-light); padding: 4px 8px; border-radius: 4px; color: var(--primary-color);">
                                        #<?php echo $h['ID']; ?>
                                    </span>
                                </td>
                                
                                <td>
                                    <strong><?php echo htmlspecialchars($h['tipo']); ?></strong>
                                </td>
                                
                                <td style="text-align: center;">
                                    <i class="fas fa-users" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    <?php echo $h['capacidad']; ?> personas
                                </td>
                                
                                <td>
                                    <span style="background-color: var(--bg-light); padding: 6px 10px; border-radius: 4px; display: inline-block;">
                                        S/ <?php echo number_format($h['precio_base'], 2); ?>
                                    </span>
                                </td>
                                
                                <td>
                                    <input type="number" name="precio_base" value="<?php echo $h['precio_base']; ?>" step="0.01" min="1" required style="width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                                </td>
                                
                                <td style="text-align: center;">
                                    <span class="status-tag status-<?php echo $h['estado']; ?>">
                                        <?php echo htmlspecialchars($h['estado']); ?>
                                    </span>
                                </td>
                                
                                <td>
                                    <select name="estado" required style="width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                                        <option value="Disponible" <?php echo ($h['estado'] === 'Disponible') ? 'selected' : ''; ?>>✅ Disponible</option>
                                        <option value="Ocupada" <?php echo ($h['estado'] === 'Ocupada') ? 'selected' : ''; ?>>🛏️ Ocupada</option>
                                        <option value="Mantenimiento" <?php echo ($h['estado'] === 'Mantenimiento') ? 'selected' : ''; ?>>🔧 Mantenimiento</option>
                                    </select>
                                </td>
                                
                                <td>
                                    <button type="submit" name="actualizar_habitacion" class="btn btn-primary btn-sm" style="width: 100%;">
                                        <i class="fas fa-save" style="margin-right: 5px;"></i>
                                        Guardar
                                    </button>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="alert alert-info" style="margin-top: 30px;">
        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
        <strong>Instrucciones:</strong> Modifica los precios y estados según sea necesario. Haz clic en "Guardar" para aplicar los cambios (RF14).
    </div>
</div>

<?php require_once 'footer.php'; ?>