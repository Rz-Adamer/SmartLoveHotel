<?php
require_once 'config.php';

// Lógica de generación de código (RF4) y manejo de datos temporales
$temp_data = $_SESSION['reserva_temp'] ?? null;
$action = $_GET['action'] ?? null;
$error = '';
$reserva_final = null;

if (!$temp_data && $action !== 'details') {
    // Redirigir si no hay datos de reserva en sesión
    header('Location: index.php');
    exit;
}

// ----------------------------------------------------
// Lógica de PAGO y CONFIRMACIÓN (RF3, RF4)
// ----------------------------------------------------
if ($action === 'reserva' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo_pago = $_POST['metodo_pago'] ?? null;
    
    if (!$metodo_pago) {
        $error = "Debe seleccionar un método de pago.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Determinar estado de pago y reserva (RF3)
            $estado_pago = ($metodo_pago === 'online') ? 'Pagado' : 'Pendiente';
            $estado_reserva = ($estado_pago === 'Pagado') ? 'Confirmada' : 'Pendiente';

            // 2. Generar Código Único (RF4 / RF5)
            $codigo_reserva = generarCodigoReserva();
            
            // 3. Insertar Reserva en la DB
            $sql = "INSERT INTO Reserva (codigo_reserva, habitacion_id, fecha_entrada, fecha_salida, representante_nombre, representante_apellido, representante_email, representante_telefono, capacidad_solicitada, total_reserva, estado, estado_pago) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $codigo_reserva, $temp_data['habitacion_id'], $temp_data['check_in'], $temp_data['check_out'], 
                $temp_data['nombre'], $temp_data['apellido'], $temp_data['email'], $temp_data['telefono'], 
                $temp_data['capacidad_solicitada'], $temp_data['total_reserva'], $estado_reserva, $estado_pago
            ]);

            $id_reserva_creada = $pdo->lastInsertId();

            // 4. Actualizar habitación a Ocupada si el pago es Online o se marca como ocupada. (Para simulación)
            // (Esta es una simplificación, en realidad la habitación solo se marca ocupada en el Check-in)

            $pdo->commit();
            
            // Almacenar el código para la vista de confirmación
            $_SESSION['reserva_codigo_confirmada'] = $codigo_reserva;
            
            // 5. Redirigir a la vista de confirmación (Punto 3 - Mensaje de éxito)
            header('Location: pago_confirmacion.php?action=confirmado');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Error al procesar la reserva: " . $e->getMessage();
        }
    }
}

    
require_once 'header.php';

// ----------------------------------------------------
// Vistas
// ----------------------------------------------------
if ($action === 'confirmado'): 
    $codigo = $_SESSION['reserva_codigo_confirmada'] ?? 'N/A';
    unset($_SESSION['reserva_temp']); // Limpiar datos temporales
?>
    <div class="card" style="text-align:center; padding: 50px; background-color: #d4edda; border: 1px solid #c3e6cb;">
        <h2>✅ ¡Reservado! Se ha reservado correctamente la habitación (Punto 3)</h2>
        <p style="font-size: 1.1em;">Su reserva ha sido procesada y confirmada.</p>
        <p style="font-size: 1.5em; font-weight: bold; color: var(--primary-color);">Código de Reserva: <?php echo htmlspecialchars($codigo); ?></p>
        
        <p>El sistema puede enviar el comprobante y el servicio de email (simulación de envío).</p>
        
        <a href="gestion_reserva.php?codigo=<?php echo htmlspecialchars($codigo); ?>" class="btn btn-primary" style="margin-top: 20px;">Ver Detalles de la Reserva</a>
    </div>

<?php elseif ($action === 'reserva'): 
    // Muestra el formulario de pago
?>
    <h2>Selección de Módulo de Pago (RF3)</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

    <div style="display:flex; gap: 30px;">
        <div style="flex: 1;">
            <div class="card" style="background-color: #f1f1f1;">
                <h3>Resumen Final</h3>
                <p>Total a Pagar: **S/ <?php echo number_format($temp_data['total_reserva'], 2); ?>**</p>
                <p>Huésped: **<?php echo htmlspecialchars($temp_data['nombre'] . ' ' . $temp_data['apellido']); ?>**</p>
            </div>

            <form method="POST" class="card" style="margin-top: 20px;">
                <h3>Módulo de Pago</h3>
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="radio" name="metodo_pago" value="online" required>
                        <span style="margin-left: 10px;">💳 Pago Online (Tarjeta) - **Estado: Pagado**</span>
                    </label>
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="radio" name="metodo_pago" value="hotel" required>
                        <span style="margin-left: 10px;">🏨 Pagar en el Hotel - **Estado: Pendiente**</span></br>
                        <span style="margin-left: 10px; color: red">(Tendras 48 horas para confirmar tu reserva)</span>
                    </label>
                </div>
                
                <p style="margin-top: 20px; font-weight: bold;">Mensaje: Procesando pago (Simulación)</p>
                
                <div style="display: flex; justify-content: space-between; margin-top: 15px;">
                    <a href="registro_cliente.php?id_habitacion=<?php echo $temp_data['habitacion_id']; ?>&check_in=<?php echo $temp_data['check_in']; ?>&check_out=<?php echo $temp_data['check_out']; ?>&capacidad_solicitada=<?php echo $temp_data['capacidad_solicitada']; ?>" class="btn btn-secondary">Cancelar (Volver al Formulario)</a>
                    <button type="submit" class="btn btn-primary" name="finalizar_pago">Pagar y Confirmar (Punto 3)</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>