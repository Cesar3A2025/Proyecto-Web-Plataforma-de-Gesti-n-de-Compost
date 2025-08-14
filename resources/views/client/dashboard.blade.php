<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Compostaje IoT - Villa Israel</title>
    <!-- CSS FILES -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    <link rel="preconnect" href="https://fonts.googleapis.com">



    <!-- <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet"> -->

    <!-- Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <!-- Swiper JS -->
    <!-- ------4-- -->
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="estilos.css">
    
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
    <!-- Barra de navegación mejorada -->
    <header id="mainHeader" class="bg-gradient-to-r from-primary to-green-800 text-white fixed w-full z-50">
        <div class="container mx-auto px-4">
            <nav class="flex justify-between items-center py-3 h-20">
                <!-- Logo -->
                <a href="#" class="flex items-center space-x-2 group">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6m12-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span
                        class="text-2xl font-bold group-hover:text-secondary transition-colors duration-300">Compostaje<span
                            class="text-secondary group-hover:text-white">IoT</span></span>
                </a>

                <!-- Menú Desktop -->
                <ul class="hidden md:flex items-center space-x-1">
                    <li><a href="#"
                            class="nav-link px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center group">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 mr-1 group-hover:rotate-12 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Inicio
                        </a></li>
                    <li><a href="#"
                            class="nav-link px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300">Proyecto</a>
                    </li>
                    <li><a href="#"
                            class="nav-link px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300">Nosotros</a>
                    </li>
                    <li><a href="#"
                            class="nav-link px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300">Contactanos</a>
                    </li>
                    <li> <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                        </form></li>
                
                </ul>

                <!-- Botón Hamburguesa -->
                <button id="menuBtn"
                    class="md:hidden p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition-all">
                    <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </nav>

            <!-- Menú Móvil -->
            <div id="mobileMenu"
                class="md:hidden hidden bg-white bg-opacity-10 backdrop-blur-lg rounded-lg overflow-hidden transition-all duration-300 transform origin-top">
                <ul class="space-y-1 py-2">
                    <li><a href="#"
                            class="block px-4 py-3 hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Inicio
                        </a></li>
                    <li><a href="#"
                            class="block px-4 py-3 hover:bg-white hover:bg-opacity-20 transition-all duration-300">Proyecto</a>
                    </li>
                    <li><a href="#"
                            class="block px-4 py-3 hover:bg-white hover:bg-opacity-20 transition-all duration-300">Tecnología</a>
                    </li>
                    <li><a href="#"
                            class="block px-4 py-3 hover:bg-white hover:bg-opacity-20 transition-all duration-300">Contacto</a>
                    </li>
                  
                </ul>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section pt-20 text-white">
        <!-- Imágenes del carrusel -->
        <div class="hero-image active" style="background-image: url('img/img1.jpg');"></div>
        <div class="hero-image" style="background-image: url('img/img2.jpg');"></div>
        <div class="hero-image" style="background-image: url('img/img3.jpg');"></div>

        <!-- Contenido sobrepuesto -->
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">PROTOTIPO DE SISTEMA DE COMPOSTAJE DOMÉSTICO CON
                    MONITOREO IOT</h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Mediante ESP32 y aplicación web para la OTB 'Villa
                    Israel'</p>
                <a href="#"
                    class="bg-primary hover:bg-secondary px-6 py-3 rounded-lg font-bold transition inline-block">Ver
                    demostración</a>
            </div>
        </div>
    </section>

    <!-- Sección de características -->
    <section class="container mx-auto px-4 py-16 bg-green-50 rounded-xl">
        <h2 class="text-3xl font-bold text-center mb-12 text-green-800">¿Por qué hacer Composta?</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Tarjeta 1: Importancia -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img src="https://images.unsplash.com/photo-1605000797499-95a51c5269ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Beneficios de la composta"
                    class="w-full h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-xl font-semibold mb-3 text-green-700">🌱 Reduce tu Huella Ecológica</h3>
                <p class="text-gray-700">
                    La composta convierte residuos orgánicos (como cáscaras de fruta o hojas secas) en abono natural,
                    reduciendo hasta un 50% los desechos en hogares y evitando emisiones de metano en vertederos.
                </p>
            </div>

            <!-- Tarjeta 2: Proceso -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img src="https://images.unsplash.com/photo-1589927986089-35812388d1f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Proceso de compostaje"
                    class="w-full h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-xl font-semibold mb-3 text-green-700">♻️ ¿Cómo se hace?</h3>
                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                    <li><strong>Materiales:</strong> Restos de comida, hojas secas, cáscaras de huevo.</li>
                    <li><strong>Evita:</strong> Carnes, lácteos o aceites.</li>
                    <li><strong>Proceso:</strong> Capas alternas de materia verde (nitrógeno) y marrón (carbono).</li>
                    <li><strong>Tiempo:</strong> 2 a 6 meses con riego y aireación.</li>
                </ul>
            </div>

            <!-- Tarjeta 3: Beneficios -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                    alt="Suelo fértil"
                    class="w-full h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-xl font-semibold mb-3 text-green-700">💡 Beneficios Clave</h3>
                <div class="space-y-3 text-gray-700">
                    <p><strong class="text-green-600">+ Fertilidad:</strong> Enriquece el suelo con nutrientes.</p>
                    <p><strong class="text-green-600">+ Ahorro:</strong> Reduce necesidad de químicos.</p>
                    <p><strong class="text-green-600">+ Biodiversidad:</strong> Atrae microorganismos beneficiosos.</p>
                </div>
            </div>
        </div>

        <!-- Llamado a la acción -->
        <div class="text-center mt-12">
            <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full transition-colors">
                ¡Descarga Guía Completa!
            </button>
        </div>
    </section>
    <main>
        <!-- Sección de Publicidades -->
        <section class="publicidades-section ">
            <div class="container mt-5">
                <h2 class="texto_negro text-center my-4 mb-5 ">Explora y Selecciona tus Servicios Ideales</h2>

                <!-- CARRUSEL DE SERVICIOS DESTACADOS -->
                <!-- CARRUSEL DE SERVICIOS DESTACADOS -->
                <div class="row">
                    
                </div>

                <!-- Servicios Publicados -->
                <!-- Botones para cambiar disposición -->
                <div class="d-flex justify-content-end my-3">
                    <button id="btn-horizontal" class="btn btn-outline-primary me-2">
                        <i class="bi bi-layout-text-sidebar-reverse"></i> Horizontal
                    </button>
                    <button id="btn-vertical" class="btn btn-outline-primary">
                        <i class="bi bi-layout-text-sidebar"></i> Vertical
                    </button>
                </div>

                <!--SERVICIOS PUBLICADOS-->
                <div class="container">
                    <div class="row mt-5" id="cards-container">
                        
                    </div>
                </div>

                <!-- Paginación -->
                <div class="drts-view-entities-footer mt-5">
    <nav aria-label="Paginación" class="d-flex justify-content-center">
        <ul id="pagination" class="pagination pagination-rounded pagination-lg shadow-sm"></ul>
    </nav>
