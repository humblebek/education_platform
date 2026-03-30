# Docker Environment

## Prerequisites
- Docker Desktop 4.30+
- `docker compose` plugin (v2)

## First-Time Setup
```bash
cp backend/.env.docker backend/.env
cd backend && composer install && npm install
```

Install PHP dependencies and run migrations inside the app container:
```bash
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
docker compose run --rm app php artisan storage:link
```

Install frontend dependencies and build assets:
```bash
docker compose run --rm node npm install
docker compose run --rm node npm run build
```

## Running the Stack
```bash
docker compose up -d --build
```

Services:
- API: http://localhost:8080
- Vue dev server: http://localhost:5173
- MySQL: localhost:33060 (user `education` / `password`)
- Redis: localhost:63790

## Common Tasks
- Run tests: `docker compose run --rm app php artisan test`
- Queue worker logs: `docker compose logs -f queue`
- Stop stack: `docker compose down`
- Reset environment: `docker compose down -v && rm backend/.env`

Always re-run migrations after updating schema.

