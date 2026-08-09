# Sistema Gestor de Papelería

Sistema web desarrollado con Laravel para la gestión de una papelería. La aplicación permite administrar productos y cuenta con autenticación web, autenticación mediante API, seguridad, auditoría, análisis estático y despliegue mediante contenedores Docker.

## Tecnologías utilizadas

- Laravel 12
- PHP 8.2
- MySQL 8.4
- Redis 7
- Nginx
- Laravel Sanctum
- Blade
- Tailwind CSS
- Vite
- Docker
- Docker Compose
- PHPStan / Larastan
- Trivy
- GitHub Actions
- Postman

## Funcionalidades principales

El sistema incluye:

- Registro e inicio de sesión de usuarios.
- Protección de rutas mediante middleware de autenticación.
- Autenticación de dos factores (2FA).
- Gestión de productos mediante operaciones CRUD.
- API REST para la gestión de productos.
- Autenticación de API mediante Laravel Sanctum.
- Endpoints de login y logout para la API.
- Validación de información recibida.
- Respuestas JSON y códigos HTTP apropiados.
- Protección CSRF en formularios web.
- Escape seguro de información mediante Blade.
- Acceso a datos mediante Eloquent y Query Builder.
- Protección contra asignación masiva mediante `$fillable`.
- Rate limiting para proteger endpoints.
- Auditoría de eventos de inicio y cierre de sesión.
- HTTPS mediante Nginx.
- Headers HTTP de seguridad.
- Redis para caché.
- Análisis estático mediante PHPStan/Larastan.
- Análisis de contenedores mediante Trivy.
- Integración continua mediante GitHub Actions.

## Arquitectura Docker

La aplicación utiliza cuatro servicios principales:

| Servicio | Función |
|---|---|
| `app` | Aplicación Laravel ejecutada mediante PHP-FPM |
| `nginx` | Servidor web y terminación HTTPS |
| `db` | Base de datos MySQL |
| `redis` | Servicio de caché Redis |

El Dockerfile utiliza una construcción multi-stage:

1. Composer para instalar las dependencias PHP.
2. Node.js para compilar los assets frontend.
3. PHP-FPM Alpine como imagen final.

La imagen final utiliza Alpine Linux para reducir su tamaño y ejecuta la aplicación con el usuario no privilegiado `www-data`.

## Requisitos

Para ejecutar el proyecto mediante Docker se necesita:

- Git
- Docker Desktop
- Docker Compose
- WSL 2 en Windows

Para desarrollo local sin Docker también se requiere:

- PHP 8.2 o superior
- Composer
- Node.js
- MySQL

## Configuración

Clonar el repositorio:

```bash
git clone <URL_DEL_REPOSITORIO>
cd sistema-papeleria
```

Instalar dependencias si se trabajará localmente:

```bash
composer install
npm install
```

Crear el archivo de entorno:

```bash
cp .env.example .env
php artisan key:generate
```

Configurar las credenciales de base de datos correspondientes en `.env`.

Ejecutar las migraciones:

```bash
php artisan migrate
```

Compilar los assets:

```bash
npm run build
```

## Ejecución local

Para ejecutar Laravel directamente durante desarrollo:

```bash
php artisan serve
```

La aplicación estará disponible normalmente en:

```text
http://127.0.0.1:8000
```

## Ejecución mediante Docker

Crear un archivo `.env.docker` tomando como referencia las variables necesarias de `.env.example`.

El archivo `.env.docker` contiene configuración y secretos del entorno y no debe almacenarse en Git.

Construir las imágenes:

```bash
docker compose build
```

Levantar los servicios:

```bash
docker compose up -d
```

Comprobar los contenedores:

```bash
docker compose ps
```

Ejecutar las migraciones dentro del contenedor:

```bash
docker compose exec app php artisan migrate --force
```

Limpiar la caché de Laravel:

```bash
docker compose exec app php artisan optimize:clear
```

La aplicación mediante Docker está disponible en:

```text
https://localhost:8443
```

El acceso HTTP:

```text
http://localhost:8080
```

es redirigido automáticamente hacia HTTPS.

## HTTPS

Nginx está configurado para proporcionar HTTPS.

Para el entorno local se utiliza un certificado autofirmado. Por esta razón, el navegador puede mostrar una advertencia de confianza al acceder por primera vez.

Los certificados privados y archivos sensibles están excluidos del repositorio mediante `.gitignore`.

## Headers de seguridad

Nginx y la aplicación implementan headers de seguridad, entre ellos:

