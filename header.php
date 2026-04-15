<?php
require_once 'config.php';

// Determinar el rol para la navegación
$rol = $_SESSION['rol'] ?? 'Cliente';

// Definición de enlaces de navegación (Punto 2)
$nav_links = [
    'Inicio' => 'index.php',
    'Habitaciones' => 'rooms.php',
];

if ($rol === 'Recepcion' || $rol === 'Admin') {
    $nav_links['Panel Admin'] = 'admin_panel.php';
    if ($rol === 'Admin') {
        $nav_links['Admin Habitaciones'] = 'admin_habitaciones.php';
    }
    $nav_links['Cerrar Sesión'] = 'logout.php';
} else {
    // Si no está logueado, muestra el enlace a Mis Reservas
    $nav_links['Mis Reservas'] = 'gestion_reserva.php';
    $nav_links['Login Staff'] = 'login.php';
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Smart Love - Sistema de Reservas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/unified-design.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/default.css">
    <link rel="stylesheet" href="css/plugin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
</head>

<body>
    <header class="main_header_area">
        <div class="header-content">
            <div class="container">
                <div class="links links-left">
                    <ul>
                        <li><a href="#"><i class="fa fa-envelope" aria-hidden="true"></i> info@gautama.com</a></li>
                        <li><a href="#"><i class="fa fa-phone" aria-hidden="true"></i> 977-222-333-444</a></li>
                    </ul>
                </div>
                <div class="links links-right pull-right">
                    <ul>
                        <li><a href="#" data-toggle="modal" data-target="#login"><i class="fa fa-user" aria-hidden="true"></i> Login</a></li>
                        <li><a href="#" data-toggle="modal" data-target="#register"><i class="fa fa-pen" aria-hidden="true"></i> Register</a></li>
                        <li>
                            <ul class="social-links">
                                <li><a href="#"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-google-plus" aria-hidden="true"></i></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Navigation Bar -->
        <div class="header_menu affix-top">
            <nav class="navbar navbar-default">
                <div class="container">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <a class="navbar-brand" href="index.html">
                            <img alt="logo1" src="imgs/header/logo.png" class="logo-black">
                        </a>
                    </div>
                    <div id="slicknav-mobile"></div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav" id="responsive-menu">
                            <?php foreach ($nav_links as $texto => $url): ?>
                                <li>
                                    <a href="<?php echo $url; ?>"><?php echo $texto; ?></a>
                                </li>                                
                            <?php endforeach; ?>
                                                        
                                <!-- <ul class="dropdown-menu">
                                    <li class="submenu dropdown">
                                        <a href="index.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Home Default<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="index.html">Home Default</a></li>
                                            <li><a href="index-1.html">Home Video</a></li>
                                            <li><a href="index-2.html">Home Slider</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="index-3.html">Home New 1</a></li>
                                    <li><a href="index-4.html">Home New 2</a></li>
                                    <li><a href="index-5.html">Home New 3</a></li>
                                </ul> -->
                            
                            <!-- <li class="submenu dropdown">
                                <a href="roomlist-2.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Habitaciones</a> -->
                                <!-- <ul class="dropdown-menu">
                                    <li><a href="roomlist-2.html">Room List</a></li>
                                    <li><a href="roomlist-1.html">Room Grid</a></li>
                                    <li><a href="detail-full.html">Room Detail</a></li>
                                    <li><a href="detail-sidebar.html">Room Detail Sidebar</a></li>
                                    <li><a href="availability.html">Check Availability</a></li>
                                    <li><a href="room-select.html">Select Room</a></li>
                                    <li><a href="booking.html">Booking Page</a></li>
                                    <li><a href="confirmation.html">Confirmation Page</a></li>
                                </ul> -->
                            
                            <!-- <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Pages<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu">
                                    <li class="submenu dropdown">
                                        <a href="service.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Service<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="service.html">Service</a></li>
                                            <li><a href="service-detail.html">Service Detail</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="aboutus.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">About Us<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="aboutus.html">About One</a></li>
                                            <li><a href="aboutus1.html">About Two</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="gallery.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Gallery<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="gallery.html">Gallery 1</a></li>
                                            <li><a href="gallery1.html">Gallery 2</a></li>
                                            <li><a href="gallery2.html">Gallery Masonry</a></li>
                                            <li><a href="gallery3.html">Gallery Lightbox</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="events.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Events<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="events.html">Events One</a></li>
                                            <li><a href="events1.html">Events Two</a></li>
                                            <li><a href="events-detail.html">Events Detail</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="contact.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Contact Us<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="contact.html">Contact One</a></li>
                                            <li><a href="contact1.html">Contact Two</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="404.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Error<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="404.html">Error Page 1</a></li>
                                            <li><a href="404-1.html">Error Page 1</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu dropdown">
                                        <a href="comingsoon.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Comming Soon<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="comingsoon.html">Coming Soon 1</a></li>
                                            <li><a href="comingsoon-1.html">Coming Soon 2</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="testimonial.html">Testimonials</a></li>
                                    <li><a href="pricing.html">Pricing</a></li>
                                    <li><a href="faq.html">Faq</a></li>
                                    <li><a href="terms.html">Terms and Conditions</a></li>
                                </ul>
                            </li> -->
                            <!-- <li class="submenu dropdown">
                                <a href="restaurant.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Restaurant<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu">
                                    <li><a href="restaurant.html">Home</a></li>
                                    <li><a href="restaurant-about.html">About Us</a></li>
                                    <li><a href="restaurant-menu.html">Menu</a></li>
                                    <li><a href="restaurant-reserve.html">Reservation</a></li>
                                </ul>
                            </li> -->
                            <!--
                            <li class="submenu dropdown">
                                <a href="flight.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Flights<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu">
                                    <li> <a href="flight.html">Flight Homepage</a></li>
                                    <li> <a href="flight-grid-view.html">Grid View</a></li>
                                    <li><a href="flight-list-view.html">List View</a></li>
                                    <li><a href="flight-detail.html">Detail Page</a></li>
                                    <li><a href="flight-booking.html">Booking</a></li>
                                    <li><a href="flight-confirm.html">Thank You</a></li>
                                </ul>
                            </li>
                            -->
                            <!--
                            <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Shop<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu">
                                    <li><a href="shop.html">Shop List</a></li>
                                    <li><a href="shop-detail.html">Shop Single</a></li>
                                    <li><a href="cart.html">Cart</a></li>
                                    <li><a href="checkout.html">Checkout</a></li>
                                    <li><a href="login.html">Account</a></li>
                                    <li><a href="forgot-password.html">Forgot Password</a></li>
                                </ul>
                            </li>
                            -->
                            <!--
                            <li class="submenu dropdown">
                                <a href="blog-full.html" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Blog<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu">
                                    <li><a href="blog-full.html">Blog Fullwidth</a></li>
                                    <li><a href="blog-left.html">Blog Left</a></li>
                                    <li><a href="blog-right.html">Blog Right</a></li>
                                    <li><a href="blog-masonry.html">Blog Masonry</a></li>
                                    <li><a href="single-full.html">Blog Single</a></li>
                                    <li><a href="single-left.html">Single Left</a></li>
                                    <li><a href="single-right.html">Single Right</a></li>
                                </ul>
                            </li>
                            -->
                            <!-- <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Dashboard</a> -->
                                <!-- <ul class="dropdown-menu">
                                    <li><a href="dashboard.html">Dashboard</a></li>
                                    <li><a href="dashboard-my-profile.html">Dashboard Profile</a></li>
                                    <li><a href="dashboard-booking.html">Dashboard Bookings</a></li>
                                    <li><a href="dashboard-history.html">Dashboard History</a></li>
                                    <li><a href="dashboard-list.html">Dashboard Listing</a></li>
                                    <li><a href="dashboard-addtour.html">Dashboard Add Tour</a></li>
                                    <li><a href="dashboard-reviews.html">Dashboard Reviews</a></li>
                                </ul> -->
                            </li>
                            <li class="dropdown submenu">
                                <a href="cart.html" class="mt_cart"><i class="fa fa-shopping-cart"></i><span class="number-cart">1</span></a>
                            </li>
                        </ul>
                        <div class="nav-btn">
                            <a href="#" class="btn btn-orange">RESERVA YA</a>
                        </div>
                    </div><!-- /.navbar-collapse -->
                    <br class="salto">
                </div><!-- /.container-fluid -->
                <div id="slicknav-mobile"></div>
            </nav>
        </div>
        <!-- Navigation Bar Ends -->
    </header>





    <!--
    <header>
        <div class="container nav-bar">
            <div style="display:flex">
                <img style="width: 80px; border-radius: 50%; margin-right: 15px" src="logo.jpg"/>
                <a href="index.php" class="logo"> Smart Love</a>
            </div>
            <div class="nav-links">
 
            </div>
        </div>
    </header> 


-->