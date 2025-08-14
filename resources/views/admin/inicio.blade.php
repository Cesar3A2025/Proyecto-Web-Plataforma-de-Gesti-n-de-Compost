@extends('admin.dashboard')
@section('content')
 <div id="layoutSidenav_content" class="p-3">
            <main class="main-content">
                <!-- Hero Section -->
                <section class="hero-section text-white">
                    <div class="hero-image active" style="background-image: url('img/img1.jpg');"></div>
                    <div class="hero-image" style="background-image: url('img/img2.jpg');"></div>
                    <div class="hero-image" style="background-image: url('img/img3.jpg');"></div>
                    
                    <div class="relative z-10 h-full flex items-center justify-center">
                        <div class="container mx-auto px-4 text-center">
                            <h1 class="text-4xl md:text-5xl font-bold mb-6">PROTOTIPO DE SISTEMA DE COMPOSTAJE DOMÉSTICO CON MONITOREO IOT</h1>
                            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Mediante ESP32 y aplicación web para la OTB 'Villa Israel'</p>
                            <a href="#" class="bg-primary hover:bg-secondary px-6 py-3 rounded-lg font-bold transition inline-block">Ver demostración</a>
                        </div>
                    </div>
                </section>
                
                <!-- Sección de características -->
                <section class="container mx-auto px-4 py-16 bg-green-50 rounded-xl">
                    <h2 class="text-3xl font-bold text-center mb-12 text-green-800">¿Por qué hacer Composta?</h2>
                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Tarjeta 1 -->
                        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                            <img src="https://images.unsplash.com/photo-1605000797499-95a51c5269ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                alt="Beneficios de la composta"
                                class="w-full h-48 object-cover rounded-t-lg mb-4">
                            <h3 class="text-xl font-semibold mb-3 text-green-700">🌱 Reduce tu Huella Ecológica</h3>
                            <p class="text-gray-700">
                                La composta convierte residuos orgánicos en abono natural, reduciendo hasta un 50% los desechos en hogares.
                            </p>
                        </div>
                        
                        <!-- Tarjeta 2 -->
                        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                            <img src="https://images.unsplash.com/photo-1589927986089-35812388d1f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                alt="Proceso de compostaje"
                                class="w-full h-48 object-cover rounded-t-lg mb-4">
                            <h3 class="text-xl font-semibold mb-3 text-green-700">♻️ ¿Cómo se hace?</h3>
                            <ul class="list-disc pl-5 text-gray-700 space-y-2">
                                <li><strong>Materiales:</strong> Restos de comida, hojas secas, cáscaras de huevo.</li>
                                <li><strong>Evita:</strong> Carnes, lácteos o aceites.</li>
                            </ul>
                        </div>
                        
                        <!-- Tarjeta 3 -->
                        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                            <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                alt="Suelo fértil"
                                class="w-full h-48 object-cover rounded-t-lg mb-4">
                            <h3 class="text-xl font-semibold mb-3 text-green-700">💡 Beneficios Clave</h3>
                            <div class="space-y-3 text-gray-700">
                                <p><strong class="text-green-600">+ Fertilidad:</strong> Enriquece el suelo con nutrientes.</p>
                                <p><strong class="text-green-600">+ Ahorro:</strong> Reduce necesidad de químicos.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-12">
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full transition-colors">
                            ¡Descarga Guía Completa!
                        </button>
                    </div>
                </section>
                
                <!-- Sección de servicios -->
                <section class="publicidades-section">
                    <div class="container mt-5">
                        <h2 class="text-center my-4 mb-5">Explora y Selecciona tus Servicios Ideales</h2>
                        
                        <!-- Contenedor de servicios -->
                        <div class="container">
                            <div class="row mt-5" id="cards-container">
                                <!-- Aquí irían las tarjetas de servicios -->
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
                
                <!-- Sección de mapa -->
                <div class="row mt-5">
                    <div class="card p-4 mb-4">
                        <h2 class="text-center mb-4 mt-4">Ubicación de los servicios publicados</h2>
                        <div class="row">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="card shadow-sm p-4 mb-4">
                                        <h5 class="card-title text-center mb-4">Buscar servicios por:</h5>
                                        <form method="GET" action="" id="busqueda-form">
                                            <div class="mb-3">
                                                <label for="titulo" class="form-label">Título de la Empresa</label>
                                                <input type="text" class="form-control" id="titulo">
                                            </div>
                                            <div class="mb-3">
                                                <label for="categoria" class="form-label">Categoría</label>
                                                <select class="form-select" id="categoria">
                                                    <option value="">Seleccione una categoría</option>
                                                </select>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary w-50">
                                                    <i class="bi bi-search"></i> Buscar
                                                </button>
                                            </div>
                                        </form>
                                        <div class="text-center mt-3">
                                            <button id="restablecerBtn" class="btn-refresh">
                                                <i class="bi bi-arrow-clockwise"></i> Restablecer Mapa
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card bg-dark text-white">
                            <div class="card-body">
                                <p class="card-text text-center text-white">Visualiza las ubicaciones de los servicios publicados en el mapa interactivo.</p>
                                <div id="contenedor-del-mapa" class="w-100 rounded" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            
            <!-- Footer -->
            <footer class="bg-gray-900 text-white pt-16 pb-8">
                <div class="container mx-auto px-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Columna 1 -->
                        <div class="footer-logo flex flex-col items-center md:items-start">
                            <div class="flex items-center space-x-2 mb-4">
                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6m12-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold">Compostaje<span class="text-secondary">IoT</span></span>
                            </div>
                            <p class="text-gray-400 mb-4 text-center md:text-left">Sistema inteligente para el monitoreo de compostaje doméstico mediante tecnología IoT.</p>
                            
                            <div class="footer-social flex space-x-4 mt-6">
                                <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-icon text-gray-400 hover:text-tertiary text-xl"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        
                        <!-- Columna 2 -->
                        <div class="footer-column">
                            <h3 class="text-xl font-semibold mb-4 text-white">Enlaces Rápidos</h3>
                            <ul class="space-y-2">
                                <li><a href="#" class="footer-link text-gray-400">Inicio</a></li>
                                <li><a href="#" class="footer-link text-gray-400">Proyecto</a></li>
                                <li><a href="#" class="footer-link text-gray-400">Tecnología</a></li>
                            </ul>
                        </div>
                        
                        <!-- Columna 3 -->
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
                            </ul>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500">
                        <p>&copy; 2023 Sistema de Compostaje IoT - Villa Israel. Todos los derechos reservados.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    @endsection