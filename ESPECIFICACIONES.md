================================================================================
ESPECIFICACIONES Y RESUMEN DEL PROYECTO
Mapa de Conexiones IComunica
================================================================================

RESUMEN DEL PROYECTO
================================================================================

Nombre: Mapa de Conexiones IComunica
Tipo: Aplicación web de visualización 3D interactiva
Propósito: Visualización en tiempo real de conexiones de red sobre un globo 
           terráqueo interactivo con animaciones y estadísticas en tiempo real
Actualización: Los datos se actualizan automáticamente cada 5 segundos
Destino de conexiones: Cuba (Presidencia - lat: 23.11°, lon: -82.37°)

================================================================================

ESPECIFICACIONES TÉCNICAS
================================================================================

ARQUITECTURA:
- Frontend: HTML5, CSS3 (Tailwind CSS), JavaScript (Three.js)
- Backend: PHP (API en http://192.168.6.63/mapa/data.php)
- Formato: Archivo PHP que renderiza como HTML

TECNOLOGÍAS UTILIZADAS:
- Three.js r128 (biblioteca 3D)
- OrbitControls (controles de navegación)
- Tailwind CSS v3 (framework CSS)
- Font Awesome 6.4.0 (iconos)

ARCHIVOS DEL PROYECTO:
- icomunica.php          (archivo principal, 746 líneas)
- icomunica-backup.php   (versión de respaldo, 732 líneas)
- textures/earth_atmos_512.jpg   (textura atmosférica baja resolución)
- textures/earth_atmos_1024.jpg  (textura atmosférica alta resolución)
- textures/earth_normal_512.jpg  (mapa de normales baja resolución)
- textures/earth_normal_1024.jpg (mapa de normales alta resolución)
- textures/earth_clouds_512.png  (nubes baja resolución)
- textures/earth_clouds_1024.png (nubes alta resolución)
- textures/starfield_bg_512.jpg  (fondo de estrellas 512px)
- textures/starfield_bg_1024.jpg (fondo de estrellas 1024px)

================================================================================

ESPECIFICACIONES DE INTERFAZ
================================================================================

DISPOSICIÓN (Layout):
- Contenedor principal: max-width 1400px, centrado
- Header: título con efecto glow, subtítulo explicativo
- Fila 1: Globo terráqueo 3D (70vh, min 500px)
- Fila 2: Paneles laterales + leyenda (flex responsive)

PANELES:

1. Panel de Actividad Global:
   - Título con icono de fuego
   - Badge de estado "Actualizando..."
   - Grid de estadísticas (2 columnas):
     * Conexiones totales (suma de todas las conexiones)
     * Países únicos (códigos de país de 2 letras)
     * Máx. conexiones (valor máximo)
     * IPs activas (total de registros)

2. Panel de Últimas Conexiones:
   - Título con icono de lista
   - Lista de últimas 8 conexiones (ordenadas por timestamp)
   - Cada elemento muestra: IP, país, hora, contador de conexiones

3. Panel de Controles:
   - Título con icono de ajustes
   - Botones: Rotar (auto-rotación), Calor (mostrar/ocultar), Actualizar
   - Indicador de estado con punto animado
   - Timestamp de última actualización

LEYENDA (colores por nivel de actividad):
- Azul:      Baja actividad
- Cyan:      Actividad media
- Verde:     Alta actividad
- Amarillo:  Muy alta actividad
- Rojo:      Máxima actividad

================================================================================

ESPECIFICACIONES DEL GLOBO 3D
================================================================================

ESCENA:
- Cámara: PerspectiveCamera (FOV 60, near 0.1, far 1000)
- Posición inicial: z = 25
- Iluminación: AmbientLight (blanco, intensidad 1.2) + DirectionalLight

GLOBO:
- Geometría: SphereGeometry (radio 10, segmentos 20-32 según dispositivo)
- Material: MeshPhongMaterial con textura Earth
- Mapa de normales (bumpMap) para relieve
- Brillo: 30

NUBES:
- Geometría: SphereGeometry (radio 10.05)
- Material: MeshPhongMaterial (transparente, opacidad 0.5)
- Textura: earth_clouds_*.png

FONDO:
- Estrellas CSS animadas (50 elementos)
- Imagen de fondo starfield_bg_*.jpg
- Animación de parpadeo (twinkle)

CONTROLES:
- OrbitControls con damping (factor 0.05)
- Auto-rotación: velocidad 1, habilitada por defecto
- Zoom y rotación manual

OPTIMIZACIÓN:
- Detección de dispositivos de baja memoria (≤2GB)
- Detección de dispositivos móviles
- Texturas y segmentos reducidos en dispositivos limitados
- Renderizador: antialias false, powerPreference "low-power"
- Limite de 50 conexiones visualizadas (principal) / 200 (backup)

================================================================================

ESPECIFICACIONES FUNCIONALES
================================================================================

FLUJO DE DATOS:
1. fetchData() llama a la API cada 5 segundos
2. API retorna JSON con array de objetos:
   { ip, lat, lon, connections, country, timestamp }
3. updateMap() procesa y visualiza las conexiones
4. updateStats() calcula estadísticas
5. updateConnectionList() muestra últimas conexiones

VISUALIZACIÓN DE CONEXIONES:
- Líneas curvas (QuadraticBezierCurve3) desde origen hacia Cuba
- Tubería (TubeGeometry) con radio 0.02
- Colores según nivel de conexiones:
  * Verde (≤3): bajo uso
  * Amarillo (≤10): medio uso
  * Rojo (>10): alto uso

INTERACTIVIDAD:
- Botón Rotar: activa/desactiva auto-rotación
- Botón Calor: muestra/oculta conexiones
- Botón Actualizar: fuerza actualización inmediata
- Botón Fullscreen: pantalla completa del globo
- Tecla ESC: sale de pantalla completa

DETECCIÓN DE DISPOSITIVO:
- navigator.deviceMemory para memoria disponible
- UserAgent para detección de móviles
- Adaptación automática de calidad

================================================================================

ESPECIFICACIONES VISUALES
================================================================================

TEMA VISUAL: Espacio / Sci-Fi

PALETA DE COLORES:
- Fondo: gradiente #0c1445 → #1a237e → #283593 (dark-blue a light-blue)
- Acentos: #64c8ff (cyan brillante)
- Paneles: rgba(0, 10, 20, 0.8) con blur
- Texto: blanco con opacidad variable

ANIMACIONES CSS:
- glow: texto brillante pulsante (2s)
- spin: spinner de carga (1s)
- pulse: punto de estado (1.5s)
- twinkle: estrellas parpadeantes (2-5s)

EFECTOS:
- Box shadows con glow azul
- Bordes con transparencia
- Backdrop blur en paneles
- Transiciones suaves en hover

TIPOGRAFÍA:
- Títulos: 3-4xl, bold
- Cuerpo: texto base
- Números stats: 3xl bold

================================================================================

ESPECIFICACIONES DE RESPONSIVE
================================================================================

PUNTOS DE CORTE:
- Mobile: < 768px (texturas 512px, panels apilados)
- Desktop: >= 768px (texturas 1024px, panels lado a lado)

AJUSTES EN MÓVIL:
- Panel de conexiones se apila verticalmente
- Texto de header se reduce
- Grilla de estadísticas: 1 columna (mobile) / 2 columnas (tablet+)

================================================================================

REQUERIMIENTOS DEL SERVIDOR
================================================================================

- Servidor web con PHP
- Acceso a API en http://192.168.6.63/mapa/data.php
- Archivos estáticos servidos localmente (textures, libs)
- Permisos de lectura en carpeta textures

================================================================================

DIFERENCIAS PRINCIPALES: icomunica.php vs icomunica-backup.php
================================================================================

1. ILUMINACIÓN:
   - Principal: AmbientLight(1.2) + DirectionalLight(1.0)
   - Backup: AmbientLight(0.8) (sin directional)

2. VISUALIZACIÓN:
   - Principal: Líneas curvas (TubeGeometry) hacia Cuba
   - Backup: Puntos esféricos (SphereGeometry) en cada ubicación

3. OPACIDAD DE NUBES:
   - Principal: 0.5
   - Backup: 0.3

4. LÍMITE DE ELEMENTOS:
   - Principal: maxConnections = 50
   - Backup: maxPoints = 200

5. BRILLO DEL GLOBO:
   - Principal: shininess: 30
   - Backup: sin propiedad shininess

================================================================================

ESTADO ACTUAL: Proyecto funcional en desarrollo
================================================================================

Versión: N/A (desarrollo)
Última actualización: Activa
Compatibilidad: Navegadores modernos con WebGL

================================================================================