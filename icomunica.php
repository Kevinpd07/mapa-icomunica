<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Conexiones IComunica</title>
    <script src="cloudflare.com-ajax-libs-three.js-r128-three.min.js"></script>
    <script src="cdn.jsdelivr.net-npm-three@0.128.0-examples-js-controls-OrbitControls.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes glow {
            from {
                text-shadow: 0 0 5px #fff, 0 0 10px #fff, 0 0 15px #64c8ff, 0 0 20px #64c8ff;
            }

            to {
                text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #2196f3, 0 0 40px #2196f3;
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0% {
                opacity: 0.7;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0.7;
            }
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0.2;
            }

            50% {
                opacity: 1;
            }
        }

        .glow-text {
            animation: glow 2s ease-in-out infinite alternate;
        }

        .spinner {
            border: 4px solid rgba(100, 200, 255, 0.3);
            border-top: 4px solid #64c8ff;
            animation: spin 1s linear infinite;
        }

        .status-dot.active {
            animation: pulse 1.5s infinite;
        }

        .star {
            animation: twinkle var(--duration, 5s) infinite var(--delay, 0s);
        }

        .globe-container {
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(100, 200, 255, 0.2);
            backdrop-filter: blur(5px);
        }

        .panel {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
        }

        .stats-card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(0, 200, 255, 0.25);
        }

        .stat-item {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 150, 255, 0.3);
        }

        .control-btn {
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .control-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .control-btn:active {
            transform: translateY(1px);
        }

        .map-overlay {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark-blue': '#0c1445',
                        'mid-blue': '#1a237e',
                        'light-blue': '#283593',
                        'accent-blue': '#64c8ff',
                        'panel-bg': 'rgba(0, 10, 20, 0.8)',
                        'stats-bg': 'rgba(0, 30, 60, 0.65)',
                        'stat-hover': 'rgba(0, 50, 100, 0.45)',
                        'connection-bg': 'rgba(0, 20, 40, 0.55)'
                    },
                    backgroundImage: {
                        'gradient-blue': 'linear-gradient(135deg, #0c1445, #1a237e, #283593)',
                        'gradient-btn': 'linear-gradient(to right, #1a2980, #26d0ce)',
                        'gradient-btn-active': 'linear-gradient(to right, #11998e, #38ef7d)'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gradient-blue text-white min-h-screen overflow-x-hidden flex justify-center items-start p-5">
    <!-- Fondo de estrellas -->
    <div class="stars fixed top-0 left-0 w-full h-full pointer-events-none z-1" id="stars"></div>

    <div class="container relative w-full max-w-[1400px] flex flex-col gap-5 z-10">
        <header class="text-center p-5 z-20 bg-[rgba(0,10,30,0.3)] rounded-xl shadow-[0_10px_30px_rgba(0,0,0,0.4)] border border-white/15">
            <h1 class="text-3xl md:text-4xl font-bold mb-2 text-white glow-text">
                <i class="fas fa-globe-americas mr-2"></i> Mapa de Conexiones IComunica
            </h1>
            <p class="text-lg opacity-90 max-w-3xl mx-auto">
                Visualización en tiempo real de conexiones en una esfera interactiva - Actualizando cada 5 segundos
            </p>
        </header>

        <!-- Contenido principal -->
        <div class="main-content flex flex-col gap-5">
            <!-- Fila 1: Globo -->
            <div class="content-row flex w-full">
                <div class="globe-container relative rounded-2xl overflow-hidden bg-[rgba(0,10,30,0.2)] h-[70vh] min-h-[500px] w-full">
                    <div id="globe" class="absolute top-0 left-0 w-full h-full"></div>
                </div>
            </div>

            <!-- Fila 2: Paneles y leyenda -->
            <div class="content-row flex flex-col md:flex-row w-full gap-5">
                <!-- Paneles laterales -->
                <div class="side-panels flex flex-col gap-5 min-w-[350px] w-full md:w-auto">
                    <!-- Panel de actividad global -->
                    <div class="panel bg-panel-bg rounded-xl p-5 flex flex-col gap-4">
                        <div class="panel-header flex justify-between items-center mb-3">
                            <h2 class="text-xl font-semibold text-accent-blue flex items-center gap-2">
                                <i class="fas fa-fire"></i> Actividad Global
                            </h2>
                            <div class="connection-badge flex items-center gap-1 text-sm bg-[rgba(100,200,255,0.2)] px-3 py-1 rounded-full">
                                <i class="fas fa-sync-alt fa-spin"></i>
                                <span>Actualizando...</span>
                            </div>
                        </div>

                        <div class="stats-card bg-stats-bg rounded-xl p-4">
                            <div class="stats-grid grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="stat-item bg-stat-hover p-3 rounded-xl text-center transition-all">
                                    <div class="stat-value text-3xl font-bold text-accent-blue my-1" id="total-connections">0</div>
                                    <div class="stat-label text-sm opacity-80">Conexiones totales</div>
                                </div>
                                <div class="stat-item bg-stat-hover p-3 rounded-xl text-center transition-all">
                                    <div class="stat-value text-3xl font-bold text-accent-blue my-1" id="unique-countries">0</div>
                                    <div class="stat-label text-sm opacity-80">Países</div>
                                </div>
                                <div class="stat-item bg-stat-hover p-3 rounded-xl text-center transition-all">
                                    <div class="stat-value text-3xl font-bold text-accent-blue my-1" id="max-connections">0</div>
                                    <div class="stat-label text-sm opacity-80">Máx. conexiones</div>
                                </div>
                                <div class="stat-item bg-stat-hover p-3 rounded-xl text-center transition-all">
                                    <div class="stat-value text-3xl font-bold text-accent-blue my-1" id="active-ips">0</div>
                                    <div class="stat-label text-sm opacity-80">IPs activas</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel de últimas conexiones -->
                    <div class="panel bg-panel-bg rounded-xl p-5 flex flex-col gap-4">
                        <h2 class="text-xl font-semibold text-accent-blue flex items-center gap-2">
                            <i class="fas fa-list"></i> Últimas conexiones
                        </h2>
                        <div class="connection-list bg-connection-bg rounded-xl p-3 max-h-[200px] overflow-y-auto" id="connection-list">
                            <div class="loading flex flex-col justify-center items-center gap-4 h-full">
                                <div class="spinner w-10 h-10 rounded-full"></div>
                                <div>Cargando datos...</div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel de controles -->
                    <div class="panel bg-panel-bg rounded-xl p-5 flex flex-col gap-4">
                        <h2 class="text-xl font-semibold text-accent-blue flex items-center gap-2">
                            <i class="fas fa-sliders-h"></i> Controles
                        </h2>
                        <div class="controls flex gap-2 flex-wrap">
                            <button id="auto-rotate-btn" class="control-btn flex-1 px-4 py-3 bg-gradient-btn text-white font-bold rounded-lg flex items-center justify-center gap-2 active">
                                <i class="fas fa-sync"></i> Rotar
                            </button>
                            <button id="heat-btn" class="control-btn flex-1 px-4 py-3 bg-gradient-btn text-white font-bold rounded-lg flex items-center justify-center gap-2 active">
                                <i class="fas fa-fire"></i> Calor
                            </button>
                            <button id="refresh-btn" class="control-btn flex-1 px-4 py-3 bg-gradient-btn text-white font-bold rounded-lg flex items-center justify-center gap-2">
                                <i class="fas fa-sync-alt"></i> Actualizar
                            </button>
                        </div>
                        <div class="status-indicator flex items-center gap-2 mt-3 p-2 bg-stats-bg rounded-lg text-sm">
                            <div class="status-dot w-3 h-3 rounded-full bg-green-500 active" id="status-dot"></div>
                            <span id="status-text">Conectando a la API...</span>
                        </div>
                        <div class="timestamp text-center text-sm opacity-70 mt-3">
                            Última actualización: <span id="last-update">--:--:--</span>
                        </div>
                    </div>
                </div>

                <!-- Leyenda -->
                <div class="map-overlay bg-[rgba(0,10,20,0.85)] rounded-xl p-4 mt-5 md:mt-0">
                    <h3 class="text-lg font-semibold text-accent-blue mb-3 flex items-center gap-2">
                        <i class="fas fa-layer-group"></i> Leyenda
                    </h3>
                    <div class="legend-item flex items-center my-2">
                        <div class="legend-color w-6 h-4 mr-3 rounded-sm" style="background: rgba(0, 0, 255, 0.5);"></div>
                        <span>Baja actividad</span>
                    </div>
                    <div class="legend-item flex items-center my-2">
                        <div class="legend-color w-6 h-4 mr-3 rounded-sm" style="background: rgba(0, 255, 255, 0.5);"></div>
                        <span>Actividad media</span>
                    </div>
                    <div class="legend-item flex items-center my-2">
                        <div class="legend-color w-6 h-4 mr-3 rounded-sm" style="background: rgba(0, 255, 0, 0.5);"></div>
                        <span>Alta actividad</span>
                    </div>
                    <div class="legend-item flex items-center my-2">
                        <div class="legend-color w-6 h-4 mr-3 rounded-sm" style="background: rgba(255, 255, 0, 0.5);"></div>
                        <span>Muy alta actividad</span>
                    </div>
                    <div class="legend-item flex items-center my-2">
                        <div class="legend-color w-6 h-4 mr-3 rounded-sm" style="background: rgba(255, 0, 0, 0.5);"></div>
                        <span>Máxima actividad</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let scene, camera, renderer, controls;
        let globe, heatPoints = [];
        let currentData = [];
        let autoRotate = true;
        let showHeat = true;
        let refreshInterval;
        let globeContainer;

        // Inicializar la escena Three.js
        function init() {
            // Obtener el contenedor del globo
            globeContainer = document.querySelector('.globe-container');

            // Crear la escena
            scene = new THREE.Scene();
            scene.background = new THREE.Color(0x0c1445);
            scene.fog = new THREE.Fog(0x0c1445, 10, 30);

            // Crear la cámara
            camera = new THREE.PerspectiveCamera(
                60,
                globeContainer.clientWidth / globeContainer.clientHeight,
                0.1,
                1000
            );
            camera.position.z = 25;

            // Crear el renderizador
            renderer = new THREE.WebGLRenderer({
                antialias: true,
                alpha: true
            });

            // Ajustar tamaño al contenedor
            renderer.setSize(globeContainer.clientWidth, globeContainer.clientHeight);
            renderer.setPixelRatio(window.devicePixelRatio);
            document.getElementById('globe').appendChild(renderer.domElement);

            // Añadir controles de órbita
            controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;
            controls.autoRotate = autoRotate;
            controls.autoRotateSpeed = 1;

            // Añadir iluminación
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
            scene.add(ambientLight);

            const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
            directionalLight.position.set(5, 3, 5);
            scene.add(directionalLight);

            const pointLight = new THREE.PointLight(0x64c8ff, 1, 50);
            pointLight.position.set(5, 5, 5);
            scene.add(pointLight);

            // Crear la esfera (globo terráqueo)
            createGlobe();

            // Crear estrellas de fondo
            createStars();

            // Iniciar animación
            animate();

            // Manejar redimensionamiento
            window.addEventListener('resize', onWindowResize, false);

            // Cargar datos iniciales
            fetchData();

            // Configurar intervalo para actualizar cada 5 segundos
            refreshInterval = setInterval(fetchData, 5000);
        }

        // Crear el globo terráqueo
        function createGlobe() {
            // Crear la geometría de la esfera
            const geometry = new THREE.SphereGeometry(10, 64, 64);

            // Cargar textura de la Tierra
            const textureLoader = new THREE.TextureLoader();
            const texture = textureLoader.load('https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_atmos_2048.jpg');
            const bumpMap = textureLoader.load('https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_normal_2048.jpg');
            const specularMap = textureLoader.load('https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_specular_2048.jpg');

            // Crear material
            const material = new THREE.MeshPhongMaterial({
                map: texture,
                bumpMap: bumpMap,
                bumpScale: 0.05,
                specularMap: specularMap,
                specular: new THREE.Color(0x333333),
                shininess: 5
            });

            // Crear la esfera
            globe = new THREE.Mesh(geometry, material);
            scene.add(globe);

            // Añadir nubes
            const cloudsGeometry = new THREE.SphereGeometry(10.05, 64, 64);
            const cloudsMaterial = new THREE.MeshPhongMaterial({
                map: textureLoader.load('https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_clouds_1024.png'),
                transparent: true,
                opacity: 0.4
            });

            const clouds = new THREE.Mesh(cloudsGeometry, cloudsMaterial);
            scene.add(clouds);
        }

        // Crear estrellas de fondo
        function createStars() {
            const starsContainer = document.getElementById('stars');
            for (let i = 0; i < 200; i++) {
                const star = document.createElement('div');
                star.classList.add('star');
                star.style.width = `${Math.random() * 3}px`;
                star.style.height = star.style.width;
                star.style.left = `${Math.random() * 100}%`;
                star.style.top = `${Math.random() * 100}%`;
                star.style.setProperty('--duration', `${Math.random() * 5 + 3}s`);
                star.style.setProperty('--delay', `${Math.random() * 5}s`);
                starsContainer.appendChild(star);
            }
        }

        // Actualizar el mapa con nuevos datos
        function updateMap(data) {
            // Eliminar puntos antiguos
            heatPoints.forEach(point => scene.remove(point));
            heatPoints = [];

            // Filtrar puntos con coordenadas válidas (excluir (0,0))
            const filteredData = data.filter(item => item.lat !== 0 && item.lon !== 0);

            // Crear nuevos puntos
            filteredData.forEach(item => {
                // Convertir lat/lon a coordenadas 3D
                const lat = item.lat * Math.PI / 180;
                const lon = -item.lon * Math.PI / 180;
                const radius = 10.1;

                // Calcular posición en la esfera
                const x = radius * Math.cos(lat) * Math.cos(lon);
                const y = radius * Math.sin(lat);
                const z = radius * Math.cos(lat) * Math.sin(lon);

                // Crear geometría del punto
                const pointSize = Math.min(0.1 + item.connections * 0.05, 0.5);
                const geometry = new THREE.SphereGeometry(pointSize, 16, 16);

                // Asignar color basado en conexiones
                let color;
                if (item.connections === 1) color = new THREE.Color(0x4287f5);
                else if (item.connections <= 3) color = new THREE.Color(0x42f5ef);
                else if (item.connections <= 6) color = new THREE.Color(0x42f56e);
                else color = new THREE.Color(0xf54242);

                const material = new THREE.MeshBasicMaterial({
                    color: color,
                    transparent: true,
                    opacity: showHeat ? 0.8 : 0
                });

                // Crear el punto
                const point = new THREE.Mesh(geometry, material);
                point.position.set(x, y, z);

                // Añadir a la escena y a la lista
                scene.add(point);
                heatPoints.push(point);
            });
        }

        // Obtener datos de la API
        async function fetchData() {
            try {
                updateStatus('Conectando a la API...', 'connecting');

                // Usar tu API real
                const response = await fetch('http://192.168.6.63/mapa/data.php');
                if (!response.ok) throw new Error('Error en la respuesta de la API');

                const data = await response.json();
                currentData = data;

                updateMap(currentData);
                updateStats(currentData);
                updateConnectionList(currentData);
                updateStatus('Datos actualizados', 'success');

                // Actualizar marca de tiempo
                const now = new Date();
                document.getElementById('last-update').textContent =
                    now.toLocaleTimeString();
            } catch (error) {
                console.error('Error al obtener datos:', error);
                updateStatus('Error al obtener datos', 'error');
            }
        }

        // Actualizar estadísticas
        function updateStats(data) {
            // Total de conexiones
            const totalConnections = data.reduce((sum, item) => sum + item.connections, 0);
            document.getElementById('total-connections').textContent = totalConnections;

            // Países únicos
            const uniqueCountries = new Set(data.map(item => {
                // Extraer código de país si está disponible
                const parts = item.country.split(', ');
                return parts.length > 1 ? parts[1] : item.country;
            }).filter(country => country.length === 2)); // Filtrar solo códigos de 2 letras

            document.getElementById('unique-countries').textContent = uniqueCountries.size;

            // Máximo de conexiones
            const maxConnections = Math.max(...data.map(item => item.connections));
            document.getElementById('max-connections').textContent = maxConnections;

            // IPs activas
            document.getElementById('active-ips').textContent = data.length;
        }

        // Actualizar lista de conexiones
        function updateConnectionList(data) {
            const listElement = document.getElementById('connection-list');
            listElement.innerHTML = '';

            // Ordenar por timestamp (más recientes primero)
            const sortedData = [...data].sort((a, b) => b.timestamp - a.timestamp);

            // Tomar los últimos 8 elementos
            sortedData.slice(0, 8).forEach(item => {
                const connectionItem = document.createElement('div');
                connectionItem.className = 'connection-item flex justify-between items-center py-2 px-3 border-b border-white/10 last:border-b-0 hover:bg-[rgba(100,200,255,0.1)] transition-colors';

                // Convertir timestamp a hora legible
                const date = new Date(item.timestamp * 1000);
                const timeString = date.toLocaleTimeString();

                // Extraer el código de país si está disponible
                let countryCode = item.country;
                const countryParts = item.country.split(', ');
                if (countryParts.length > 1 && countryParts[1].length === 2) {
                    countryCode = countryParts[1];
                }

                connectionItem.innerHTML = `
                    <div>
                        <div class="connection-ip font-bold text-accent-blue">${item.ip}</div>
                        <div class="connection-location text-sm opacity-90">${countryCode} • ${timeString}</div>
                    </div>
                    <div class="connection-count bg-[rgba(100,200,255,0.25)] px-3 py-1 rounded-full font-bold min-w-[30px] text-center text-sm">${item.connections}</div>
                `;

                listElement.appendChild(connectionItem);
            });
        }

        // Actualizar estado de conexión
        function updateStatus(message, status) {
            const statusText = document.getElementById('status-text');
            const statusDot = document.getElementById('status-dot');

            statusText.innerHTML = message;

            // Limpiar clases anteriores
            statusDot.className = 'status-dot w-3 h-3 rounded-full';

            if (status === 'success') {
                statusDot.classList.add('bg-green-500', 'active');
            } else if (status === 'error') {
                statusDot.classList.add('bg-red-500');
            } else if (status === 'connecting') {
                statusDot.classList.add('bg-green-500', 'active');
            }
        }

        // Inicializar controles
        function initControls() {
            // Botón de rotación automática
            document.getElementById('auto-rotate-btn').addEventListener('click', () => {
                autoRotate = !autoRotate;
                controls.autoRotate = autoRotate;

                const btn = document.getElementById('auto-rotate-btn');
                btn.classList.toggle('bg-gradient-btn-active', autoRotate);
                btn.classList.toggle('bg-gradient-btn', !autoRotate);
                btn.classList.toggle('shadow-[0_0_15px_rgba(56,239,125,0.5)]', autoRotate);
                btn.innerHTML = autoRotate ?
                    '<i class="fas fa-sync"></i> Rotar' :
                    '<i class="fas fa-ban"></i> Rotar';
            });

            // Botón de mostrar calor
            document.getElementById('heat-btn').addEventListener('click', () => {
                showHeat = !showHeat;

                // Actualizar opacidad de todos los puntos
                heatPoints.forEach(point => {
                    point.material.opacity = showHeat ? 0.8 : 0;
                });

                const btn = document.getElementById('heat-btn');
                btn.classList.toggle('bg-gradient-btn-active', showHeat);
                btn.classList.toggle('bg-gradient-btn', !showHeat);
                btn.classList.toggle('shadow-[0_0_15px_rgba(56,239,125,0.5)]', showHeat);
            });

            // Botón de actualización
            document.getElementById('refresh-btn').addEventListener('click', () => {
                fetchData();
            });
        }

        // Manejar redimensionamiento de ventana
        function onWindowResize() {
            // Obtener dimensiones actuales del contenedor
            const width = globeContainer.clientWidth;
            const height = globeContainer.clientHeight;

            // Actualizar el tamaño del renderizador
            renderer.setSize(width, height);

            // Actualizar la relación de aspecto de la cámara
            camera.aspect = width / height;
            camera.updateProjectionMatrix();

            // Centrar el canvas dentro del contenedor
            renderer.domElement.style.position = 'absolute';
            renderer.domElement.style.left = '0';
            renderer.domElement.style.top = '0';
        }

        // Función de animación
        function animate() {
            requestAnimationFrame(animate);
            controls.update();
            renderer.render(scene, camera);
        }

        // Iniciar la aplicación cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', () => {
            init();
            initControls();
        });
    </script>
</body>

</html>