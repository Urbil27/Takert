# Takert

Aplicación web para crear, organizar y publicar cartas digitales. Cada cuenta puede gestionar un único establecimiento.

## Desarrollo local

Se necesita Docker Engine y Docker Compose. Desde la raíz del proyecto:

```sh
cp .env.example .env
docker compose up --build -d
```

La aplicación estará disponible en <http://localhost:8000>. Compose construye los assets con Vite, instala las dependencias PHP, ejecuta las migraciones y levanta MySQL 8.4. Los datos se conservan en volúmenes al detener los servicios con `docker compose down`.

Para generar los assets fuera de Docker se requiere Node.js 24:

```sh
npm ci
npm run build
```

## Licencia

Este proyecto se distribuye bajo la GNU General Public License, versión 3. Consulta el archivo [LICENSE](./LICENSE).
