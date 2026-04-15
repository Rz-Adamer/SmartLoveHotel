<?php 
require_once 'header.php';

//  <<<<<<<<<  LÍNEA CLAVE A AÑADIR/VERIFICAR  >>>>>>>>>
//  Reemplaza 'config.php' por el nombre real de tu archivo de conexión.
require_once 'config.php';

// Inicializar variables para el resumen
$reserva_exitosa = false;
$mensaje = "Ocurrió un error desconocido al procesar su reserva.";
$resumen_reserva = [];

// Verificar que los datos vienen por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. CAPTURAR Y SANEAR DATOS ---
    $id_habitacion = $_POST['id_habitacion'] ?? null;
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
    $capacidad = $_POST['capacidad'] ?? null;
    
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $telefono = htmlspecialchars($_POST['telefono'] ?? '');
    $dni = htmlspecialchars($_POST['dni'] ?? '');

    // Validación básica
    if (empty($id_habitacion) || empty($check_in) || empty($check_out) || empty($nombre) || empty($dni)) {
        $mensaje = "Error: Faltan datos esenciales para completar la reserva.";
    } else {
        try {
            // Iniciar una transacción para asegurar que ambos inserts se ejecuten correctamente
            $pdo->beginTransaction();

            // --- 2. GESTIONAR EL CLIENTE ---
            // Buscar si el cliente ya existe por DNI
            $stmt_cliente = $pdo->prepare("SELECT ID FROM Cliente WHERE DNI = ?");
            $stmt_cliente->execute([$dni]);
            $cliente = $stmt_cliente->fetch(PDO::FETCH_ASSOC);

            if ($cliente) {
                // Cliente existe, usar su ID
                $id_cliente = $cliente['ID'];
            } else {
                // Cliente no existe, insertarlo
                $stmt_insert_cliente = $pdo->prepare("INSERT INTO Cliente (Nombre, DNI, Telefono, Email) VALUES (?, ?, ?, ?)");
                $stmt_insert_cliente->execute([$nombre, $dni, $telefono, $email]);
                $id_cliente = $pdo->lastInsertId(); // Obtener el ID del cliente recién insertado
            }

            // --- 3. GESTIONAR LA RESERVA ---
            // Calcular días (simple, sin manejo de zonas horarias complejas)
            $fecha_entrada = new DateTime($check_in);
            $fecha_salida = new DateTime($check_out);
            $dias = $fecha_entrada->diff($fecha_salida)->days;
            $dias = max(1, $dias); // Mínimo 1 día

            // Obtener el precio de la habitación para calcular el total
            $stmt_precio = $pdo->prepare("SELECT precio_base FROM Habitacion WHERE ID = ?");
            $stmt_precio->execute([$id_habitacion]);
            $precio_habitacion = $stmt_precio->fetchColumn();

            $total_reserva = $precio_habitacion * $dias;

            // Insertar la reserva
            $stmt_insert_reserva = $pdo->prepare("INSERT INTO Reserva (ID_Cliente, ID_Habitacion, Fecha_Entrada, Fecha_Salida, Capacidad, Total, Estado) VALUES (?, ?, ?, ?, ?, ?, 'Confirmada')");
            $stmt_insert_reserva->execute([$id_cliente, $id_habitacion, $check_in, $check_out, $capacidad, $total_reserva]);
            $id_reserva = $pdo->lastInsertId();
            
            // --- 4. ACTUALIZAR EL ESTADO DE LA HABITACIÓN (Opcional, pero recomendado) ---
            // Esto es solo un ejemplo. En un sistema real, la habitación se marca como ocupada
            // solo para el rango de fechas, no permanentemente. Para simplificar, la marcamos como ocupada
            // si el check-in es hoy o antes.
            /*
            $stmt_update_habitacion = $pdo->prepare("UPDATE Habitacion SET Estado = 'Ocupada' WHERE ID = ?");
            $stmt_update_habitacion->execute([$id_habitacion]);
            */

            // Si todo fue bien, confirmar la transacción
            $pdo->commit();
            $reserva_exitosa = true;
            
            // Preparar resumen para mostrar al cliente
            $resumen_reserva = [
                'ID_Reserva' => $id_reserva,
                'Habitacion_ID' => $id_habitacion,
                'Habitacion_Tipo' => $habitacion['tipo'] ?? 'Desconocida', // Asumiendo que $habitacion se cargó en registro_cliente.php y lo pasaste como hidden
                'Check_in' => $check_in,
                'Check_out' => $check_out,
                'Dias' => $dias,
                'Total' => $total_reserva,
                'Nombre_Cliente' => $nombre,
            ];

            $mensaje = "¡Reserva N° **" . $id_reserva . "** confirmada con éxito!";

        } catch (PDOException $e) {
            $pdo->rollBack(); // Deshacer cambios si algo falló
            $mensaje = "Error de base de datos al guardar la reserva: " . $e->getMessage();
        }
    }
} else {
    $mensaje = "Acceso denegado. Use el formulario de registro para reservar.";
}
?>

<div class="container" style="max-width: 800px; margin: 50px auto;">
    
    <?php if ($reserva_exitosa): ?>
        
        <div class="card" style="border-top: 5px solid var(--primary-color);">
            <h2 style="color: var(--primary-color); text-align: center; margin-bottom: 25px;">✅ ¡Reserva Exitosa!</h2>
            <div class="alert" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb; border-left: 5px solid #155724;">
                <?php echo $mensaje; ?>
            </div>

            <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Detalles de su Viaje</h3>
            
            <table class="data-table" style="width: 100%; margin-top: 0;">
                <tr>
                    <th>Código de Reserva</th>
                    <td>#<?php echo htmlspecialchars($resumen_reserva['ID_Reserva']); ?></td>
                </tr>
                <tr>
                    <th>Habitación</th>
                    <td><?php echo htmlspecialchars($resumen_reserva['Habitacion_Tipo']); ?> (ID: <?php echo htmlspecialchars($resumen_reserva['Habitacion_ID']); ?>)</td>
                </tr>
                <tr>
                    <th>Check-in</th>
                    <td><?php echo date('d/m/Y', strtotime(htmlspecialchars($resumen_reserva['Check_in']))); ?></td>
                </tr>
                <tr>
                    <th>Check-out</th>
                    <td><?php echo date('d/m/Y', strtotime(htmlspecialchars($resumen_reserva['Check_out']))); ?></td>
                </tr>
                <tr>
                    <th>Noches</th>
                    <td><?php echo htmlspecialchars($resumen_reserva['Dias']); ?></td>
                </tr>
                <tr>
                    <th>Total Pagado</th>
                    <td class="room-price" style="font-size: 1.5em;">S/ <?php echo number_format($resumen_reserva['Total'], 2); ?></td>
                </tr>
            </table>

            <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Información del Cliente</h3>
            <p>A nombre de: **<?php echo htmlspecialchars($resumen_reserva['Nombre_Cliente']); ?>**</p>
            <p>Recibirá una confirmación en su correo electrónico.</p>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
            </div>

        </div>

    <?php else: ?>
        <div class="alert alert-danger">
            <h2 style="color: var(--danger-color); margin-top: 0;">❌ Error al Procesar la Reserva</h2>
            <p><?php echo $mensaje; ?></p>
            <div style="text-align: center; margin-top: 20px;">
                <a href="javascript:history.back()" class="btn btn-danger">Volver e Intentar</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>