<?php 
session_start();
require_once 'config.php'; // Conexión a DB

// --- 1. CAPTURA DE DATOS Y DETERMINACIÓN DEL PASO ---
$id_habitacion = $_REQUEST['id_habitacion'] ?? null;
$check_in = $_REQUEST['check_in'] ?? null;
$check_out = $_REQUEST['check_out'] ?? null;
$capacidad_solicitada = $_REQUEST['capacidad'] ?? null;

$habitacion = null;
$error = '';
$paso = 1; // 1: Consulta de Fechas, 2: Registro de Cliente

// --- LÓGICA DE PROCESAMIENTO DEL FORMULARIO DEL PASO 2 (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_habitacion'])) {
    // ... (El código de procesamiento POST se mantiene igual, ya que solo redirige)
    
    // 1. Recoger datos del cliente
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $apellido = htmlspecialchars($_POST['apellido'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $telefono = htmlspecialchars($_POST['telefono'] ?? '');
    $dni = htmlspecialchars($_POST['dni'] ?? '');

    // Recoger datos de reserva (que vienen de hidden fields)
    $id_habitacion = $_POST['id_habitacion'] ?? null;
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
    $capacidad_solicitada = $_POST['capacidad'] ?? null;
    
    // 2. Cargar datos de la habitación para calcular el total
    if ($id_habitacion) {
         try {
            $stmt = $pdo->prepare("SELECT * FROM Habitacion WHERE ID = ?");
            $stmt->execute([$id_habitacion]);
            $habitacion = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = "Error al cargar la habitación para el cálculo de costos.";
        }
    }
    
    // 3. Si todo es válido, calcular total y guardar en sesión
    if ($habitacion && $nombre && $apellido && $email && $dni) {
        // Calcular días y total
        $fecha_entrada = new DateTime($check_in);
        $fecha_salida = new DateTime($check_out);
        $dias = $fecha_entrada->diff($fecha_salida)->days;
        $dias = max(1, $dias);
        $total_reserva = $habitacion['precio_base'] * $dias;

        // Guardar datos temporalmente en sesión para el siguiente paso (Pago)
        $_SESSION['reserva_temp'] = [
            'habitacion_id' => $id_habitacion,
            'habitacion_tipo' => $habitacion['tipo'],
            'check_in' => $check_in,
            'check_out' => $check_out,
            'capacidad_solicitada' => $capacidad_solicitada,
            'total_reserva' => $total_reserva,
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => $email,
            'telefono' => $telefono,
            'dni' => $dni,
            'dias' => $dias 
        ];

        // Redirigir al módulo de pago
        header('Location: pago_confirmacion.php?action=reserva');
        exit;
    } else {
         $error = "Faltan datos del cliente o de la reserva para continuar.";
         $paso = 2; 
    }
}
// --- FIN LÓGICA DE PROCESAMIENTO DEL FORMULARIO DEL PASO 2 ---


// --- Lógica para mostrar Paso 2 (después de GET de Paso 1) ---
if ($id_habitacion && $check_in && $check_out && $capacidad_solicitada && $_SERVER["REQUEST_METHOD"] !== "POST") {
    
    // === V E R I F I C A C I Ó N   D E   D I S P O N I B I L I D A D ===
    try {
        // La condición de conflicto es: 
        // (Fecha_Entrada de reserva < Check_out solicitado) 
        // AND (Fecha_Salida de reserva > Check_in solicitado)
        $sql_check = "SELECT COUNT(*) FROM Reserva 
                      WHERE Habitacion_ID = :id_habitacion 
                        AND Estado IN ('Confirmada', 'Pendiente')
                        AND Fecha_Entrada < :check_out 
                        AND Fecha_Salida > :check_in";

        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([
            ':id_habitacion' => $id_habitacion,
            ':check_out' => $check_out,
            ':check_in' => $check_in
        ]);
        
        $conflict_count = $stmt_check->fetchColumn();

        if ($conflict_count > 0) {
            $error = "❌ **LO SENTIMOS:** La habitación ya está reservada para estas fechas. Por favor, selecciona otro rango de fechas o revisa el listado de habitaciones.";
            $paso = 1; // Forzar a quedarse en el Paso 1 (Formulario de Fechas)
        } else {
            // Si no hay conflicto, avanzamos al Paso 2
            $paso = 2;
        }
    } catch (PDOException $e) {
        $error = "Error al verificar la disponibilidad en la base de datos.";
        $paso = 0;
    }
    // ===================================================================
}

// Intentar cargar los datos de la habitación si tenemos el ID (necesario en ambos pasos)
if ($id_habitacion && !$habitacion) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM Habitacion WHERE ID = ?");
        $stmt->execute([$id_habitacion]);
        $habitacion = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$habitacion) {
            $error = "La habitación solicitada no fue encontrada.";
            $id_habitacion = null; 
            $paso = 0;
        }
    } catch (PDOException $e) {
        $error = "Error de base de datos al cargar habitación.";
        $paso = 0; 
    }
} 


