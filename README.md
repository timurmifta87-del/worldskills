# WorldSkills Event Platform (Laravel 12)

Админка организатора и Attendee API по заданию «WorldSkills Event Platform».

## Запуск (Open Server Panel)

1. Создать в MySQL пустую базу `laravel12` (имя/логин/пароль — в `.env`).
2. В папке проекта выполнить:
   ```
   php artisan migrate
   ```
   Миграция `2026_12_04_000001_import_db_dump` сама импортирует `database/db-dump.sql`
   (если дамп уже импортирован вручную через phpMyAdmin — она просто пропускается).
   Начать всё заново: `php artisan migrate:fresh`.
3. Открыть сайт: `http://<домен>/` — страница входа организатора.

Вход в админку:

| Email | Пароль |
|---|---|
| demo1@worldskills.org | demopass1 |
| demo2@worldskills.org | demopass2 |

Тестовый участник для API: фамилия `Yakovich`, код `35DGZX`.

> Важно: `SESSION_DRIVER=file` и `CACHE_STORE=file`. В дампе есть таблица `sessions`
> (сессии мероприятий), поэтому стандартная таблица сессий Laravel убрана из миграции
> `create_users_table`, иначе имена конфликтуют.

## Что где лежит

| Часть задания | Файлы |
|---|---|
| 1.1 БД: импорт дампа | `database/db-dump.sql`, `database/migrations/2026_12_04_000001_import_db_dump.php` |
| 1.1 Оценки мероприятий / сессий | `..._000003_create_event_ratings_table.php`, `..._000004_create_session_ratings_table.php`, модели `EventRating`, `SessionRating` |
| 1.3 Пароли demo1/demo2 | `..._000002_set_organizer_passwords.php` |
| A1 вход/выход | `Admin/AuthController`, `views/auth/login.blade.php`, `Middleware/NoCache.php` |
| A2 мероприятия | `Admin/EventController`, `views/events/*` |
| A3 билеты | `Admin/TicketController`, `views/tickets/create.blade.php` |
| A4 сессии | `Admin/SessionController`, `views/sessions/*` |
| A5 каналы | `Admin/ChannelController` |
| A6 комнаты | `Admin/RoomController` |
| A7 диаграмма | `Admin/ReportController`, `views/reports/index.blade.php`, `public/js/Chart.min.js` |
| B1–B4 API | `routes/api.php`, `Api/EventController`, `Api/AuthController`, `Api/RegistrationController`, `Middleware/AttendeeToken.php` |
| Маршруты админки | `routes/web.php` |

## Как это работает (для защиты)

**Структура данных.** Организатор → мероприятия (events) → каналы (channels) → комнаты
(rooms) → сессии (sessions). У мероприятия есть билеты (event_tickets). Регистрация
(registrations) — это покупка участником (attendees) одного билета; запись на отдельные
сессии — таблица session_registrations.

**Оценки (1.1).** Две новые таблицы: `event_ratings(id, attendee_id, event_id, rating,
comment, rated_at)` и `session_ratings(id, attendee_id, session_id, rating, comment,
rated_at)`. Оценка 1–5 (CHECK-ограничение в MySQL), время оценки — `rated_at`,
`unique(attendee_id, event_id)` — один участник оценивает мероприятие один раз.
3НФ: нет повторяющихся групп (1НФ), ключ простой (2НФ), неключевые поля зависят только
от ключа, а не друг от друга (3НФ) — название мероприятия или имя участника здесь
не дублируются, хранятся только внешние ключи. Существующие таблицы не менялись.

**Вход организатора (A1).** Guard `web` в `config/auth.php` использует модель
`Organizer` (таблица organizers). Пароль лежит в колонке `password_hash`, поэтому в модели
`$authPasswordName = 'password_hash'`. Участник не может войти в админку: его нет в
таблице organizers → «Email or password not correct». После выхода сессия
уничтожается, а middleware `NoCache` запрещает браузеру кешировать страницы, поэтому
кнопка «Назад» снова запрашивает страницу у сервера и получает редирект на login.

**Мультитенантность и безопасность.** Все маршруты админки под middleware `auth`.
Список мероприятий выбирается `where organizer_id = auth()->id()`. Каждый контроллер
вызывает `authorizeEvent($event)` (в базовом `Controller`): чужое мероприятие → 404.
Сессия проверяется на принадлежность мероприятию; в формах можно выбрать только
комнаты/каналы своего мероприятия (`Rule::in(...)`). Все формы защищены CSRF-токеном.

**Мероприятия (A2).** Slug проверяется regex `^[a-z0-9-]+$` и `Rule::unique` в пределах
одного организатора (у другого организатора такой slug может быть). При ошибке
`back()->withInput()` + `old()` — введённые данные не теряются. Число регистраций —
`withCount('registrations')` через связь hasManyThrough (events → event_tickets → registrations).

**Билеты (A3).** Правило валидности хранится в `special_validity` как JSON — в том же
формате, что и в дампе: `{"type":"amount","amount":50}` или `{"type":"date","date":"..."}`.
Методы `description()` и `isAvailable()` в модели `EventTicket` используются и в админке,
и в API. По количеству: доступен, пока регистраций на билет меньше `amount`.
По дате: доступен до указанной даты включительно.

**Сессии (A4).** Проверка занятости комнаты: в той же комнате есть сессия, у которой
`start < новый_end` и `end > новый_start` (интервалы пересекаются). При редактировании
сама сессия исключается из проверки.

**Диаграмма (A7).** Chart.js 2.8 из выданных материалов. Для workshop участники = число
записей в session_registrations, для talk регистрация не нужна → прийти может каждый
зарегистрированный на мероприятие, поэтому участники = все регистрации мероприятия.
Если участников больше вместимости комнаты — столбец красный.

**API.**
- `GET /api/v1/events` — только предстоящие (`date >= сегодня`), по дате.
  Все мероприятия в дампе прошедшие (2018–2020), поэтому список будет пустым, пока
  не создать мероприятие с будущей датой. Чтобы показывать все, убрать строку `where('date', ...)`
  в `Api/EventController::index`.
- `GET /api/v1/organizers/{org}/events/{event}` — вложенные channels → rooms → sessions и tickets;
  404 «Organizer not found» / «Event not found» (мероприятие другого организатора тоже 404).
- `POST /api/v1/login` — фамилия + регистрационный код; токен `md5(username)` сохраняется
  в `attendees.login_token`. `POST /api/v1/logout?token=` — очищает токен.
- `POST .../registration?token=` — проверки по порядку: токен (401 User not logged in) →
  уже зарегистрирован на это мероприятие (401) → билет этого мероприятия и он доступен (401
  Ticket is no longer available). Регистрация и записи на сессии создаются в транзакции.
- `GET /api/v1/registrations?token=` — регистрации участника по id по возрастанию.

## Проверка API (пример)

```
curl -X POST http://localhost/api/v1/login -H "Content-Type: application/json" \
     -d "{\"lastname\":\"Yakovich\",\"registration_code\":\"35DGZX\"}"
curl http://localhost/api/v1/organizers/demo1/events/wsc-2019
curl -X POST "http://localhost/api/v1/organizers/demo1/events/wsc-2019/registration?token=TOKEN" \
     -H "Content-Type: application/json" -d "{\"ticket_id\":1,\"session_ids\":[1,2]}"
curl "http://localhost/api/v1/registrations?token=TOKEN"
```
