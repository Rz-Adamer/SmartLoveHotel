<?php 
require_once 'header.php'; // Incluye config.php e inicia sesión

// ----------------------------------------------------
// VERIFICACIÓN DE ACCESO (RF7, RF13)
// ----------------------------------------------------
if ($_SESSION['rol'] !== 'Admin' && $_SESSION['rol'] !== 'Recepcion') {
    header("Location: login.php");
    exit;
}

$rol = $_SESSION['rol'];
$error = '';
$mensaje_exito = $_GET['exito'] ?? '';
$filtro_estado = $_GET['estado_filtro'] ?? '';
$filtro_tiempo = $_GET['tiempo_filtro'] ?? '';

// ----------------------------------------------------
// Lógica de ACCIONES: Check-in, Check-out, Notas (RF10, RF11, RF12)
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reserva = $_POST['id_reserva'] ?? null;
    
    if (isset($_POST['check_in'])) { // RF10
        try {
            $stmt_reserva = $pdo->prepare("UPDATE Reserva SET estado = 'Huesped en Hotel' WHERE ID = ?");
            $stmt_reserva->execute([$id_reserva]);
            $mensaje_exito = "Check-in realizado con éxito. El huésped ha ingresado (RF10).";
        } catch (PDOException $e) { $error = "Error Check-in: " . $e->getMessage(); }
    
    } elseif (isset($_POST['check_out'])) { // RF11
        $id_habitacion = $_POST['id_habitacion'] ?? null;
        try {
            $pdo->beginTransaction();
            $stmt_reserva = $pdo->prepare("UPDATE Reserva SET estado = 'Finalizada' WHERE ID = ?");
            $stmt_reserva->execute([$id_reserva]);
            $stmt_habitacion = $pdo->prepare("UPDATE Habitacion SET estado = 'Disponible' WHERE ID = ?");
            $stmt_habitacion->execute([$id_habitacion]);
            $pdo->commit();
            $mensaje_exito = "Check-out realizado con éxito. Habitación liberada (RF11).";
        } catch (PDOException $e) { $pdo->rollBack(); $error = "Error Check-out: " . $e->getMessage(); }
    
    } elseif (isset($_POST['guardar_nota'])) { // RF12
        $nota = trim($_POST['nota_texto']); 
        try {
            $stmt_update = $pdo->prepare("UPDATE Reserva SET notas_recepcion = ? WHERE ID = ?");
            $stmt_update->execute([$nota, $id_reserva]);
            $mensaje_exito = "Nota guardada con éxito (RF12).";
        } catch (PDOException $e) { $error = "Error Nota: " . $e->getMessage(); }
    
    } elseif (isset($_POST['registrar_walkin'])) { // RF9
        // Lógica de Walk-in (RF9)
        $hab_id = $_POST['habitacion_id_walkin']; $n = $_POST['nombre']; $a = $_POST['apellido']; 
        $e = $_POST['email']; $t = $_POST['telefono']; $cap = $_POST['capacidad_walkin'];
        
        try {
            $pdo->beginTransaction();
            $codigo = generarCodigoReserva();
            $precio = $pdo->query("SELECT precio_base FROM Habitacion WHERE ID = $hab_id")->fetchColumn();
            $total_reserva = $precio; // Simplificado a 1 noche para Walk-in rápido
            
            $sql = "INSERT INTO Reserva (codigo_reserva, habitacion_id, fecha_entrada, fecha_salida, representante_nombre, representante_apellido, representante_email, representante_telefono, capacidad_solicitada, total_reserva, estado, estado_pago) 
                    VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY), ?, ?, ?, ?, ?, ?, 'Huesped en Hotel', 'Pendiente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo, $hab_id, $n, $a, $e, $t, $cap, $total_reserva]);
            
            $stmt_hab = $pdo->prepare("UPDATE Habitacion SET estado = 'Ocupada' WHERE ID = ?");
            $stmt_hab->execute([$hab_id]);

            $pdo->commit();
            $mensaje_exito = "Walk-in registrado con éxito. Código: $codigo (RF9).";
        } catch (PDOException $e) { $pdo->rollBack(); $error = "Error Walk-in: " . $e->getMessage(); }
    }
    
    // Redirigir para mostrar el mensaje de éxito limpio
    if ($mensaje_exito) {
        header("Location: admin_panel.php?exito=" . urlencode($mensaje_exito));
        exit;
    }
}
// ----------------------------------------------------
// Consultas para Vistas
// ----------------------------------------------------

