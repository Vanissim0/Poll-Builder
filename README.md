# Poll Builder

Тестовое задание на `Laravel 13 + Vue 3`.

Приложение позволяет:

- создать опрос с 2-4 вариантами ответа;
- получить короткую ссылку на публичную страницу опроса;
- проголосовать один раз с одного IP;
- сразу увидеть результаты после голосования;
- при повторном заходе с того же IP сразу увидеть результаты.

## Стек

- Laravel 13
- Vue 3
- Vue Router
- Vuex
- Axios
- SQLite

## Развёртывание проекта

Перейти в папку проекта:

```bash
cd /Users/mac/Documents/my_projects/vue+php_тестовое
```

Установить PHP-зависимости:

```bash
composer install
```

Создать файл базы данных SQLite:

```bash
touch database/database.sqlite
```

Выполнить миграции:

```bash
php artisan migrate
```

Установить frontend-зависимости:

```bash
npm install
```

Запустить Laravel:

```bash
php artisan serve
```

В отдельном терминале запустить Vite:

```bash
npm run dev
```

После этого приложение будет доступно по адресу:

```text
http://127.0.0.1:8000
```

## Проверка

Запуск тестов:

```bash
php artisan test
```

Сборка production-версии frontend:

```bash
npm run build
```

## Примечания

- Используется SQLite: `database/database.sqlite`.
- Короткий код опроса генерируется через `PollFactory`.
- Повторное голосование с одного IP на один и тот же опрос блокируется на бэкенде.
