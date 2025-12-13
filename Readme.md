# Cassiopeia — Space Dashboard

Многосервисный стенд на Docker Compose для мониторинга и визуализации космических данных.

## Быстрый старт

```bash
# 1. Клонировать репозиторий
git clone <repo-url>
cd he-path-of-the-samurai

# 2. Создать .env (опционально, для внешних API)
cp tmp.env.add .env
# Отредактировать .env, добавить API ключи при необходимости

# 3. Запустить все сервисы
docker-compose up --build

# 4. Открыть в браузере
open http://localhost:8080
```

### Порты
- 8080 — Web UI (Nginx)
- 8081 — Rust API (прямой доступ)
- 5432 — PostgreSQL
- 6379 — Redis

## Тесты

### Frontend (Node.js)
```bash
node services/php-web/tests/frontend.test.js
```

Тесты проверяют JavaScript утилиты для парсинга астрономических данных и фильтрации JWST изображений.
