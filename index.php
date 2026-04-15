<?php
require_once 'header.php';

// Variables por defecto
$habitaciones_disponibles = [];
$error_busqueda = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buscar_disponibilidad'])) {
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $capacidad = $_POST['capacidad'];

    if (empty($check_in) || empty($check_out) || empty($capacidad)) {
        $error_busqueda = "Por favor, complete todos los campos de búsqueda.";
    } else {
        try {
            // 1. Encontrar IDs de habitaciones ya reservadas/ocupadas en el rango de fechas
            $stmt_ocupadas = $pdo->prepare("
                SELECT habitacion_id FROM Reserva 
                WHERE (fecha_entrada < :check_out AND fecha_salida > :check_in)
                AND estado IN ('Confirmada', 'Pendiente', 'Huesped en Hotel')
            ");
            $stmt_ocupadas->execute(['check_out' => $check_out, 'check_in' => $check_in]);
            $ocupadas_ids = $stmt_ocupadas->fetchAll(PDO::FETCH_COLUMN);

            $placeholders = empty($ocupadas_ids) ? 'NULL' : implode(',', array_fill(0, count($ocupadas_ids), '?'));

            // 2. Consultar las Habitaciones disponibles (RF1)
            $sql_disponibles = "
                SELECT * FROM Habitacion 
                WHERE capacidad >= ?
                AND estado = 'Disponible'
                AND ID NOT IN ($placeholders)
            ";
            $bind_params = [$capacidad];
            if (!empty($ocupadas_ids)) {
                $bind_params = array_merge($bind_params, $ocupadas_ids);
            }

            $stmt_disponibles = $pdo->prepare($sql_disponibles);
            $stmt_disponibles->execute($bind_params);
            $habitaciones_disponibles = $stmt_disponibles->fetchAll(PDO::FETCH_ASSOC);

            if (empty($habitaciones_disponibles)) {
                // Punto 3: Mensaje de no disponibilidad (Escenario 2)
                $error_busqueda = "Sin disponibilidad. No hay disponibilidad para el rango seleccionado. Pruebe otras fechas.";
            }
        } catch (PDOException $e) {
            $error_busqueda = "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>

<section class="banner">
    <div class="slider">
        <div class="swiper-container swiper-container-horizontal" style="cursor: grab;">
            <div class="swiper-wrapper" style="transition-duration: 2500ms; transform: translate3d(-1935px, 0px, 0px);">
                <div class="swiper-slide swiper-slide-duplicate" style="background-image:url(imgs/slider/slider3.jpg)" data-swiper-slide-index="0">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">Room Availability Checker &amp; Booking</h3>
                        <h1 data-animation="animated fadeInUp">Book Early <span>Save</span> More</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explore Our Rooms</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-prev" style="background-image:url(imgs/slider/slider2.jpg)" data-swiper-slide-index="1">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">The lap of Luxury</h3>
                        <h1 data-animation="animated fadeInUp">Quality <span>Holiday</span> With Us</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or">Book A Room Now</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-active" style="background-image:url(imgs/slider/slider1.jpg)" data-swiper-slide-index="2">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">As We Like to Keep It That Way</h3>
                        <h1 data-animation="animated fadeInUp">A <span>Five Star</span> Hotel</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explore Our Rooms</a>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-wt">Book A Room Now</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate-next" style="background-image:url(imgs/slider/slider3.jpg)" data-swiper-slide-index="0">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">Room Availability Checker &amp; Booking</h3>
                        <h1 data-animation="animated fadeInUp">Book Early <span>Save</span> More</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explora nuestras habitaciones</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-prev" style="background-image:url(imgs/slider/slider2.jpg)" data-swiper-slide-index="1">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">The lap of Luxury</h3>
                        <h1 data-animation="animated fadeInUp">Quality <span>Holiday</span> With Us</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or">Reserva ahora!</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-active" style="background-image:url(imgs/slider/slider1.jpg)" data-swiper-slide-index="2">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">As We Like to Keep It That Way</h3>
                        <h1 data-animation="animated fadeInUp">Un <span> Hotel 3 </span> estrellas</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explora nuestras habitaciones</a>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-wt">Reserva ahora!</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate swiper-slide-next" style="background-image:url(imgs/slider/slider3.jpg)" data-swiper-slide-index="0">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">Room Availability Checker &amp; Booking</h3>
                        <h1 data-animation="animated fadeInUp">Book Early <span>Save</span> More</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explore Our Rooms</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-prev" style="background-image:url(imgs/slider/slider2.jpg)" data-swiper-slide-index="1">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">The lap of Luxury</h3>
                        <h1 data-animation="animated fadeInUp">Quality <span>Holiday</span> With Us</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or">Book A Room Now</a>
                    </div>
                </div>
                <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-active" style="background-image:url(imgs/slider/slider1.jpg)" data-swiper-slide-index="2">
                    <div class="swiper-content">
                        <h3 data-animation="animated fadeInUp">As We Like to Keep It That Way</h3>
                        <h1 data-animation="animated fadeInUp">A <span>Five Star</span> Hotel</h1>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-or mar-right-10">Explore Our Rooms</a>
                        <a href="#" data-animation="animated fadeInUp" class="slider-btn btn-wt">Book A Room Now</a>
                    </div>
                </div>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets"><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span></div>
        </div>
        <div class="overlay"></div>
    </div>
    <!-- banner form Start -->
    <form method="POST">
        <div class="banner-form">
            <div class="container">
                <div class="form-content">
                    <div class="table-item">
                        <label for="check_in">Fecha de Entrada</label>

                        <div class="form-group">
                            <div class="date-range-inner-wrapper">
                                <input type="date" id="check_in" name="check_in" value="<?php echo $_POST['check_in'] ?? date('Y-m-d'); ?>" required min="<?php echo date('Y-m-d'); ?>">
                                <!-- <span class="input-group-addon">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                </span> -->
                            </div>
                        </div>
                    </div>
                    <div class="table-item">
                        <label for="check_out">Fecha de Salida</label>

                        <div class="form-group">
                            <div class="date-range-inner-wrapper">
                                <input type="date" id="check_out" name="check_out" value="<?php echo $_POST['check_out'] ?? date('Y-m-d', strtotime('+1 day')); ?>" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                <!-- <span class="input-group-addon">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                </span> -->
                            </div>
                        </div>
                    </div>
                    <div class="table-item">
                        <label for="capacidad">Huéspedes</label>

                        <div class="form-group">
                            <select id="capacidad" name="capacidad" required>
                                <option value="" disabled selected>Seleccione</option>
                                <option value="1" <?php echo (($_POST['capacidad'] ?? '') == '1') ? 'selected' : ''; ?>>1 persona</option>
                                <option value="2" <?php echo (($_POST['capacidad'] ?? '') == '2') ? 'selected' : ''; ?>>2 personas</option>
                                <option value="3" <?php echo (($_POST['capacidad'] ?? '') == '3') ? 'selected' : ''; ?>>3 personas</option>
                                <option value="4" <?php echo (($_POST['capacidad'] ?? '') == '4') ? 'selected' : ''; ?>>4 personas</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="table-item">
                            <label>Nights</label>
                            <div class="form-group">
                                <select>
                                    <option value="1">0</option>
                                    <option value="2">1</option>
                                    <option value="3">2</option>
                                    <option value="4">3</option>
                                    <option value="5">4</option>
                                </select>
                            </div>
                        </div> -->
                    <div class="table-item">
                        <div class="form-btn mar-top-35">
                            <button type="submit" name="buscar_disponibilidad" class="btn btn-orange">Buscar Disponibilidad</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- banner form End -->
</section>

<br>

<!-- RESULTADOS DE BÚSQUEDA -->
<?php if ($error_busqueda): ?>
    <section style="padding: 40px 0; background-color: #fff3cd;">
        <div class="container">
            <div class="alert alert-warning" style="margin: 0;">
                <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                <?php echo $error_busqueda; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($habitaciones_disponibles)): ?>
    <section style="padding: 40px 0; background-color: var(--bg-light);">
        <div class="container">
            <h2 style="margin-bottom: 30px;">
                <i class="fas fa-search" style="margin-right: 10px; color: var(--primary-color);"></i>
                Resultados de la Búsqueda (<?php echo count($habitaciones_disponibles); ?> Habitaciones Disponibles)
            </h2>
            
            <div class="room-listing">
                <?php foreach ($habitaciones_disponibles as $habitacion):
                    // Calcular días de estancia para el precio final (RF2)
                    $entrada = new DateTime($check_in);
                    $salida = new DateTime($check_out);
                    $noches = $entrada->diff($salida)->days;
                    $total_reserva = $habitacion['precio_base'] * $noches;
                ?>
                    <div class="room-card">
                        <img src="assets/<?php echo $habitacion['ruta_foto']; ?>" alt="Foto de Habitación <?php echo $habitacion['ID']; ?>">
                        
                        <div class="room-details">
                            <h3><?php echo htmlspecialchars($habitacion['tipo']); ?></h3>
                            
                            <p>
                                <i class="fas fa-door-open" style="margin-right: 5px; color: var(--primary-color);"></i>
                                <strong>Habitación #<?php echo $habitacion['ID']; ?></strong>
                            </p>

                            <p>
                                <i class="fas fa-users" style="margin-right: 5px; color: var(--primary-color);"></i>
                                <strong>Capacidad:</strong> <?php echo $habitacion['capacidad']; ?> persona<?php echo $habitacion['capacidad'] > 1 ? 's' : ''; ?>
                            </p>

                            <p style="margin-top: 12px;">
                                <?php echo htmlspecialchars($habitacion['descripcion']); ?>
                            </p>

                            <div style="background-color: var(--primary-light); padding: 12px; border-radius: var(--radius-md); margin-top: 15px;">
                                <p style="margin: 0; color: var(--secondary-color); font-size: 0.9em;">
                                    Precio por noche
                                </p>
                                <p style="margin: 5px 0 0 0; font-size: 1.1em; font-weight: 700; color: var(--primary-color);">
                                    S/ <?php echo number_format($habitacion['precio_base'], 2); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="room-actions">
                            <div style="background-color: #f0f4f8; padding: 15px; border-radius: var(--radius-md); margin-bottom: 15px;">
                                <p style="margin: 0; color: var(--secondary-color); font-size: 0.85em;">
                                    <i class="fas fa-moon" style="margin-right: 5px;"></i>
                                    Total por <?php echo $noches; ?> noche<?php echo $noches > 1 ? 's' : ''; ?>
                                </p>
                                <div class="room-price" style="margin-top: 8px;">
                                    S/ <?php echo number_format($total_reserva, 2); ?>
                                </div>
                            </div>

                            <form action="registro_cliente.php" method="GET" style="width: 100%;">
                                <input type="hidden" name="id_habitacion" value="<?php echo $habitacion['ID']; ?>">
                                <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
                                <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
                                <input type="hidden" name="capacidad" value="<?php echo $capacidad; ?>">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-calendar-check" style="margin-right: 8px;"></i>
                                    Reservar Ahora (RF2)
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error_busqueda && empty($habitaciones_disponibles)): ?>
    <section style="padding: 40px 0; background-color: #fff3cd;">
        <div class="container">
            <div class="alert alert-warning" style="margin: 0; text-align: center;">
                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                <strong>Sin disponibilidad.</strong> No hay disponibilidad para el rango seleccionado. Pruebe otras fechas.
            </div>
        </div>
    </section>
<?php endif; ?>
<!-- FIN RESULTADOS DE BÚSQUEDA -->

<section class="about-us">
        <div class="container">
            <div class="why-us-box mar-bottom-80">
                <div class="row">
                    <div class="col-md-4">
                        <div class="why-us-item text-center">
                            <div class="why-us-icon">
                                <i class="fa fa-tags"></i>
                            </div>
                            <div class="why-us-content">
                                <h4>Precios competitivos</h4>
                                <p>Con más de 500 proveedores y el poder de compra de 300 millones de miembros</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="why-us-item text-center">
                            <div class="why-us-icon">
                                <i class="fa fa-award"></i>
                            </div>
                            <div class="why-us-content">
                                <h4>Servicio galardonado</h4>
                                <p>Viaja sin preocupaciones sabiendo que estamos aquí si nos necesitas, las 24 horas del día</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="why-us-item text-center">
                            <div class="why-us-icon">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div class="why-us-content">
                                <h4>Cobertura mundial</h4>
                                <p>Más de 1,200,000 hoteles en más de 200 países y regiones</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-outer">
                <div class="row">
                    <div class="col-md-6">
                        <div class="about-content">
                            <h2 class="mar-bottom-30">Redefines the <span>luxury hospitality</span> experience.</h2>
                            <p>This charming private 19th century mansion, which originally belonged to the family, has been completely renovated with care &amp; passion while respecting the spirit of place.</p>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque varius iaculis gravida. Nunc vel maximus libero. Quisque ligula nisi, hendrerit et scelerisque et, scelerisque vitae magna. Integer sollicitudin, ex auctor iaculis tempor, mauris odio accumsan odio.</p>
                            <a class="btn btn-orange mar-top-25">KNOW MORE ABOUT US <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-image">
                            <div class="image-box">
                                <div class="image-1 abt-image">
                                    <img src="imgs/about/about1.jpg" alt="image">
                                </div>
                                <div class="image-2 abt-image">
                                    <img src="imgs/about/about2.jpg" alt="image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rooms">
        <div class="container">
            <div class="row display-flex">
                <div class="col-md-4">
                    <div class="section-title">
                        <h5>DISCOVER OUR ROOMS</h5>
                        <h2>Explore <span>Rooms &amp; Suits</span></h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis<br><br>
                        To start the day in the best way, enjoying the extraordinary buffet breakfast in the quiet of our courtyard caressed by the</p>
                        <a href="#" class="btn btn-black mar-top-30">Explore More Rooms</a>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="room-outer">
                        <div class="row room-slider slick-initialized slick-slider">
                            
                            
                            
                             
                        <div aria-live="polite" class="slick-list draggable"><div class="slick-track" style="opacity: 1; width: 3000px; transform: translate3d(-1125px, 0px, 0px);" role="listbox"><div class="col-md-4 col-sm-12 col-xs-12 slick-slide slick-cloned" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide12" data-slick-index="-2" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b3.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Executive Suite</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide slick-cloned" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide13" data-slick-index="-1" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b4.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Royal Deluxe</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide10" data-slick-index="0" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b1.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Super Deluxe</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide slick-current slick-active" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide11" data-slick-index="1" aria-hidden="false">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b2.jpg" alt="image">
                                        <a href="#" tabindex="0"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Junior Suite</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="0">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="0">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-12 col-xs-12 slick-slide slick-active" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide12" data-slick-index="2" aria-hidden="false">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b3.jpg" alt="image">
                                        <a href="#" tabindex="0"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Executive Suite</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="0">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="0">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide13" data-slick-index="3" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b4.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Royal Deluxe</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide slick-cloned" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide10" data-slick-index="4" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b1.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Super Deluxe</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div><div class="col-md-4 col-sm-6 col-xs-6 slick-slide slick-cloned" style="width: 375px;" tabindex="-1" role="option" aria-describedby="slick-slide11" data-slick-index="5" aria-hidden="true">
                                <div class="room-item">
                                    <div class="room-image">
                                        <img src="images/room-b2.jpg" alt="image">
                                        <a href="#" tabindex="-1"><i class="fa fa-heart"></i></a>
                                    </div>
                                    <div class="room-content">
                                        <div class="room-title">
                                            <h4>Junior Suite</h4>
                                            <p class="price-ft">$2010 <span>/ per Night</span></p>
                                            <div class="deal-rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                        </div>
                                        <div class="room-services mar-bottom-15">
                                            <ul>
                                                <li><i class="fa fa-bed" aria-hidden="true"></i> 3 Bedrooms</li>
                                                <li><i class="fa fa-wifi" aria-hidden="true"></i> Wifi</li>
                                            </ul>
                                        </div>
                                        <div class="room-btns mar-top-20">
                                            <a href="#" class="btn btn-black mar-right-10" tabindex="-1">VIEW DETAILS</a>
                                            <a href="#" class="btn btn-orange" tabindex="-1">BOOK NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="top-hotel">
        <div class="container">
            <div class="top-title">
                <div class="row display-flex">
                <div class="col-md-8 ">
                    <h2>top <span>Hotels</span></h2>
                    <p class="mar-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis</p>
                </div>
                <div class="col-md-4">
                    <a href="#" class="btn btn-black pull-right">Explore More</a>
                </div>
                </div>
            </div>    
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="top-hotels-ii">
                        <img src="imgs/top-hotels/dt-1.jpg" alt="hotel-image">
                        <h4>Maldives</h4>
                        <div class="pp-details yellow">
                            <span class="pull-left">40 Hotels</span>
                            <span class="pp-tour-ar">
                                <a href="#"><i class="fa fa-angle-right pad-0"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="top-hotels-ii">
                        <img src="imgs/top-hotels/dt-2.jpg" alt="hotel-image">
                        <h4>Africa</h4>
                        <div class="pp-details yellow">
                            <span class="pull-left">40 Hotels</span>
                            <span class="pp-tour-ar">
                                <a href="#"><i class="fa fa-angle-right pad-0"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="top-hotels-ii">
                        <img src="imgs/top-hotels/dt-3.jpg" alt="hotel-image">
                        <h4>Egypt</h4>
                        <div class="pp-details yellow">
                            <span class="pull-left">40 Hotels</span>
                            <span class="pp-tour-ar">
                                <a href="#"><i class="fa fa-angle-right pad-0"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="top-hotels-ii">
                        <img src="imgs/top-hotels/dt-4.jpg" alt="hotel-image">
                        <h4>Africa</h4>
                        <div class="pp-details yellow">
                            <span class="pull-left">40 Hotels</span>
                            <span class="pp-tour-ar">
                                <a href="#"><i class="fa fa-angle-right pad-0"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="call-to-action">
        <div class="container">
            <div class="call-content text-center">
                <h2 class="white mar-bottom-25">Voted <span>"Top 100 Hotels in the World 2019"</span> by Hotel Association</h2>
                <div class="call-button mar-top-50">
                    <button type="button" class="play-btn js-video-button" data-video-id="152879427" data-channel="vimeo"><i class="fa fa-play"></i></button>
                </div>
                <div class="video-figure"></div>
            </div>
        </div>
    </section>

    <section class="main-counter">
        <div class="container">
            <div class="counter-inner">
                <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="main-counter-item">
                        <h3 class="room">264</h3>
                        <span>Rooms</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="main-counter-item">
                        <h3 class="staff">576</h3>
                        <span>Staffs</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="main-counter-item">
                        <h3 class="restaurant">487</h3>
                        <span>Restaurant</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="main-counter-item">
                        <h3 class="award">320</h3>
                        <span>Awards</span>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

    <section class="amenities">
        <div class="container">
            <div class="section-title">
                <h3>Explore <span>Amenities</span></h3>
                 <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis</p>
            </div>
            <div class="amenities-content">
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item mar-bottom-30">
                            <div class="amt-icon">
                                <i class="fa fa-glass" aria-hidden="true"></i>
                            </div>
                            <h4>Private bar</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item mar-bottom-30">
                            <div class="amt-icon">
                                <i class="fa fa-car" aria-hidden="true"></i>
                            </div>
                            <h4>Transport</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item mar-bottom-30">
                            <div class="amt-icon">
                                <i class="fa fa-wifi" aria-hidden="true"></i>
                            </div>
                            <h4>Free wifi</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item mar-bottom-30">
                            <div class="amt-icon">
                                <i class="fa fa-bath" aria-hidden="true"></i>
                            </div>
                            <h4>Laundry service</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item">
                            <div class="amt-icon">
                                <i class="fa fa-cogs" aria-hidden="true"></i>
                            </div>
                            <h4>Quick service</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item">
                            <div class="amt-icon">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                            </div>
                            <h4>City map</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item">
                            <div class="amt-icon">
                                <i class="fa fa-life-ring" aria-hidden="true"></i>
                            </div>
                            <h4>Swimming pool</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="amt-item">
                            <div class="amt-icon">
                                <i class="fa fa-bolt" aria-hidden="true"></i>
                            </div>
                            <h4>Smoking free</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content gallery gallery1">
        <div class="container">
            <div class="section-title title-white">
                <h4 class="yellow">Nuestra galería</h4>
                <h2 class="mar-0">Vistas hermosas del Hotel</h2>
            </div>
        </div>    
        <div class="gallery-main gallery-slider slick-initialized slick-slider">
            
            
            
            
            
            
            
        <div aria-live="polite" class="slick-list draggable"><div class="slick-track" style="opacity: 1; width: 3405px; transform: translate3d(-1362px, 0px, 0px);" role="listbox"><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide23" data-slick-index="-4" aria-hidden="true">
                <img src="imgs/gallery/gallery4.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide24" data-slick-index="-3" aria-hidden="true">
                <img src="imgs/gallery/gallery5.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide25" data-slick-index="-2" aria-hidden="true">
                <img src="imgs/gallery/gallery6.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide26" data-slick-index="-1" aria-hidden="true">
                <img src="imgs/gallery/gallery7.jpg" alt="1">
            </div><div class="gallery-image slick-slide" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide20" data-slick-index="0" aria-hidden="true">
                <img src="imgs/gallery/gallery1.jpg" alt="1">
            </div><div class="gallery-image slick-slide" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide21" data-slick-index="1" aria-hidden="true">
                <img src="imgs/gallery/gallery2.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-current slick-active" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide22" data-slick-index="2" aria-hidden="false">
                <img src="imgs/gallery/gallery3.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-active" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide23" data-slick-index="3" aria-hidden="false">
                <img src="imgs/gallery/gallery4.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-active" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide24" data-slick-index="4" aria-hidden="false">
                <img src="imgs/gallery/gallery5.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-active" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide25" data-slick-index="5" aria-hidden="false">
                <img src="imgs/gallery/gallery6.jpg" alt="1">
            </div><div class="gallery-image slick-slide" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide26" data-slick-index="6" aria-hidden="true">
                <img src="imgs/gallery/gallery7.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide20" data-slick-index="7" aria-hidden="true">
                <img src="imgs/gallery/gallery1.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide21" data-slick-index="8" aria-hidden="true">
                <img src="imgs/gallery/gallery2.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide22" data-slick-index="9" aria-hidden="true">
                <img src="imgs/gallery/gallery3.jpg" alt="1">
            </div><div class="gallery-image slick-slide slick-cloned" style="width: 227px;" tabindex="-1" role="option" aria-describedby="slick-slide23" data-slick-index="10" aria-hidden="true">
                <img src="imgs/gallery/gallery4.jpg" alt="1">
            </div></div></div></div>
    </section>

    <!-- <section class="reviews">
        <div class="container">
            <div class="section-title">
                <h2>Top Client <span>Reviews</span></h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis</p>
            </div>
            <div class="review-slider1 slick-initialized slick-slider">
                <div aria-live="polite" class="slick-list draggable"><div class="slick-track" style="opacity: 1; width: 3600px; transform: translate3d(-720px, 0px, 0px);" role="listbox"><div class="slider-item slick-slide slick-cloned" data-slick-index="-1" aria-hidden="true" style="width: 720px;" tabindex="-1">
                    <div class="slider-image">
                        <img src="imgs/review/review1.jpg" alt="image">
                    </div>
                    <div class="slider-content">
                        <p><i>“</i> Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus mal suada faci lisis. Lorem ipsum dolor sit ametion consectetur elit. Vesti bulum nec odio ipsum. Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus suada faci lisis. </p>
                        <h4>Micheal Clordy</h4>
                        <span>Germany</span>
                    </div>
                </div><div class="slider-item slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false" style="width: 720px;" tabindex="-1" role="option" aria-describedby="slick-slide00">
                    <div class="slider-image">
                        <img src="imgs/review/review1.jpg" alt="image">
                    </div>
                    <div class="slider-content">
                        <p><i>“</i> Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus mal suada faci lisis. Lorem ipsum dolor sit ametion consectetur elit. Vesti bulum nec odio ipsum. Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus suada faci lisis. </p>
                        <h4>Micheal Clordy</h4>
                        <span>Germany</span>
                    </div>
                </div><div class="slider-item slick-slide" data-slick-index="1" aria-hidden="true" style="width: 720px;" tabindex="-1" role="option" aria-describedby="slick-slide01">
                    <div class="slider-image">
                        <img src="imgs/review/review2.jpg" alt="image">
                    </div>
                    <div class="slider-content">
                        <p><i>“</i> Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus mal suada faci lisis. Lorem ipsum dolor sit ametion consectetur elit. Vesti bulum nec odio ipsum. Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus suada faci lisis. </p>
                        <h4>Ketty Perry</h4>
                        <span>Australia</span>
                    </div>
                </div><div class="slider-item slick-slide" data-slick-index="2" aria-hidden="true" style="width: 720px;" tabindex="-1" role="option" aria-describedby="slick-slide02">
                    <div class="slider-image">
                        <img src="imgs/review/review1.jpg" alt="image">
                    </div>
                    <div class="slider-content">
                        <p><i>“</i> Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus mal suada faci lisis. Lorem ipsum dolor sit ametion consectetur elit. Vesti bulum nec odio ipsum. Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus suada faci lisis. </p>
                        <h4>Micheal Clordy</h4>
                        <span>Germany</span>
                    </div>
                </div><div class="slider-item slick-slide slick-cloned" data-slick-index="3" aria-hidden="true" style="width: 720px;" tabindex="-1">
                    <div class="slider-image">
                        <img src="imgs/review/review1.jpg" alt="image">
                    </div>
                    <div class="slider-content">
                        <p><i>“</i> Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus mal suada faci lisis. Lorem ipsum dolor sit ametion consectetur elit. Vesti bulum nec odio ipsum. Lorem ipsum dolor sit amet, cons ectetur elit. Vestibulum nec odios Suspe ndisse cursus suada faci lisis. </p>
                        <h4>Micheal Clordy</h4>
                        <span>Germany</span>
                    </div>
                </div></div></div>
                
                
            </div>
        </div>
    </section> -->

    <section class="news">
        <div class="container">
            <div class="section-title">
                <h2>Latest <span>News</span></h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis</p>
            </div>
            <div class="news-outer">
                <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="news-item">
                            <div class="news-image">
                                <img src="imgs/news/news1.jpg" alt="image">
                            </div>
                            <div class="news-content">
                                <p class="date mar-bottom-5">16 DECEMBER 2019</p>
                                <h4><a href="single-right.html">Why choose Gautama Hotel to travel this summer</a></h4>
                                <div class="room-services mar-bottom-10">
                                    <ul>
                                        <li><a href="single-right.html"><i class="fa fa-user" aria-hidden="true"></i> By Jack Daniels</a></li>
                                        <li><a href="single-right.html"><i class="fa fa-comment" aria-hidden="true"></i> 3 comments</a></li>
                                    </ul>
                                </div>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum orci nulla, fermentum in faucibus a, interdum eu nibh.</p>
                                <a href="single-left.html">READ MORE <i class="fas fa-angle-double-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="news-item">
                            
                            <div class="news-content">
                                <p class="date mar-bottom-5">16 DECEMBER 2019</p>
                                <h4><a href="single-right.html">Why choose Gautama Hotel to travel this summer</a></h4>
                                <div class="room-services mar-bottom-10">
                                    <ul>
                                        <li><a href="single-right.html"><i class="fa fa-user" aria-hidden="true"></i> By Jack Daniels</a></li>
                                        <li><a href="single-right.html"><i class="fa fa-comment" aria-hidden="true"></i> 3 comments</a></li>
                                    </ul>
                                </div>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum orci nulla, fermentum in faucibus a, interdum eu nibh.</p>
                                <a href="single-left.html">READ MORE <i class="fas fa-angle-double-right"></i></a>
                            </div>
                            <div class="news-image">
                                <img src="imgs/news/news2.jpg" alt="image">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <div class="news-item">
                            <div class="news-image">
                                <img src="imgs/news/news3.jpg" alt="image">
                            </div>
                            <div class="news-content">
                                <p class="date mar-bottom-5">16 DECEMBER 2019</p>
                                <h4><a href="single-right.html">Why choose Gautama Hotel to travel this summer</a></h4>
                                <div class="room-services mar-bottom-10">
                                    <ul>
                                        <li><a href="single-right.html"><i class="fa fa-user" aria-hidden="true"></i> By Jack Daniels</a></li>
                                        <li><a href="single-right.html"><i class="fa fa-comment" aria-hidden="true"></i> 3 comments</a></li>
                                    </ul>
                                </div>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum orci nulla, fermentum in faucibus a, interdum eu nibh.</p>
                                <a href="single-left.html">READ MORE <i class="fas fa-angle-double-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="newsletter">
        <div class="container">
            <div class="newsletter-main">
                <div class="row">
                <div class="col-md-7">
                    <div class="section-title">
                        <h2>Subscribe to our <span>Newsletter</span></h2>
                        <p class="mar-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ex neque, sodales accumsan sapien et, auctor vulputate quam donec vitae consectetur turpis</p>
                    </div>
                </div>    
                <div class="col-md-5">
                    <div class="newsletter-form mar-top-25">
                        <form>
                            <input type="email" placeholder="Enter your email">
                            <a href="#" class="btn btn-orange">SIGN UP</a>
                        </form>
                    </div>
                </div>
                </div>
            </div>         
        </div>
    </section> -->

<?php require_once 'footer.php'; ?>