</div>
            </div>
        </section>
        <!-- Sección de Servicios de Ubicacion -->
        <div class="row mt-5">
            <div class="card p-4 mb-4">
                <h2 class="texto_negro text-center mb-4 mt-4">Ubicación de los servicios publicados</h2>
                <div class="row">
                    <div class="row justify-content-center ">
                        <div class="col-md-8">
                            <div id="mi-card" class="card shadow-sm p-4 mb-4 ">
                                <h5 class="card-title text-center mb-4 text-white">Buscar servicios por:</h5>
                                <form method="GET" action="" id="busqueda-form">
                                    <div class="mb-3">
                                        <label for="titulo" class="form-label">Título de la Empresa</label>
                                        
                                    </div>
                                    <div class="mb-3">
                                        <label for="categoria" class="form-label">Categoría</label>
                                        
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary w-50">
                                            <i class="bi bi-search"></i> Buscar
                                        </button>
                                    </div>
                                </form>
                                <!-- Botón de restablecer filtros -->
                                <div class="text-center mt-3">
                                    <button id="restablecerBtn" class="btn-refresh">
                                        <i class="bi bi-arrow-clockwise"></i> Restablecer Mapa
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="mi-card" class="card bg-dark text-white">
                    <div class="card-body">
                        <p class="card-text text-center text-white">Visualiza las ubicaciones de los servicios publicados en el mapa interactivo.</p>
                        <!-- Contenedor para el mapa -->
                        <div id="contenedor-del-mapa" class="w-100 rounded" style="height: 400px;" aria-label="Mapa interactivo de las ubicaciones"></div>
                    </div>
                </div>

            </div>
        </div>


    </main>
    <!-- Footer Moderno sin Newsletter -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Columna 1: Logo y descripción -->
                <div class="footer-logo flex flex-col items-center md:items-start">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6m12-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-2xl font-bold">Compostaje<span class="text-secondary">IoT</span></span>
                    </div>
                    <p class="text-gray-400 mb-4 text-center md:text-left">Sistema inteligente para el monitoreo de
                        compostaje doméstico mediante tecnología IoT.</p>

                    <!-- Redes Sociales -->
                    <div class="footer-social flex space-x-4 mt-6">
                        <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Columna 2: Enlaces rápidos -->
                <div class="footer-column">
                    <h3 class="text-xl font-semibold mb-4 text-white">Enlaces Rápidos</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="footer-link text-gray-400">Inicio</a></li>
                        <li><a href="#" class="footer-link text-gray-400">Proyecto</a></li>
                        <li><a href="#" class="footer-link text-gray-400">Tecnología</a></li>
                        <li><a href="#" class="footer-link text-gray-400">Equipo</a></li>
                        <li><a href="#" class="footer-link text-gray-400">Blog</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Contacto -->
                <div class="footer-column">
                    <h3 class="text-xl font-semibold mb-4 text-white">Contacto</h3>
                    <ul class="space-y-3 footer-contact">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-secondary mt-1"></i>
                            <span class="text-gray-400">Av. Villa Israel #123, La Paz, Bolivia</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-phone-alt text-secondary"></i>
                            <span class="text-gray-400">+591 12345678</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-secondary"></i>
                            <span class="text-gray-400">info@compostajeiot.com</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-clock text-secondary"></i>
                            <span class="text-gray-400">Lun-Vie: 8:00 - 18:00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Derechos de autor -->
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500">
                <p>&copy; 2023 Sistema de Compostaje IoT - Villa Israel. Todos los derechos reservados.</p>
                <div class="flex flex-wrap justify-center space-x-6 mt-4">
                    <a href="#" class="text-gray-500 hover:text-tertiary">Términos de Servicio</a>
                    <a href="#" class="text-gray-500 hover:text-tertiary">Política de Privacidad</a>
                    <a href="#" class="text-gray-500 hover:text-tertiary">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts unificados -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Control del menú móvil
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');

            menuBtn.addEventListener('click', function() {
                const isOpen = mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', !isOpen);

                if (!isOpen) {
                    menuIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                } else {
                    menuIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />';
                }
            });

            // Cerrar menú al hacer clic en enlace
            document.querySelectorAll('#mobileMenu a').forEach(item => {
                item.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    menuBtn.setAttribute('aria-expanded', 'false');
                    menuIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />';
                });
            });

            // Control del header al hacer scroll
            const header = document.getElementById('mainHeader');
            let lastScroll = 0;
            const scrollThreshold = 100;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;

                if (currentScroll <= 10) {
                    // Parte superior - resetear
                    header.classList.remove('hide', 'scrolled');
                } else if (currentScroll > scrollThreshold) {
                    // Cambiar estilo
                    header.classList.add('scrolled');

                    // Scroll hacia abajo
                    if (currentScroll > lastScroll) {
                        header.classList.add('hide');
                    }
                    // Scroll hacia arriba
                    else {
                        header.classList.remove('hide');
                    }
                }

                lastScroll = currentScroll;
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
        });
    </script>
    <!-- -----------5 -->
    <script>
        document.getElementById('restablecerBtn').addEventListener('click', function() {
            // Eliminar los parámetros de la URL (filtros)
            const url = new URL(window.location.href);
            url.searchParams.delete('titulo');
            url.searchParams.delete('categoria');

            // Redirigir a la misma página sin los parámetros
            window.location.href = url.toString();

            // Desplazar al mapa después de la recarga de la página
            // Esto solo sucederá si el usuario hace clic en el botón "Restablecer Mapa"
            localStorage.setItem('scrollToMap', 'true');
        });

        // Usar un evento para hacer scroll hacia la sección del mapa
        window.addEventListener('load', function() {
            // Verificar si la página fue recargada desde el botón "Restablecer Mapa"
            if (localStorage.getItem('scrollToMap') === 'true') {
                const mapa = document.getElementById('contenedor-del-mapa');
                if (mapa) {
                    mapa.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Eliminar la marca después de desplazar
                localStorage.removeItem('scrollToMap');
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inicializar el mapa
            var map = L.map('contenedor-del-mapa').setView([-17.3936, -66.1570], 10);

            // Agregar capa base
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Obtener las publicidades filtradas
          

            // Agregar marcadores al mapa
            publicidades_mapa.forEach(function(publicidad) {
                var latitud = publicidad.ubicacion_latitud;
                var longitud = publicidad.ubicacion_longitud;
                var imagenLogotipo = publicidad.imagen_logotipo;

                var customIcon = L.divIcon({
                    html: `<img src="${imagenLogotipo}" alt="Logotipo" style="width:40px; height:40px; border-radius:50%;">`,
                    className: 'custom-marker',
                    iconSize: [50, 50]
                });

                L.marker([latitud, longitud], {
                        icon: customIcon
                    })
                    .addTo(map)
                    .bindPopup(`
                <div style="text-align: center;">
                <strong><a href="https://www.google.com/maps?q=${latitud},${longitud}" target="_blank"><h6 class="text-center text-danger">${publicidad.titulo}</h6></a></strong>
                <p style="color: black; font-size: 12px;">Categoría: ${publicidad.categoria_nombre}</p>
                </div>
            `);
            });

            // Control de scroll al mapa
            if (localStorage.getItem('scrollToMap') === 'true') {
                document.querySelector('#contenedor-del-mapa').scrollIntoView({
                    behavior: 'smooth'
                });
                localStorage.removeItem('scrollToMap');
            }

            // Validar campos del formulario antes de enviar
            document.querySelector('#busqueda-form').addEventListener('submit', function(event) {
                const tituloInput = document.querySelector('#titulo').value.trim();
                const categoriaInput = document.querySelector('#categoria').value.trim();

                if (!tituloInput && !categoriaInput) {
                    event.preventDefault();
                    alert('Por favor, ingrese al menos un filtro para realizar la búsqueda.');
                    return;
                }

                // Almacenar estado para scroll
                localStorage.setItem('scrollToMap', 'true');
            });
        });
    </script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const swiper = new Swiper('.mySwiper', {
                slidesPerView: 1,
                spaceBetween: 10,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                autoplay: {
                    delay: 3000, // Tiempo en milisegundos entre cada cambio de diapositiva
                    disableOnInteraction: false, // El carrusel sigue funcionando incluso cuando el usuario interactúa
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 40,
                    },
                },
            });
        });
    </script>

    <script>
        document.querySelectorAll('.rating-container').forEach(container => {
            const stars = container.querySelectorAll('.star');
            const ratingValue = container.querySelector('.rating-value');
            let currentRating = parseInt(ratingValue.textContent); // Convertimos a número entero

            stars.forEach((star, index) => {
                const starIndex = index + 1; // Índices de las estrellas (1 a 5)

                // Evento al pasar el mouse (hover)
                star.addEventListener('mouseover', () => {
                    updateStars(container, starIndex);
                });

                // Evento al salir del hover
                star.addEventListener('mouseout', () => {
                    updateStars(container, currentRating);
                });

                // Evento al hacer clic
                star.addEventListener('click', () => {
                    currentRating = starIndex;
                    ratingValue.textContent = currentRating; // Mostramos el número entero
                    updateStars(container, currentRating);

                    // Aquí puedes enviar el valor actualizado al servidor (opcional)
                    // fetch('/ruta/guardar-calificacion', { method: 'POST', body: JSON.stringify({ id: container.id, rating: currentRating }) });
                });
            });

            function updateStars(container, rating) {
                const stars = container.querySelectorAll('.star');
                stars.forEach((star, index) => {
                    star.textContent = index < rating ? '★' : '☆';
                });
            }
        });
    </script>
    <script>
        const btnHorizontal = document.getElementById('btn-horizontal');
        const btnVertical = document.getElementById('btn-vertical');
        const cardsContainer = document.getElementById('cards-container');

        // Asegurarse de que la disposición inicial sea vertical
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-4', 'col-md-6')); // Disposición vertical
            cards.forEach(card => card.classList.remove('col-lg-12')); // Remover clase horizontal
        });

        // Cambiar a disposición horizontal
        btnHorizontal.addEventListener('click', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-12')); // Disposición horizontal
            cards.forEach(card => card.classList.remove('col-lg-4', 'col-md-6')); // Remover clases de vertical
        });

        // Cambiar a disposición vertical
        btnVertical.addEventListener('click', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-4', 'col-md-6')); // Disposición vertical
            cards.forEach(card => card.classList.remove('col-lg-12')); // Remover clase horizontal
        });
    </script>
    <script>
    // Puedes definir estos valores dinámicamente
    const urlParams = new URLSearchParams(window.location.search);
    const currentPage = parseInt(urlParams.get('page')) || 1;
    const totalPages = 10; // Cambia esto al total real de páginas

    const pagination = document.getElementById('pagination');

    function createPageItem(page, label, isActive = false, isDisabled = false) {
        const li = document.createElement('li');
        li.className = 'page-item' + (isActive ? ' active' : '') + (isDisabled ? ' disabled' : '');
        
        const a = document.createElement('a');
        a.className = 'page-link border-0 rounded-circle';
        a.setAttribute('aria-label', label);

        if (isDisabled) {
            a.classList.add('bg-light', 'text-muted');
            a.href = '#';
        } else {
            a.classList.add(isActive ? 'bg-primary' : 'bg-light');
            a.classList.add(isActive ? 'text-white' : 'text-dark');
            a.href = '?page=' + page;
        }

        if (label === 'Anterior') {
            a.innerHTML = '<i class="fas fa-chevron-left"></i>';
        } else if (label === 'Siguiente') {
            a.innerHTML = '<i class="fas fa-chevron-right"></i>';
        } else {
            a.textContent = page;
        }

        li.appendChild(a);
        return li;
    }

    // Botón Anterior
    pagination.appendChild(createPageItem(currentPage - 1, 'Anterior', false, currentPage === 1));

    // Números de página
    for (let i = 1; i <= totalPages; i++) {
        pagination.appendChild(createPageItem(i, i.toString(), i === currentPage));
    }

    // Botón Siguiente
    pagination.appendChild(createPageItem(currentPage + 1, 'Siguiente', false, currentPage === totalPages));
</script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- Bootstrap JavaScript desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <!-- <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/bootstrap.min.js"></script> -->
</body>

</html>