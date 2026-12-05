# Takert

Aplicación web para crear, organizar y publicar cartas digitales. Cada cuenta gestiona un único establecimiento, que puede tener varias cartas (a la carta, menú del día o PDF). Los clientes acceden a ellas mediante un código QR.

## Desarrollo local

Se necesita Docker Engine y Docker Compose. Desde la raíz del proyecto:

```sh
cp .env.example .env
sed -i "s|^APP_KEY=.*|APP_KEY=base64:$(openssl rand -base64 32)|" .env
docker compose up --build -d
```

La aplicación estará disponible en <http://localhost:8000>. Compose construye los assets con Vite, instala las dependencias PHP, ejecuta las migraciones y levanta MySQL 8.4. Los datos se conservan en volúmenes al detener los servicios con `docker compose down`.

Para cargar datos de demostración (usuario `demo@example.com`, contraseña `password`):

```sh
docker compose exec app php artisan db:seed
```

Para generar los assets fuera de Docker se requiere Node.js 24:

```sh
npm ci
npm run build
```

## Tests y estilo

Los tests usan la base de datos `takert_testing`, que el contenedor de MySQL crea automáticamente la primera vez (`docker/mysql/init.sql`). Si tu volumen de MySQL es anterior, créala una vez:

```sh
docker compose exec database mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS takert_testing; GRANT ALL ON takert_testing.* TO 'takert'@'%';"
```

```sh
php artisan test        # o: vendor/bin/phpunit
vendor/bin/pint         # formato de código (preset de Laravel)
```

Desde el host, con MySQL expuesto en el puerto 3306, añade `DB_HOST=127.0.0.1` delante de los comandos.

## Arquitectura

- **Rutas** (`routes/web.php`): REST, con verbos HTTP correctos y autorización mediante políticas (`can:manage,...`). Las URL públicas `/establishments/{id}` y `/establishments/{id}/{menu}` están impresas en los QR: no deben cambiar.
- **Validación**: Form Requests en `app/Http/Requests`.
- **Autorización**: `app/Policies`, basadas en la cadena de propiedad producto → sección → carta → establecimiento → usuario.
- **Modelos**: al borrar un usuario, establecimiento, carta o sección se eliminan en cascada sus hijos y los ficheros subidos (imágenes y PDF).

### Modelo de datos

| Tabla | Contenido |
| --- | --- |
| `users` | Cuentas |
| `establishments` | Un establecimiento por usuario (`user_id` único) |
| `menus` | Cartas; `type` = `card`, `set_menu` (con `price` único) o `pdf` (con `pdf_path`) |
| `sections` | Secciones de una carta |
| `products` | Productos de una sección |
| `allergens` | Catálogo de los 14 alérgenos del Reglamento (UE) 1169/2011 |
| `allergen_product` | Alérgenos de cada producto |

## Licencia

Este proyecto se distribuye bajo la GNU General Public License, versión 3. Consulta el archivo [LICENSE](./LICENSE).
