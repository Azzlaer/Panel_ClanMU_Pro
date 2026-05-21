# Doom Portal - MU Online Season 6 Episodio 3

Proyecto PHP + JavaScript para crear un portal estilo MU Online Season 6 Episodio 3 conectado a la API DOOM.

## IMAGENES DEL PROYECTO
![Captura 0](https://github.com/Azzlaer/Panel_ClanMU_Pro/blob/main/CAPTURAS/1.png)
![Captura 1](https://github.com/Azzlaer/Panel_ClanMU_Pro/blob/main/CAPTURAS/2.png)
![Captura 2](https://github.com/Azzlaer/Panel_ClanMU_Pro/blob/main/CAPTURAS/3.png)
![Captura 3](https://github.com/Azzlaer/Panel_ClanMU_Pro/blob/main/CAPTURAS/4.png)
![Captura 4](https://github.com/Azzlaer/Panel_ClanMU_Pro/blob/main/CAPTURAS/5.png)

## Estructura

```txt
mu_doom_portal_s6ep3/
├─ index.php          # Portal principal / dashboard
├─ ranking.php        # Ranking clasificatorio completo
├─ multimedia.php     # Sección multimedia base
├─ contacto.php       # Sección contacto base
├─ common.php         # Funciones compartidas
├─ config.php         # Configuración general
├─ doom_cache.json    # Se crea automáticamente
├─ data/
│  └─ news.sqlite     # Se crea automáticamente si usas SQLite
└─ class/
   ├─ darkwizard.png
   ├─ summoner.png
   ├─ elf.png
   ├─ darkknight.png
   ├─ rage.png
   └─ magicgladiator.png
```

## Menú del header

En `config.php`:

```php
'menu' => [
    ['emoji' => '🏰', 'label' => 'INICIO', 'url' => 'index.php'],
    ['emoji' => '🏆', 'label' => 'RANKING', 'url' => 'ranking.php'],
    ['emoji' => '🎬', 'label' => 'MULTIMEDIA', 'url' => 'multimedia.php'],
    ['emoji' => '📨', 'label' => 'CONTACTO', 'url' => 'contacto.php'],
],
```

## Portal principal

`index.php` incluye:

- Actividad Reciente: TOP 10 de eventos, duelos y wins recientes.
- Top MMR · ELO: TOP 10 por MMR/ELO.
- Contador Castle Siege configurable.
- Noticias desde SQLite o MySQL.
- Jugadores en Línea.
- Últimos Duelos PVP Event.

## Contador Castle Siege

En `config.php`:

```php
'countdown' => [
    'enabled' => true,
    'title' => '⚔️ Próxima Batalla',
    'subtitle' => 'Castle Siege',
    'target_datetime' => '2026-06-01 21:00:00',
    'timezone' => 'America/Santiago',

    'font_family' => 'Cinzel, Georgia, serif',
    'title_color' => '#fde68a',
    'subtitle_color' => '#ffedd5',
    'number_color' => '#facc15',
    'label_color' => '#d6b28a',
    'glow_color' => 'rgba(250, 204, 21, .55)',
    'background' => 'linear-gradient(135deg, rgba(55,20,13,.95), rgba(127,29,29,.62))',
    'border_color' => 'rgba(250, 204, 21, .35)',

    'effects' => [
        'glow' => true,
        'led' => true,
        'rain' => true,
        'pulse' => true,
    ],
],
```

Si `target_datetime` está vacío, el contador usa:

```php
'days' => 7,
'hours' => 0,
'minutes' => 0,
'seconds' => 0,
```


## Fondo de imagen/GIF para Castle Siege

En `config.php`, dentro de `countdown`, puedes configurar una imagen o GIF de fondo:

```php
'background_image' => './assets/countdown/castle_siege.gif',
'background_size' => 'cover', // cover, contain, stretch, auto
'background_position' => 'center center',
'background_repeat' => 'no-repeat',
'background_attachment' => 'scroll',
'background_opacity' => 0.42,
'background_blur' => '0px',
'background_brightness' => 0.82,
'overlay_color' => 'rgba(0, 0, 0, .55)',
'overlay_opacity' => 0.65,
'blend_mode' => 'normal',
```

Opciones útiles para `background_size`:

- `cover`: llena todo el bloque, puede recortar la imagen.
- `contain`: muestra la imagen completa.
- `stretch`: estira la imagen a 100% ancho y 100% alto.
- `auto`: usa el tamaño original.

Puedes usar archivos `.gif`, `.png`, `.jpg`, `.jpeg`, `.webp`.

Ruta recomendada:

```txt
assets/countdown/castle_siege.gif
```

## Noticias

Puedes usar SQLite o MySQL.

### SQLite

```php
'news' => [
    'database' => 'sqlite',
    'sqlite_path' => __DIR__ . '/data/news.sqlite',
],
```

La tabla se crea automáticamente:

```sql
CREATE TABLE IF NOT EXISTS news (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(80) DEFAULT 'General',
    emoji VARCHAR(16) DEFAULT '📰',
    content TEXT NOT NULL,
    author VARCHAR(80) DEFAULT 'Staff',
    image VARCHAR(255) DEFAULT '',
    is_active INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### MySQL

```php
'news' => [
    'database' => 'mysql',
    'mysql' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'mu_portal',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
],
```

Tabla MySQL sugerida:

```sql
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(80) DEFAULT 'General',
    emoji VARCHAR(16) DEFAULT '📰',
    content TEXT NOT NULL,
    author VARCHAR(80) DEFAULT 'Staff',
    image VARCHAR(255) DEFAULT '',
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Ranking

`ranking.php` conserva la tabla completa y se configura desde `config.php`:

```php
'table_columns' => [
    'rank' => true,
    'character' => true,
    'guild' => true,
    'class' => true,
    'online' => true,
    'mmr' => true,
],
```

## Imágenes de clases

Sube estas imágenes:

```txt
class/darkwizard.png
class/summoner.png
class/elf.png
class/darkknight.png
class/rage.png
class/magicgladiator.png
```

## Debug

Ranking:

```txt
ranking.php?debug=1
```

Portal usa AJAX:

```txt
index.php?ajax=1
```

## Créditos

Creado por ChatGPT OpenAI y Azzlaer para LatinBattle.com.


## Admin Panel Enterprise

El proyecto ahora incluye un panel administrativo en:

```txt
admin/login.php
```

Credenciales iniciales:

```txt
Usuario: admin
Contraseña: admin123
```

Cambia la contraseña desde:

```txt
Admin Panel → Seguridad
```

### Funciones del Admin Panel

- Login usando SQLite o MySQL.
- Creación automática de tabla `admin_users`.
- Usuario inicial automático si la tabla está vacía.
- Dashboard estilo panel enterprise.
- Formularios para editar `config.php` sin tocar código.
- Backup automático de configuración en `data/config_backup_YYYYMMDD_HHMMSS.php`.
- Configuración de:
  - Sitio y marca.
  - Menú del header.
  - API y cache.
  - Secciones visibles del portal/ranking.
  - Contador Castle Siege.
  - Imagen/GIF de fondo del contador.
  - Clases, imágenes, emojis y divisiones.
  - Columnas visibles del ranking.
  - Base de datos de noticias.
  - Base de datos del login admin.
- Publicador rápido de noticias.
- Eliminación de noticias.

### Base de datos del Admin Panel

Por defecto usa SQLite:

```php
'admin' => [
    'database' => 'sqlite',
    'sqlite_path' => __DIR__ . '/data/admin.sqlite',
]
```

También puedes usar MySQL:

```php
'admin' => [
    'database' => 'mysql',
    'mysql' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'mu_portal',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
]
```

Tabla MySQL que el sistema puede crear automáticamente:

```sql
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(120) DEFAULT 'Administrator',
    role VARCHAR(40) DEFAULT 'admin',
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Permisos importantes

Para que el admin pueda guardar cambios, PHP debe tener permiso de escritura sobre:

```txt
config.php
data/
```

En hosting Linux normalmente puedes usar permisos tipo `664` para `config.php` y `775` para `data/`, dependiendo del usuario del servidor web.

En XAMPP Windows normalmente funcionará sin cambios si el proyecto está dentro de `htdocs`.


## Multimedia Social + Usuarios

La sección `multimedia.php` ahora permite:

- Galería de imágenes y videos.
- Grid configurable desde `config.php`.
- Soporte de imágenes por URL/ruta.
- Soporte de videos por HTML, iframe o BBCode.
- Sistema de estrellas de 1 a 5.
- Comentarios por imagen/video.
- Login y registro de usuarios.
- Panel de usuario con:
  - Nombre visible.
  - Avatar/foto de perfil.
  - Firma personalizada.
  - Biografía.
- Firma automática debajo de cada comentario.
- Comentarios estilo red social.

### Páginas de usuario

```txt
user_login.php
user_register.php
user_panel.php
user_logout.php
```

### Configuración multimedia

En `config.php`:

```php
'multimedia' => [
    'database' => 'sqlite',
    'grid_columns' => 4,
    'grid_rows' => 4,
    'items_per_page' => 16,
    'allow_guest_comments' => false,
    'allow_guest_ratings' => false,
    'allow_html_embed' => true,
    'allow_bbcode' => true,
    'show_comments' => true,
    'show_signatures' => true,
]
```

Puedes cambiar a MySQL:

```php
'multimedia' => [
    'database' => 'mysql',
    'mysql' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'mu_portal',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
]
```

## Admin Multimedia

En `admin/index.php` ahora existen secciones nuevas:

- 🎬 Multimedia
- 📨 Contacto

Desde ahí puedes:

- Agregar imagen/video.
- Pegar iframe HTML de YouTube, Twitch o cualquier red social.
- Pegar BBCode.
- Configurar columnas/filas del grid.
- Configurar permisos de invitados.
- Activar/desactivar comentarios, firmas y estrellas.
- Editar el contenido de CONTACTO.
- Editar botones de redes sociales.

## Contacto configurable

La sección `contacto.php` ahora se configura desde `config.php` o desde el Admin Panel:

```php
'contact' => [
    'title' => '📨 Contacto',
    'subtitle' => 'Comunícate con el staff.',
    'allow_html' => true,
    'allow_bbcode' => true,
    'content' => '<h2>🔥 Soporte</h2><p>Contenido editable...</p>',
    'social_buttons' => [
        ['emoji' => '💬', 'label' => 'Discord', 'url' => '#', 'color' => '#5865F2'],
    ],
    'comments_enabled' => true,
]
```

## Tablas sociales

El sistema crea automáticamente estas tablas en SQLite/MySQL:

- `social_users`
- `media_items`
- `media_ratings`
- `media_comments`
- `contact_comments`

## Permisos de carpetas

Para subir avatar y usar bases SQLite, PHP debe escribir en:

```txt
data/
uploads/avatars/
uploads/media/
```


## Header con Login integrado

El header público ahora muestra automáticamente el estado del usuario:

- Si el visitante no inició sesión:
  - 🔐 Login
  - 📝 Crear cuenta

- Si el usuario inició sesión:
  - Avatar
  - Nombre visible
  - @usuario
  - ⚙️ Perfil
  - 🚪 Salir

Esto funciona en todas las páginas que usan `render_menu()`:

```txt
index.php
ranking.php
multimedia.php
contacto.php
user_login.php
user_register.php
user_panel.php
```

El diseño es responsive: en pantallas pequeñas el menú se acomoda en botones grandes de 2 columnas.


## Dashboard con listas deslizables

Los TOP del dashboard ahora usan scroll interno para no ocupar toda la pantalla:

- 🕒 Actividad Reciente
- 💎 Top MMR · ELO
- 🟢 Jugadores en Línea
- ⚔️ Últimos Duelos

Puedes configurar su alto desde `config.php`:

```php
'theme' => [
    'dashboard_list_max_height' => '430px',
    'dashboard_list_item_min_height' => '64px',
    'dashboard_scrollbar_color' => '#facc15',
]
```

## Tema visual configurable

Ahora existe una sección `theme` en `config.php` y en el Admin Panel:

```txt
Admin Panel → 🎨 Tema Visual
```

Permite configurar:

- Fuente general.
- Fuente de títulos.
- Fondo global.
- Color de texto.
- Color secundario.
- Fondo de paneles.
- Bordes.
- Radio de paneles.
- Sombras.
- Header.
- Menú.
- Colores principales.
- Scrollbar del dashboard.

## Horarios del servidor

Se agregó un bloque nuevo en el dashboard:

```txt
📅 Horarios del Servidor
```

Está basado en las categorías visibles en:

```txt
https://s6.jewelmu.com/horarios
```

Categorías configuradas:

- ⚔️ Invasiones PVP
- 🎯 Eventos
- 🛡️ Invasiones para Nuevos y Land
- 👹 Invasiones Generales
- 🏰 Land / Castle Siege

Puedes mostrar/ocultar el bloque desde:

```txt
Admin Panel → 📅 Horarios
```

Y editar las categorías/horarios con JSON desde el admin.

En `config.php`:

```php
'event_schedule' => [
    'enabled' => true,
    'source_url' => 'https://s6.jewelmu.com/horarios',
    'server_timezone' => 'UTC-3',
    'categories' => [
        'pvp' => [...],
        'events' => [...],
        'new_land' => [...],
        'general' => [...],
        'land' => [...],
    ],
]
```