// 1. Listado de Reservas (RF8, RF15)
$sql = "SELECT R.*, H.tipo AS tipo_habitacion, H.ID AS id_habitacion 
        FROM Reserva R
        JOIN Habitacion H ON R.habitacion_id = H.ID
        WHERE 1=1 "; 
$parametros = [];

// Filtro por Rol (RF15: Admin ve todo; RF8: Recepción ve solo activas)
if ($rol !== 'Admin' && empty($filtro_estado)) {
    $sql .= " AND R.estado IN ('Confirmada', 'Pendiente', 'Huesped en Hotel')";
} elseif (!empty($filtro_estado)) {
    $sql .= " AND R.estado = ?";
    $parametros[] = $filtro_estado;
}
$sql .= " ORDER BY R.fecha_entrada DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);
    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al cargar reservas: " . $e->getMessage();
    $reservas = [];
}

function getIngresosTotales($list, $filtro){

    $fecha_actual = date('Y-m-d');

    $ingresoTotal = 0;
    foreach ($list as $reserva){
        switch($filtro){
            case 'Hoy':
                if($reserva['fecha_entrada'] == $fecha_actual){
                    $ingresoTotal += $reserva['total_reserva'];
                }
                break;
            case 'Semana':
                $interval1 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_entrada']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                $interval2 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_salida']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                if(abs($interval1) <= 7 or abs($interval2) <= 7){
                    $ingresoTotal += $reserva['total_reserva'];
                }
                break;
            case 'Mes':
                $interval1 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_entrada']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                $interval2 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_salida']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                if(abs($interval1) <= 30 or abs($interval2) <= 30){
                    $ingresoTotal += $reserva['total_reserva'];
                }
                break;
            case 'Anio':
                $interval1 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_entrada']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                $interval2 = date_diff(DateTimeImmutable::createFromFormat('Y-m-d',$reserva['fecha_salida']), DateTimeImmutable::createFromFormat('Y-m-d',$fecha_actual)) -> days;
                if(abs($interval1) <= 365 or abs($interval2) <= 365){
                    $ingresoTotal += $reserva['total_reserva'];
                }
                break;
            case 'Total':
                $ingresoTotal += $reserva['total_reserva'];
                break;
        }
    }
    return $ingresoTotal;
}

function getReservasTotales($list){
    $reservasTotal = 0;
    foreach ($list as $reserva){
        $reservasTotal ++;
    }
    return $reservasTotal;
}

function getHabitaciones($list){
    $habitaciones = 0;
    foreach ($list as $reserva){
        $habitaciones ++;
    }
    return $habitaciones;
}

// 2. Habitaciones para Walk-in (RF9)
$stmt_walkin = $pdo->query("SELECT ID, tipo, capacidad FROM Habitacion WHERE estado = 'Disponible'");
$habitaciones_disponibles_walkin = $stmt_walkin->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="margin-bottom: 10px;">⚙️ Panel Administrativo</h2>
<p style="color: var(--secondary-color); margin-bottom: 30px;">Rol: <span style="background-color: var(--primary-light); padding: 4px 12px; border-radius: 4px; font-weight: 600; color: var(--primary-color);"><?php echo htmlspecialchars($rol); ?></span></p>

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