- `X-Frame-Options`
- `X-Content-Type-Options`
- `Referrer-Policy`
- `Permissions-Policy`
- `Strict-Transport-Security`
- `Cross-Origin-Opener-Policy`
- `Cross-Origin-Resource-Policy`

## API REST

La API utiliza Laravel Sanctum para autenticación mediante tokens.

Entre los endpoints principales se encuentran:

```text
POST    /api/login
POST    /api/logout

GET     /api/productos
POST    /api/productos
GET     /api/productos/{producto}
PUT     /api/productos/{producto}
PATCH   /api/productos/{producto}
DELETE  /api/productos/{producto}
```

Las rutas protegidas requieren un token de autenticación válido.

Las solicitudes JSON deben utilizar:

```text
Accept: application/json
Content-Type: application/json
```

Para las rutas protegidas:

```text
Authorization: Bearer <TOKEN>
```

## Códigos HTTP de la API

La API utiliza códigos HTTP según el resultado de las solicitudes, incluyendo:

- `200 OK`: operación correcta.
- `201 Created`: recurso creado correctamente.
- `401 Unauthorized`: autenticación requerida o inválida.
- `404 Not Found`: recurso inexistente.
- `422 Unprocessable Content`: errores de validación.
- `429 Too Many Requests`: límite de solicitudes excedido.

## Postman

La API puede probarse mediante Postman.

Las pruebas contemplan:

- Login mediante API.
- Obtención y utilización del token Sanctum.
- Listado de productos.
- Creación de productos.
- Consulta de un producto.
- Actualización de productos.
- Eliminación de productos.
- Validaciones.
- Acceso sin autenticación.
- Logout de la API.

## Seguridad

El proyecto incorpora distintas medidas de seguridad:

- Laravel Sanctum.
- Autenticación de dos factores.
- Middleware de autenticación.
- Protección CSRF.
- Escape automático mediante Blade.
- Validación de solicitudes.
- `$fillable` en modelos.
- Rate limiting.
- HTTPS.
- Cookies seguras.
- Headers HTTP de seguridad.
- Variables sensibles fuera del repositorio.
- Usuario no-root en el contenedor.
- Auditoría de autenticación.

## Auditoría

El sistema registra eventos relacionados con la autenticación, incluyendo inicio y cierre de sesión.

Esto permite mantener un registro de eventos relevantes relacionados con el acceso de los usuarios al sistema.

## PHPStan y Larastan

El proyecto utiliza PHPStan con Larastan para realizar análisis estático del código Laravel.

Ejecutar:

```bash
vendor/bin/phpstan analyse
```

En Windows PowerShell también puede utilizarse:

```powershell
vendor\bin\phpstan analyse
```

La configuración se encuentra en:

```text
phpstan.neon
```

## Trivy

Trivy se utiliza para analizar la seguridad de la imagen Docker y la configuración del proyecto.

Los reportes se almacenan en:

```text
reportes/
```

El análisis realizado sobre el Dockerfile no presentó configuraciones de seguridad HIGH o CRITICAL pendientes.

## Integración continua

El proyecto utiliza GitHub Actions para ejecutar verificaciones automáticas de calidad.

El workflow se encuentra en:

```text
.github/workflows/
```

El pipeline permite detectar errores antes de integrar cambios al repositorio principal.

## Archivos sensibles

Los archivos sensibles no deben almacenarse en Git.

Entre ellos:

```text
.env
.env.docker
docker/nginx/certs/*.key
docker/nginx/certs/*.crt
```

Estos archivos se encuentran protegidos mediante `.gitignore`.

## Estructura general

```text
sistema-papeleria/
├── app/
├── bootstrap/
├── config/
├── database/
├── docker/
│   └── nginx/
├── public/
├── reportes/
├── resources/
├── routes/
├── storage/
├── tests/
├── .github/
│   └── workflows/
├── .dockerignore
├── docker-compose.yml
├── Dockerfile
├── phpstan.neon
└── README.md
```

## Comandos útiles

Levantar los contenedores:

```bash
docker compose up -d
```

Detenerlos:

```bash
docker compose down
```

Consultar el estado:

```bash
docker compose ps
```

Ver logs:

```bash
docker compose logs
```

Ver logs de Laravel/PHP:

```bash
docker compose logs app
```

Ejecutar Artisan dentro del contenedor:

```bash
docker compose exec app php artisan <comando>
```

Comprobar Redis:

```bash
docker compose exec redis redis-cli ping
```

Comprobar el usuario del contenedor:

```bash
docker compose exec app whoami
```

## Estado del proyecto

El Sistema Gestor de Papelería integra desarrollo web, API REST, autenticación, seguridad, contenedores, análisis estático e integración continua dentro de una misma aplicación Laravel.