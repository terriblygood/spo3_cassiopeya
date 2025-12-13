# Cassiopeia — Space Dashboard

Многосервисный стенд на Docker Compose для мониторинга и визуализации космических данных.

## Быстрый старт

```bash
git clone ...
cd he-path-of-the-samurai

docker-compose up --build

open http://localhost:8080
```

## Тесты

```bash
node services/php-web/tests/frontend.test.js
```

ТАкже есть тесты на бекенд для rust_iss, но они запускаются немного криво и прям в контейнере.