<div class="container">
    <!-- ESTADÍSTICAS DASHBOARD -->
    <div class="admin-stats">
        <div class="stat-card">
            <h4>💰 Ingresos Totales</h4>
            <?php
            try {
                    $stmt = $pdo->prepare("SELECT * FROM `reserva`");
                    $stmt->execute();
                    $reservasTotal = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $ingresoTotal = getIngresosTotales($reservasTotal, "Total");
                    ?>
                        <div class="value">S/ <?php echo number_format($ingresoTotal, 2); ?></div>
                    <?php
            } catch (PDOException $e) { $error_reporte = "Error: " . $e->getMessage();}
            ?>
        </div>

        <div class="stat-card">
            <h4>📋 Reservas Totales</h4>
            <?php
                try {
                        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM `reserva`");
                        $stmt->execute();
                        $count = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                            <div class="value"><?php echo $count['total']; ?></div>
                        <?php
                } catch (PDOException $e) { $error_reporte = "Error: " . $e->getMessage();}
                ?>
        </div>

        <div class="stat-card">
            <h4>🏨 Disponibles</h4>
            <?php
                try {
                        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM `habitacion` WHERE `estado` = 'Disponible'");
                        $stmt->execute();
                        $count = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                            <div class="value"><?php echo $count['total']; ?></div>
                        <?php
                } catch (PDOException $e) { $error_reporte = "Error: " . $e->getMessage();}
            ?>
        </div>
    </div>

    <div class="grid-2" style="margin-top: 40px;">
        <!-- COLUMNA IZQUIERDA: RESERVAS -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;">
                        <i class="fas fa-list" style="margin-right: 10px; color: var(--primary-color);"></i>
                        Listado de Reservas (<?php echo $rol === 'Admin' ? 'Global - RF15' : 'Activas - RF8'; ?>)
                    </h3>
                </div>

                <div class="card-body">
                    <form method="GET" style="margin-bottom: 20px;">
                        <div class="form-group">
                            <label for="estado_filtro">
                                <i class="fas fa-filter" style="margin-right: 5px; color: var(--primary-color);"></i>
                                Filtrar por Estado:
                            </label>
                            <select id="estado_filtro" name="estado_filtro" onchange="this.form.submit()">
                                <option value="">-- Ver Todos <?php echo ($rol !== 'Admin' ? 'Activos' : ''); ?> --</option>
                                <option value="Confirmada" <?php echo $filtro_estado === 'Confirmada' ? 'selected' : ''; ?>>✅ Confirmada</option>
                                <option value="Pendiente" <?php echo $filtro_estado === 'Pendiente' ? 'selected' : ''; ?>>⏳ Pendiente</option>
                                <option value="Huesped en Hotel" <?php echo $filtro_estado === 'Huesped en Hotel' ? 'selected' : ''; ?>>🛏️ Huésped en Hotel</option>
                                <option value="Finalizada" <?php echo $filtro_estado === 'Finalizada' ? 'selected' : ''; ?>>✓ Finalizada</option>
                                <option value="Cancelada" <?php echo $filtro_estado === 'Cancelada' ? 'selected' : ''; ?>>❌ Cancelada</option>
                            </select>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Habitación</th>
                                    <th>Huésped</th>
                                    <th>Entrada / Salida</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reservas)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 30px;">
                                            <i class="fas fa-inbox" style="font-size: 2em; color: var(--primary-light); display: block; margin-bottom: 10px;"></i>
                                            No hay reservas que coincidan con los filtros.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reservas as $reserva): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($reserva['codigo_reserva']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($reserva['tipo_habitacion']) . ' <span style="background-color: var(--primary-light); padding: 2px 6px; border-radius: 3px;">#' . htmlspecialchars($reserva['habitacion_id']) . '</span>'; ?></td>
                                            <td><?php echo htmlspecialchars($reserva['representante_apellido']); ?></td>
                                            <td><?php echo getFecha($reserva['fecha_entrada']) . ' / ' . getFecha($reserva['fecha_salida']); ?></td>
                                            <td><strong>S/ <?php echo number_format($reserva['total_reserva'], 2); ?></strong></td>
                                            <td><span class="status-tag status-<?php echo str_replace(' ', '-', $reserva['estado']); ?>"><?php echo htmlspecialchars($reserva['estado']); ?></span></td>
                                            <td>
                                                <div class="table-action-buttons">
                                                    <?php if ($reserva['estado'] === 'Confirmada' || $reserva['estado'] === 'Pendiente'): ?>
                                                        <form method="POST" style="display:inline;">
                                                            <input type="hidden" name="id_reserva" value="<?php echo $reserva['ID']; ?>">
                                                            <button type="submit" name="check_in" class="btn btn-success btn-sm" title="Registrar entrada del huésped (RF10)">
                                                                <i class="fas fa-sign-in-alt" style="margin-right: 4px;"></i>Check-in
                                                            </button> 
                                                        </form>
                                                    <?php elseif ($reserva['estado'] === 'Huesped en Hotel'): ?>
                                                        <form method="POST" style="display:inline;">
                                                            <input type="hidden" name="id_reserva" value="<?php echo $reserva['ID']; ?>">
                                                            <input type="hidden" name="id_habitacion" value="<?php echo $reserva['habitacion_id']; ?>">
                                                            <button type="submit" name="check_out" class="btn btn-danger btn-sm" title="Registrar salida del huésped (RF11)">
                                                                <i class="fas fa-sign-out-alt" style="margin-right: 4px;"></i>Check-out
                                                            </button> 
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: ACCIONES Y FORMULARIOS -->
        <div>
            <!-- REGISTRO WALK-IN -->
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;">
                        <i class="fas fa-person-booth" style="margin-right: 10px; color: var(--primary-color);"></i>
                        Registro Rápido Walk-in (RF9)
                    </h3>
                </div>

                <div class="card-body">
                    <?php if (empty($habitaciones_disponibles_walkin)): ?>
                        <div class="alert alert-danger" style="margin-bottom: 0;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                            No hay habitaciones disponibles para Walk-in.
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="form-group">
                                <label for="habitacion_id_walkin">
                                    <i class="fas fa-door-open" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    Habitación Disponible
                                </label>
                                <select id="habitacion_id_walkin" name="habitacion_id_walkin" required>
                                    <?php foreach ($habitaciones_disponibles_walkin as $hab): ?>
                                        <option value="<?php echo $hab['ID']; ?>"><?php echo $hab['tipo'] . ' #' . $hab['ID'] . ' (Cap: ' . $hab['capacidad'] . ')'; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <input type="hidden" name="capacidad_walkin" value="1">
                            
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" id="nombre" name="nombre" placeholder="Ingrese el nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="apellido">Apellido</label>
                                <input type="text" id="apellido" name="apellido" placeholder="Ingrese el apellido" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" placeholder="999-123-456" required>
                            </div>
                            
                            <button type="submit" name="registrar_walkin" class="btn btn-primary btn-block">
                                <i class="fas fa-plus" style="margin-right: 8px;"></i>
                                Registrar Walk-in
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- NOTAS DE RECEPCIÓN -->
            <div class="card" style="margin-top: 20px;">
                <div class="card-header">
                    <h3 style="margin: 0;">
                        <i class="fas fa-sticky-note" style="margin-right: 10px; color: var(--primary-color);"></i>
                        Notas de Recepción (RF12)
                    </h3>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="reserva_nota">Buscar Reserva por Código</label>
                            <input type="text" id="reserva_nota" name="codigo_reserva_nota" placeholder="Ej: SL1234" style="margin-bottom: 10px;">
                        </div>

                        <div class="form-group">
                            <label for="nota_texto">Nota (RF12)</label>
                            <textarea id="nota_texto" name="nota_texto" placeholder="Escriba cualquier nota importante sobre esta reserva..." style="min-height: 100px;"></textarea>
                        </div>

                        <input type="hidden" name="id_reserva" value="">
                        <button type="submit" name="guardar_nota" class="btn btn-primary btn-block">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>
                            Guardar Nota
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- REPORTES (Solo para Admin) -->
    <?php if ($rol === 'Admin'): ?>
        <div class="card" style="margin-top: 40px;">
            <div class="card-header">
                <h3 style="margin: 0;">
                    <i class="fas fa-chart-bar" style="margin-right: 10px; color: var(--primary-color);"></i>
                    Generación de Reportes (RF16)
                </h3>
            </div>

            <div class="card-body">
                <form method="GET">
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha Inicio</label>
                            <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha_fin">Fecha Fin</label>
                            <input type="date" id="fecha_fin" name="fecha_fin" required>
                        </div>
                    </div>
                    <button type="submit" name="generar_reporte" value="1" class="btn btn-primary">
                        <i class="fas fa-download" style="margin-right: 8px;"></i>
                        Generar Reporte (RF16)
                    </button>
                </form>
                
                <?php 
                // Lógica de Reportes (RF16)
                if (isset($_GET['generar_reporte'])):
                    $inicio = $_GET['fecha_inicio'] ?? '';
                    $fin = $_GET['fecha_fin'] ?? '';

                    $fecha_inicio = date("Y-m-d", strtotime($inicio));
                    $fecha_fin = date("Y-m-d", strtotime($fin));

                    try {
                        $stmt = $pdo->prepare("
                            SELECT SUM(total_reserva) AS ingresos_totales, COUNT(ID) AS num_reservas
                            FROM Reserva 
                            WHERE fecha_entrada >= ? AND fecha_salida <= ? 
                            AND estado = 'Finalizada'
                        ");
                        $stmt->execute([$fecha_inicio, $fecha_fin]);
                        $resultados = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($resultados['num_reservas'] > 0): 
                            $ocupacion = number_format(($resultados['num_reservas'] / 21) * 100, 2); // 21 habitaciones total
                        ?>
                            <div class="alert alert-success" style="margin-top: 20px;">
                                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                                <strong>Reporte Exitoso (RF16)</strong><br>
                                <strong>Ingresos Totales:</strong> S/ <?php echo number_format($resultados['ingresos_totales'], 2); ?><br>
                                <strong>Reservas Finalizadas:</strong> <?php echo $resultados['num_reservas']; ?><br>
                                <strong>Ocupación Simulada:</strong> <?php echo $ocupacion; ?>%
                            </div>
                        <?php else: 
                        ?>
                            <div class="alert alert-warning" style="margin-top: 20px;">
                                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                                Sin datos. No se encontraron datos para el rango seleccionado (RF16).
                            </div>
                        <?php endif;
                    } catch (PDOException $e) { $error_reporte = "Error Reporte: " . $e->getMessage(); }
                endif;
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>