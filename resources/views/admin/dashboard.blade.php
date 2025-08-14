<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Compostaje IoT - Villa Israel</title>
    
    <!-- CSS FILES -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    
    <!-- Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Estilos generales */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Barra lateral */
        #layoutSidenav {
            display: flex;
        }
        
        #layoutSidenav_nav {
            width: 225px;
            height: 100vh;
            position: fixed;
            z-index: 1038;
            transform: translateX(-225px);
            transition: transform 0.15s ease-in-out;
        }
        
        #layoutSidenav_content {
            width: 100%;
            margin-left: 0;
            transition: margin 0.15s ease-in-out;
        }
        
        .sb-sidenav {
            height: 100%;
            overflow-y: auto;
        }
        
        .sb-sidenav-dark {
            background-color: #212529;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .sb-sidenav-menu {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        
        .sb-sidenav-menu-heading {
            padding: 1.75rem 1rem 0.75rem;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.25);
        }
        
        .sb-sidenav-menu .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: all 0.15s ease;
        }
        
        .sb-sidenav-menu .nav-link:hover {
            color: rgba(255, 255, 255, 0.75);
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .sb-sidenav-menu .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sb-sidenav-menu .nav-link .sb-nav-link-icon {
            margin-right: 0.5rem;
        }
        
        .sb-sidenav-footer {
            padding: 0.75rem;
            background-color: rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        /* Barra superior */
        .sb-topnav {
            height: 56px;
            z-index: 1039;
            background-color: #343a40 !important;
        }
        
        .sb-topnav .navbar-brand {
            padding-top: 0.3125rem;
            padding-bottom: 0.3125rem;
            margin-right: 1rem;
            font-size: 1.25rem;
            text-decoration: none;
            white-space: nowrap;
            color: rgba(255, 255, 255, 0.9);
        }
        
        /* Contenido principal */
        .main-content {
            margin-top: 56px;
            padding: 20px;
            transition: margin-left 0.15s ease-in-out;
        }
        
        /* Efectos para el header */
        #mainHeader {
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.5, 1);
            will-change: transform;
        }
        
        #mainHeader.hide {
            transform: translateY(-100%);
        }
        
        #mainHeader.scrolled {
            background: linear-gradient(to right, rgba(27, 94, 32, 0.98), rgba(46, 125, 50, 0.98));
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        /* Hero section */
        .hero-section {
            position: relative;
            height: 70vh;
            overflow: hidden;
        }
        
        .hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            background-blend-mode: overlay;
            background-color: rgba(55, 65, 81, 0.7);
        }
        
        .hero-image.active {
            opacity: 1;
        }
        
        /* Efecto hover para tarjetas */
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer moderno */
        .footer-link {
            transition: color 0.3s ease, transform 0.3s ease;
        }
        
        .footer-link:hover {
            color: #a7f3a0;
            transform: translateX(5px);
        }
        
        .social-icon {
            transition: transform 0.3s ease, color 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            color: #a7f3a0;
        }
        
        /* Estilos para las tarjetas */
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }
        
        .card .image-container {
            width: 100%;
            max-width: 200px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin: auto;
        }
        
        .card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .card h5 {
            text-align: center;
        }
        
        /* Estilos del mapa */
        #contenedor-del-mapa {
            width: 100%;
            height: 400px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        /* Estilo para el marcador personalizado */
        .custom-marker {
            position: relative;
            width: 50px;
            height: 70px;
            background-color: transparent;
        }
        
        .custom-marker img {
            position: absolute;
            top: -2px;
            left: 5px;
            width: 40px;
            height: 40px;
            border-radius: 100%;
            border: 3px solid #ee0000;
            box-shadow: 0 0 5px rgba(255, 1, 1, 0.5);
        }
        
        /* Estilos para el carrusel */
        .swiper {
            width: 80%;
            max-width: 1200px;
            height: auto;
            margin: 20px auto;
            padding-bottom: 30px;
        }
        
        .swiper-slide {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f9f9f9;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        /* Media queries */
        @media (min-width: 992px) {
            #layoutSidenav_nav {
                transform: translateX(0);
            }
            
            #layoutSidenav_content {
                margin-left: 225px;
            }
            
            .sb-topnav {
                padding-left: 225px;
            }
        }
        
        @media (max-width: 768px) {
            #contenedor-del-mapa {
                height: 300px;
            }
            
            .card {
                flex-direction: column;
                align-items: stretch;
            }
            
            .card .image-container {
                margin-bottom: 15px;
                width: 100%;
                height: auto;
            }
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2e7d32',
                        secondary: '#1b5e20',
                        tertiary: '#a7f3a0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 font-sans">
    <!-- Barra de navegación superior -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-gray-800 ps-16">
        <a class="navbar-brand ps-3" href="/admin/dashboard/">Inicio</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <ul class="flex items-center gap-4 ms-auto me-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    
    <!-- Estructura principal -->
    <div id="layoutSidenav" >
        <!-- Barra lateral -->
        <div id="layoutSidenav_nav" class="fixed top-0 left-0 h-screen w-64 bg-gray-800 text-white">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav pt-4">
                        
                        
                        <div class="sb-sidenav-menu-heading">Menú Principal</div>
                        <a class="nav-link" href="/admin/dashboard">
                            Inicio<div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            
                        </a>
                        
                       
                        <a class="nav-link" href="{{ route('gU') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Gestion de Usuarios
                        </a>

                        <a class="nav-link" href="{{ route('user_references.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-link"></i></div>
                            Gestión de Referencias de Usuario
                        </a>
                        
                       <a class="nav-link" href="{{ route('products.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Gestión de Productos
                        </a>
                        <a class="nav-link" href="{{ route('plans.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-layer-group"></i></div>
                            Gestión de Planes
                        </a>
                        <a class="nav-link" href="{{ route('user_plans.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-layer-group"></i></div>
                            Gestión de Planes de Usuarios
                        </a>
                        <a class="nav-link" href="{{ route('vouchers.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-invoice"></i></div>
                            Gestión de Comprobantes
                        </a>
                        <a class="nav-link" href="{{ route('change_plans.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-exchange-alt"></i></div>
                            Gestión de Comprobantes de Cambios de Plan
                        </a>

                        <a class="nav-link" href="{{ route('contacts.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i>
                            </div>
                            Gestión de Mensajes de Contacto
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">Configuración</div>
                        <a class="nav-link" href="{{route('cambiarCA')}}">
                            <div class="sb-nav-link-icon"><i class="fas fa-key"></i></div>
                            Cambiar Contraseña
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Bienvenido:</div>
                    <p>{{ auth()->user()->name }}</p>
                </div>
            </nav>
        </div>
        
          
                @yield('content')
                
          
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    
    <script>
        // Toggle sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const layoutSidenav = document.getElementById('layoutSidenav_nav');
            const layoutSidenavContent = document.getElementById('layoutSidenav_content');
            const body = document.body;
            
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (window.getComputedStyle(layoutSidenav).transform === 'matrix(1, 0, 0, 1, 0, 0)') {
                    layoutSidenav.style.transform = 'translateX(-225px)';
                    layoutSidenavContent.style.marginLeft = '0';
                } else {
                    layoutSidenav.style.transform = 'translateX(0)';
                    layoutSidenavContent.style.marginLeft = '225px';
                }
            });
            
            // Carrusel de imágenes
            const images = document.querySelectorAll('.hero-image');
            let currentIndex = 0;
            
            function changeImage() {
                images.forEach(img => img.classList.remove('active'));
                currentIndex = (currentIndex + 1) % images.length;
                images[currentIndex].classList.add('active');
            }
            
            setInterval(changeImage, 5000);
            
            // Mapa
            var map = L.map('contenedor-del-mapa').setView([-17.3936, -66.1570], 10);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Restablecer mapa
            document.getElementById('restablecerBtn').addEventListener('click', function() {
                const url = new URL(window.location.href);
                url.searchParams.delete('titulo');
                url.searchParams.delete('categoria');
                window.location.href = url.toString();
            });
        });
    </script>
</body>
</html>