# Takert

**Digital menus for bars and restaurants, opened with a QR code.**

Takert is an open-source web app that lets bars and restaurants create, organize and publish their menus online. Customers scan a QR code at the table and read the menu on their phone, with nothing to install. When a price changes or a dish sells out, the owner updates it from the dashboard and customers see the change right away, with no reprinting.

## Features

**For venues**

- **One venue per account**, with name, phone, address, province and municipality.
- **Location on a map**: the owner pins the venue's exact position on an OpenStreetMap map.
- **Several menus per venue**, of three types:
  - **À la carte**: every product has its own price.
  - **Set menu**: one price for the whole menu.
  - **PDF**: upload an existing menu as a PDF.
- **Sections and products**: starters, mains, desserts, drinks... Each product can have a description, price, photo and allergens.
- **Live availability**: hide a product or mark it as sold out in one click.
- **Allergens**: the 14 allergens that must be declared under EU Regulation 1169/2011, each with its icon.
- **QR code** generated automatically, ready to print and put on the tables.

**For customers**

- Public menu page opened from the QR code, designed for phones.
- Search for venues by province and municipality.
- Interface in **English and Spanish**, picked from the browser's language.

## Tech stack

- [Laravel 13](https://laravel.com) (PHP 8.3 or later)
- MySQL 8.4
- Bootstrap 5, Sass and Vite
- Leaflet and OpenStreetMap for maps
- [endroid/qr-code](https://github.com/endroid/qr-code) for QR codes
- Docker Compose for the development environment

## Getting started

You need Docker Engine and Docker Compose. Then run:

```sh
git clone https://github.com/Urbil27/Takert.git
cd Takert
cp .env.example .env
sed -i "s|^APP_KEY=.*|APP_KEY=base64:$(openssl rand -base64 32)|" .env
docker compose up --build -d
```

The app runs at <http://localhost:8000>. Compose builds the assets with Vite, installs the PHP dependencies, runs the migrations and starts MySQL 8.4. Data is stored in volumes, so it is kept when you stop the services with `docker compose down`.

> The code is copied into the image when it is built. After changing the code, start again with `docker compose up --build`.

To load demo data (user `demo@example.com`, password `password`):

```sh
docker compose exec app php artisan db:seed
```

To build the assets outside Docker you need Node.js 24:

```sh
npm ci
npm run build
```

## Tests and code style

The tests use the `takert_testing` database, which the MySQL container creates the first time it starts (`docker/mysql/init.sql`). If your MySQL volume predates that script, create the database once:

```sh
docker compose exec database mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS takert_testing; GRANT ALL ON takert_testing.* TO 'takert'@'%';"
```

```sh
php artisan test        # or: vendor/bin/phpunit
vendor/bin/pint         # code formatting (Laravel preset)
```

When running these commands from the host, with MySQL exposed on port 3306, prefix them with `DB_HOST=127.0.0.1`.

## Architecture

- **Routes** (`routes/web.php`): RESTful, with the proper HTTP verbs and authorization through policies (`can:manage,...`). The public URLs `/establishments/{id}` and `/establishments/{id}/{menu}` are printed in the QR codes, so they must not change.
- **Validation**: Form Requests in `app/Http/Requests`.
- **Authorization**: `app/Policies`, based on the ownership chain product → section → menu → establishment → user.
- **Cascading deletes**: deleting a user, establishment, menu or section also deletes its children and the uploaded files (images and PDFs).
- **Language**: the `SetLocale` middleware picks English or Spanish from the `Accept-Language` header. Translations live in `lang/`.

### Data model

| Table | Contents |
| --- | --- |
| `users` | Accounts |
| `establishments` | One establishment per user (unique `user_id`) |
| `menus` | Menus; `type` = `card`, `set_menu` (with a single `price`) or `pdf` (with `pdf_path`) |
| `sections` | Sections of a menu |
| `products` | Products in a section |
| `allergens` | The 14 allergens of EU Regulation 1169/2011 |
| `allergen_product` | Allergens of each product |

## Contributing

Contributions are welcome. Open an issue to report a bug or suggest an idea, or send a pull request. Before sending it, make sure the tests pass (`php artisan test`) and format the code with `vendor/bin/pint`.

## License

Takert is released under the [GNU General Public License, version 3](./LICENSE).
