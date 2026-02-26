# Каталог книг

Web-приложение каталога книг на **Yii 1.1** + **PHP 8.2** + **MySQL 8**, упакованное в Docker.

## Запуск

```bash
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php protected/yiic migrate --interactive=0
```

Открыть: **http://localhost:8100**

## Вход

- **Логин:** `admin`
- **Пароль:** `admin123`

## Функционал

- CRUD книг (авторизованные пользователи)
- CRUD авторов (авторизованные пользователи)
- Просмотр книг и авторов (все)
- Подписка на автора по телефону (все)
- SMS-уведомления при добавлении книги (smspilot.ru)
- Отчёт ТОП-10 авторов по количеству книг за год: `/report/top-authors?year=2024`

## Сервисы Docker

| Сервис | Порт (хост) |
|--------|-------------|
| nginx  | 8100        |
| mysql  | 3307        |
| redis  | 6381        |

## Структура

```
.
├── docker/
│   ├── php/Dockerfile
│   └── nginx/
│       ├── Dockerfile
│       └── default.conf
├── protected/
│   ├── config/
│   ├── components/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── migrations/
├── docker-compose.yml
├── composer.json
├── index.php
└── README.md
```
