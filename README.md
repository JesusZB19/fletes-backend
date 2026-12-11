# backend — API REST de gestión de fletes

API REST pura en **Laravel 13** (PHP 8.5) que consume el cliente de `../frontend/`. No incluye vistas Blade ni sesiones: la autenticación usa tokens personales de **Laravel Sanctum**, enviados como `Authorization: Bearer <token>`. El ingreso es por **usuario y contraseña**, sin correo electrónico. El contrato detallado para consumir los endpoints está en `../Contrato de API.md`.

## Requisitos

- PHP 8.5 con las extensiones `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `curl`, `zip`, `fileinfo` y `ctype`.
- Composer 2.x.
- PostgreSQL escuchando en `127.0.0.1:5432`, con el usuario `laravel_user` y la base `laravel_db` (ver `../configuracion-postgres/postgres-configuracion.md`).

## Configuración

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
```

La contraseña real de `laravel_user` se configura en `.env` (ignorado por Git); `.env.example` conserva `tu_contraseña` como plantilla.

Si ya se habían ejecutado las migraciones con el esquema anterior que incluía `email`, reinicia las tablas con `php artisan migrate:fresh --force` antes de sembrar.

El seeder crea solo dos usuarios del perfil despacho/administrador: `admin` y `despacho`. Ambos usan la contraseña de `USUARIO_PASSWORD` en `.env` (por defecto `password`, ver `.env.example`). Son credenciales de desarrollo; cambia esa variable antes de sembrar en otro entorno. El seeder es idempotente: si los usuarios ya existen, actualiza sus contraseñas.

## Arranque

```sh
php artisan serve --host=127.0.0.1 --port=8000
```

El cliente Vue apunta a `http://127.0.0.1:8000/api` mediante `VITE_API_BASE_URL`.

## Endpoints

| Método | Ruta | Autenticación | Respuesta |
| --- | --- | --- | --- |
| `GET` | `/api/health` | ninguna | `{"ok":true}` |
| `POST` | `/api/login` | ninguna (máx. 10 intentos/minuto) | token Bearer y datos del usuario |
| `POST` | `/api/logout` | `auth:sanctum` | `{"message":"Sesión cerrada."}` |
| `GET` | `/api/me` | `auth:sanctum` | datos del usuario del token |

### Autenticación

```sh
curl -X POST http://127.0.0.1:8000/api/login \
  -H 'Content-Type: application/json' \
  -d '{"usuario":"admin","password":"password"}'
```

```json
{
  "token": "1|...",
  "token_type": "Bearer",
  "user": { "id": 1, "usuario": "admin" }
}
```

Las rutas protegidas exigen la cabecera `Authorization: Bearer <token>`:

```sh
curl -H 'Authorization: Bearer 1|...' http://127.0.0.1:8000/api/me
```

`POST /api/logout` revoca únicamente el token con el que se llama. Sin token, con un token revocado o con credenciales incorrectas, la API responde `401` en JSON (`{"message":"..."}`); los errores de validación responden `422`. El *interceptor* de `frontend/src/api/client.ts` ya muestra el campo `message` de estas respuestas.

`config/sanctum.php` mantiene `stateful` y `guard` vacíos: no se usan cookies de sesión, solo tokens. `config/cors.php` ya permite la cabecera `Authorization`; `supports_credentials` permanece en `false`.

## Pruebas

```sh
php artisan test --compact
```

Los tests de autenticación usan `DatabaseTransactions`, por lo que requieren que las migraciones estén aplicadas en `laravel_db` y revierten los datos que crean. Hay un test que siembra los dos usuarios y comprueba que ambos pueden iniciar sesión.

## Estructura relevante

| Archivo | Contenido |
| --- | --- |
| `bootstrap/app.php` | Registra solo rutas `api` y `console`; las respuestas de `/api/*` se renderizan siempre como JSON. |
| `routes/api.php` | Endpoint de salud, login y rutas protegidas por `auth:sanctum`. |
| `app/Http/Controllers/Api/AuthController.php` | `login`, `me` y `logout`. |
| `app/Models/User.php` | Usuario con el trait `HasApiTokens` de Sanctum; columnas `usuario` y `password`. |
| `config/sanctum.php` | Configuración sin sesiones ni dominios *stateful*. |
| `database/migrations/..._create_users_table.php` | Tabla `users` con `usuario` único y `password`; sin `email`. |
| `database/migrations/..._create_personal_access_tokens_table.php` | Tabla de tokens de Sanctum. |
| `config/cors.php` | Orígenes, métodos y cabeceras permitidos. |
| `.env` / `.env.example` | Conexión PostgreSQL, parámetros de la aplicación y contraseña de los usuarios iniciales. |

`AGENTS.md` contiene las directrices de Laravel Boost instaladas en el proyecto; consúltalo antes de hacer cambios.
