# Bitrix Notes Mini-service (D7 module + REST API + React UI + PHPUnit)

В репозитории **нет ядра Битрикса** (лицензия). Здесь только:
- `/local` (модуль, роуты)
- `/react` (React UI)
- `/notes` (готовая публичная демо-страница)
- `openapi.yaml`
- PHPUnit тесты в `/tests`

## 1) Установка в тестовый Битрикс
1. Скопируйте из репозитория папки `local/`, `react/`, `notes/` в корень сайта (где `bitrix/`).
2. Установите модуль в админке: **Marketplace → Установленные решения → Roomook: Notes API**.

Модуль создаст таблицу `roomook_note`.

## 2) Включить D7 роутинг (последний Битрикс)
### 2.1 bitrix/.settings.php
Добавьте секцию:

```php
'routing' => [
  'value' => [
    'config' => ['api.php'],
  ],
],
```

### 2.2 .htaccess
Включите обработку через `routing_index.php`:

```apache
RewriteCond %{REQUEST_FILENAME} !/bitrix/routing_index.php$
RewriteRule ^(.*)$ /bitrix/routing_index.php [L]
```

Официальная документация: https://dev.1c-bitrix.ru/learning/course/index.php?COURSE_ID=43&CHAPTER_ID=013764

## 3) API
- `GET    /api/notes`
- `GET    /api/notes/{id}`
- `POST   /api/notes` JSON: `{ "title": "...", "content": "..." }`
- `PUT    /api/notes/{id}` JSON: `{ "title": "...", "content": "..." }`
- `DELETE /api/notes/{id}`

## 4) UI
Откройте: `http://localhost/notes/` (файл `/notes/index.php`).

Сборка React:
```bash
cd react/notes-ui
npm i
npm run build
```

## 5) Тесты (PHPUnit)
Тесты используют ORM и требуют установленный Битрикс в корне сайта.

```bash
composer install
./vendor/bin/phpunit
```

## 6) OpenAPI
Спека: `openapi.yaml`
