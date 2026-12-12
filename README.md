# 🎮 PlayVerse

**PlayVerse** es una red social y foro para jugadores: crea comunidades por juego, abre temas de conversación, organiza partidas cooperativas y habla con tus amigos por llamada de voz o video. Todo en español, con una interfaz oscura basada en **Bootstrap 5.3**.

> Nada de jugar solo. Encuentra tu squad, comparte estrategias y entra a la sala de voz.

## ✨ Funcionalidades

- **Comunidades creadas por usuarios**: públicas o privadas, con normas internas, roles (propietario, moderador, miembro) y solicitudes de ingreso.
- **Categorías por juego**: descubre juegos, comunidades y partidas desde un mismo lugar.
- **Foro completo**: temas, respuestas, likes, temas fijados, temas bloqueados, solución marcada y búsqueda interna.
- **Amistades y mensajes directos**: solicitudes, aceptación, chat con polling en vivo y contador de no leídos.
- **Llamadas 1:1**: videollamadas con Jitsi Meet, notificaciones de llamada entrante y estado de la llamada en tiempo real.
- **Partidas cooperativas**: creación de sesiones, cupos, unión/salida, cancelación por el anfitrión y salas de voz privadas para cada partida.
- **Perfiles**: bio, color de avatar, presencia en línea, comunidades, temas recientes y amistades.
- **Panel de administración**: gestión de juegos y revisión de denuncias.
- **Moderación**: denuncias de temas, respuestas, mensajes y perfiles; notificaciones para administradores.
- **Autenticación propia**: registro con aceptación obligatoria de términos y normas de convivencia, login por correo o usuario, y restablecimiento de contraseña.

## 🛠️ Stack

- **Laravel 13** + **PHP 8.3+** (probado con PHP 8.5)
- **SQLite** por defecto (fácil de cambiar a MySQL/PostgreSQL)
- **Bootstrap 5.3** + **Bootstrap Icons**
- **Vite 8**
- **PHPUnit 12**
- **Laravel Pint** para estilo de código

## 🚀 Instalación local

Requisitos: PHP 8.3+, Composer, Node.js 20+ y npm.

```bash
git clone https://github.com/Gabriel28C/playverse.git
cd playverse

composer install
copy .env.example .env        # Windows
# cp .env.example .env        # macOS / Linux

php artisan key:generate

# Crea la base SQLite si no existe
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"

php artisan migrate:fresh --seed

npm install
npm run build                 # producción
# npm run dev                 # desarrollo con recarga
php artisan serve
```

Abre `http://localhost:8000`.

### Cuentas de demostración

Los seeders crean contenido de ejemplo listo para probar:

| Rol | Correo | Usuario | Contraseña |
| --- | --- | --- | --- |
| Administrador | `admin@playverse.test` | `playverse_admin` | `password` |
| Jugador demo | `demo@playverse.test` | `demo` | `password` |

También hay jugadores de ejemplo con los que ya existen amistades, comunidades, partidas y conversaciones.

## 🧪 Pruebas y estilo

```bash
php artisan test
vendor/bin/pint
```

La suite cubre autenticación, páginas principales, comunidades, foro, amistades, mensajes, llamadas, partidas cooperativas, denuncias y panel de administración.

## 📺 Video y voz

Las llamadas y salas de voz usan [Jitsi Meet](https://meet.jit.si) mediante su API externa. No se necesitan claves ni configuración adicional, pero sí conexión a internet para probar el video.

## 📁 Estructura relevante

```
app/Http/Controllers        Controladores de la aplicación
app/Http/Requests           Validación de formularios
app/Models                  Modelos Eloquent y relaciones
app/Policies                Autorización por comunidad, tema, respuesta y partida
app/Services                Notificaciones internas
database/migrations         Esquema completo
database/seeders            Juegos y contenido de demostración
resources/views             Vistas Blade organizadas por área
resources/css/app.css       Sistema visual PlayVerse
routes/web.php              Rutas de la aplicación
tests/Feature               Pruebas de integración
```

## 🔐 Seguridad y convivencia

- Registro con aceptación explícita de los **términos y condiciones** y de las **normas de convivencia** (cero mensajes de odio).
- Policies y middleware para proteger comunidades privadas, acciones de moderación y el panel de administración.
- Rate limiting en autenticación y acciones sociales.
- Presencia en línea sin exponer datos sensibles.

## 📄 Licencia

PlayVerse se distribuye bajo la licencia [MIT](https://opensource.org/licenses/MIT). Los nombres y marcas de los videojuegos pertenecen a sus respectivos titulares; se usan con fines informativos y comunitarios.