// --- 2. PRESENTACIÓN DE VISTAS (Paso 1 o Paso 2) ---
require_once 'header.php';
?>

<div class="container">
    <h2>🔖 Reservar Habitación</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($habitacion): ?>
        
        <?php if ($paso == 1): // ---------- VISTA PASO 1: CONSULTA DE FECHAS ---------- ?>
            
            <div class="card" style="max-width: 900px; margin: 30px auto;">
                
                <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 30px; align-items: flex-start; padding-bottom: 30px; border-bottom: 1px solid var(--border-color);">
                    <div>
                        <img src="assets/<?php echo htmlspecialchars($habitacion['ruta_foto']); ?>" 
                             alt="Foto de <?php echo htmlspecialchars($habitacion['tipo']); ?>" 
                             style="width: 100%; height: 260px; object-fit: cover; border-radius: var(--radius-lg); box-shadow: var(--shadow-subtle);">
                    </div>
                    
                    <div>
                        <h3 style="margin-top: 0; font-size: 2em; color: var(--primary-color);">
                            <?php echo htmlspecialchars($habitacion['tipo']); ?>
                        </h3>
                        
                        <p style="margin-top: 15px;">
                            <i class="fas fa-door-open" style="margin-right: 8px; color: var(--primary-color);"></i>
                            <strong>Número:</strong> #<?php echo $id_habitacion; ?>
                        </p>

                        <p>
                            <i class="fas fa-users" style="margin-right: 8px; color: var(--primary-color);"></i>
                            <strong>Capacidad Máxima:</strong> <?php echo $habitacion['capacidad']; ?> persona<?php echo $habitacion['capacidad'] > 1 ? 's' : ''; ?>
                        </p>

                        <p style="margin-top: 20px; font-size: 0.95em; line-height: 1.8; color: var(--secondary-color);">
                            <?php echo htmlspecialchars($habitacion['descripcion']); ?>
                        </p>

                        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                            <p style="margin: 0; color: var(--secondary-color); font-size: 0.9em;">Precio por noche</p>
                            <div class="room-price" style="margin-top: 5px;">
                                S/ <?php echo number_format($habitacion['precio_base'], 2); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px;">
                        <span style="background-color: var(--primary-color); color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">1</span>
                        Selecciona tus fechas de estancia
                    </h3>

                    <form action="registro_cliente.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px;">
                        
                        <input type="hidden" name="id_habitacion" value="<?php echo $id_habitacion; ?>">

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="check_in">
                                <i class="fas fa-calendar-check" style="margin-right: 8px; color: var(--primary-color);"></i>
                                Fecha de Entrada
                            </label>
                            <input type="date" id="check_in" name="check_in" value="<?php echo htmlspecialchars($check_in ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="check_out">
                                <i class="fas fa-calendar-times" style="margin-right: 8px; color: var(--primary-color);"></i>
                                Fecha de Salida
                            </label>
                            <input type="date" id="check_out" name="check_out" value="<?php echo htmlspecialchars($check_out ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="capacidad">
                                <i class="fas fa-user-friends" style="margin-right: 8px; color: var(--primary-color);"></i>
                                Número de Huéspedes
                            </label>
                            <select id="capacidad" name="capacidad" required>
                                <?php 
                                $max_cap = $habitacion['capacidad']; 
                                for ($i = 1; $i <= $max_cap; $i++): 
                                ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($capacidad_solicitada == $i) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?> persona<?php echo $i > 1 ? 's' : ''; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div style="grid-column: 1 / -1; margin-top: 25px;">
                            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                                <i class="fas fa-search" style="margin-right: 10px;"></i>
                                Verificar Disponibilidad y Continuar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <?php elseif ($paso == 2): 
        
            // Recalcular total y días para el resumen visual
            $fecha_entrada = new DateTime($check_in);
            $fecha_salida = new DateTime($check_out);
            $dias = $fecha_entrada->diff($fecha_salida)->days;
            $dias = max(1, $dias);
            $total_reserva = $habitacion['precio_base'] * $dias;

        ?>
            
            <div class="grid-2" style="margin-top: 30px;">
                
                <!-- RESUMEN DE LA RESERVA -->
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">
                            <i class="fas fa-check-square" style="margin-right: 10px; color: var(--success-color);"></i>
                            Resumen de la Reserva
                        </h3>
                    </div>
                    
                    <div class="card-body">
                        <div class="reservation-summary">
                            <p>
                                <strong>🏨 Habitación:</strong><br>
                                <span style="font-size: 1.2em; color: var(--primary-color);">
                                    <?php echo htmlspecialchars($habitacion['tipo']); ?> <span style="background-color: var(--primary-light); padding: 2px 8px; border-radius: 4px;">#<?php echo $id_habitacion; ?></span>
                                </span>
                            </p>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 20px 0;">
                            <div>
                                <p style="color: var(--secondary-color); font-size: 0.9em; margin-bottom: 5px;">
                                    <i class="fas fa-calendar-check" style="margin-right: 5px;"></i>
                                    Entrada
                                </p>
                                <p style="font-weight: 600; font-size: 1.05em;">
                                    <?php echo date('d/m/Y', strtotime($check_in)); ?>
                                </p>
                            </div>
                            <div>
                                <p style="color: var(--secondary-color); font-size: 0.9em; margin-bottom: 5px;">
                                    <i class="fas fa-calendar-times" style="margin-right: 5px;"></i>
                                    Salida
                                </p>
                                <p style="font-weight: 600; font-size: 1.05em;">
                                    <?php echo date('d/m/Y', strtotime($check_out)); ?>
                                </p>
                            </div>
                        </div>

                        <hr style="margin: 20px 0;">

                        <p style="margin: 15px 0;">
                            <i class="fas fa-moon" style="margin-right: 8px; color: var(--primary-color);"></i>
                            <strong>Noches:</strong> <?php echo htmlspecialchars($dias); ?>
                        </p>

                        <p style="margin: 15px 0;">
                            <i class="fas fa-users" style="margin-right: 8px; color: var(--primary-color);"></i>
                            <strong>Huéspedes:</strong> <?php echo htmlspecialchars($capacidad_solicitada); ?>
                        </p>

                        <div style="background-color: var(--primary-light); padding: 15px; border-radius: var(--radius-md); margin: 20px 0;">
                            <p style="margin: 0; color: var(--secondary-color); font-size: 0.9em;">
                                Precio por noche
                            </p>
                            <p style="margin: 5px 0 0 0; font-size: 1.3em; font-weight: 700; color: var(--primary-color);">
                                S/ <?php echo number_format($habitacion['precio_base'], 2); ?>
                            </p>
                        </div>

                        <div style="border-top: 2px solid var(--primary-color); padding-top: 15px; margin-top: 15px;">
                            <p style="margin: 0; color: var(--secondary-color); font-size: 0.9em; margin-bottom: 8px;">
                                Total a pagar
                            </p>
                            <div class="room-price" style="margin: 0;">
                                S/ <?php echo number_format($total_reserva, 2); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORMULARIO DE DATOS PERSONALES -->
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">
                            <i class="fas fa-user-circle" style="margin-right: 10px; color: var(--primary-color);"></i>
                            Datos Personales
                        </h3>
                    </div>

                    <div class="card-body">
                        <form action="registro_cliente.php" method="POST">
                            
                            <input type="hidden" name="id_habitacion" value="<?php echo $id_habitacion; ?>">
                            <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
                            <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
                            <input type="hidden" name="capacidad" value="<?php echo $capacidad_solicitada; ?>">
                            
                            <div class="form-group">
                                <label for="nombre">
                                    <i class="fas fa-user" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    Nombre
                                </label>
                                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
                            </div>

                            <div class="form-group">
                                <label for="apellido">
                                    <i class="fas fa-user" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    Apellido
                                </label>
                                <input type="text" id="apellido" name="apellido" placeholder="Tu apellido completo" required>
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    Correo Electrónico
                                </label>
                                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
                            </div>

                            <div class="form-group">
                                <label for="telefono">
                                    <i class="fas fa-phone" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    Teléfono
                                </label>
                                <input type="tel" id="telefono" name="telefono" placeholder="+51 999 123 456" required>
                            </div>

                            <div class="form-group">
                                <label for="dni">
                                    <i class="fas fa-id-card" style="margin-right: 5px; color: var(--primary-color);"></i>
                                    DNI / Identificación
                                </label>
                                <input type="text" id="dni" name="dni" placeholder="Tu número de identificación" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: 20px;">
                                <i class="fas fa-credit-card" style="margin-right: 10px;"></i>
                                Continuar al Pago
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>