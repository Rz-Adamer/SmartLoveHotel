<?php 
require_once 'header.php';

// Asegúrate de incluir la conexión a la base de datos si no está en header.php
// require_once 'config.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM Habitacion ORDER BY ID ASC");
    $habitaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al cargar las habitaciones: " . $e->getMessage();
    $habitaciones = [];
}
?>

<div class="container">
    <h2>✨ Nuestras 21 Habitaciones (Punto 2)</h2>
    <p style="color: var(--secondary-color); font-size: 1.1em; margin-bottom: 40px;">
        Descubre todos los tipos de habitaciones que el Hotel Smart Love tiene para ofrecer. Cada habitación está diseñada con comodidad y elegancia en mente.
    </p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="room-listing">
        <?php foreach ($habitaciones as $h): ?>
            <div class="room-card">
                
                <img src="assets/<?php echo $h['ruta_foto']; ?>" alt="Foto de Habitación <?php echo $h['ID']; ?>">
                
                <div class="room-details">
                    <h3><?php echo htmlspecialchars($h['tipo']); ?></h3>
                    
                    <p>
                        <strong>Habitación #<?php echo $h['ID']; ?></strong>
                    </p>
                    
                    <p>
                        <i class="fas fa-users" style="margin-right: 5px; color: var(--primary-color);"></i>
                        <strong>Capacidad Máxima:</strong> <?php echo $h['capacidad']; ?> persona<?php echo $h['capacidad'] > 1 ? 's' : ''; ?>
                    </p>
                    
                    <div class="room-price">
                        <i class="fas fa-tag" style="margin-right: 8px; color: var(--danger-color);"></i>
                        S/ <?php echo number_format($h['precio_base'], 2); ?> por noche
                    </div>
                    
                    <p style="font-size: 0.9em; margin-top: 15px; color: var(--secondary-color); line-height: 1.6;">
                        <?php echo htmlspecialchars($h['descripcion']); ?>
                    </p>
                </div>
                
                <div class="room-actions">
                    <span class="status-tag status-<?php echo ($h['estado'] == 'Disponible' ? 'Disponible' : 'Ocupada'); ?>">
                        <i class="fas fa-circle" style="margin-right: 5px; font-size: 0.7em;"></i>
                        <?php echo htmlspecialchars($h['estado']); ?>
                    </span>
                    
                    <?php if ($h['estado'] == 'Disponible'): ?>
                        <a href="registro_cliente.php?id_habitacion=<?php echo $h['ID']; ?>" class="btn btn-primary">
                            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i>
                            Reservar Ahora
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled style="opacity: 0.6; cursor: not-allowed;">
                            <i class="fas fa-lock" style="margin-right: 8px;"></i>
                            No Disponible
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>