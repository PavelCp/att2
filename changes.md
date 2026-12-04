# Task Manager: что изменено и где

Задача: добавить регистрацию, вход и выход (Laravel Breeze), чтобы каждый пользователь видел и менял только свои задачи и категории.

## Как работает защита

1. **Middleware `auth`**: проверяет, что пользователь вошёл. Если нет, редирект на `/login`.
2. **Policy**: проверяет, что запись принадлежит этому пользователю (`$task->user_id === $user->id`). Иначе ответ 403.

## Мои изменения

| Файл | Тип | Что сделано |
|---|---|---|
| `routes/web.php` | маршруты | переписан: маршруты задач и категорий в группе `middleware('auth')`; `/` ведёт на задачи или на логин |
| `app/Http/Controllers/TaskController.php` | controller | список через `$request->user()->tasks()`, создание через связь (`user_id` ставится сам), `Gate::authorize`, категория должна быть своей |
| `app/Http/Controllers/CategoryController.php` | controller | то же самое для категорий |
| `app/Policies/TaskPolicy.php` | policy | новый файл: изменять и удалять можно только свои задачи |
| `app/Policies/CategoryPolicy.php` | policy | новый файл: то же для категорий |
| `database/migrations/2026_11_20_120000_add_user_id_to_tasks_and_categories.php` | миграция | новая: `user_id` (внешний ключ на `users`, каскадное удаление) в `tasks` и `categories` |
| `app/Models/User.php` | model | связи `tasks()` и `categories()` (`hasMany`) |
| `app/Models/Task.php` | model | `user_id` в `$fillable`, связь `user()` (`belongsTo`) |
| `app/Models/Category.php` | model | `user_id` в `$fillable`, связь `user()` (`belongsTo`) |
| `tests/Feature/TaskAccessTest.php` | тесты | новый: изоляция данных, 403, редирект гостя, доступ после логаута |

## Views

| Файл | Что изменено |
|---|---|
| `resources/views/layouts/tasks.blade.php` | прежний Bootstrap-layout (Breeze перезаписал `layouts/app.blade.php`), добавлены имя пользователя и кнопка Logout (форма POST + `@csrf`) |
| `resources/views/tasks/*`, `categories/*` | `@extends('layouts.tasks')` вместо `layouts.app` |
| `resources/views/tasks/_form.blade.php` | ссылка «Добавить категорию», если категорий нет |
| `resources/views/categories/index.blade.php` | убран дубль сообщения об успехе |
| `resources/views/auth/login.blade.php` | ссылка на страницу регистрации |
| `resources/views/layouts/navigation.blade.php` | вместо Dashboard теперь «Sarcini» |

## Что добавил Breeze

- `routes/auth.php`: register, login, logout и др.
- `app/Http/Controllers/Auth/*`, `ProfileController.php`: логика авторизации. Я заменил только редирект `dashboard` на `tasks.index`.
- `resources/views/auth/*`, `profile/*`, `components/*`, `layouts/guest.blade.php`: страницы Breeze.
- `package.json`, `vite.config.js`, `resources/css`, `resources/js`, `public/build`: настройки и сборка фронтенда.
- Таблица `users` уже есть в стандартной миграции `0001_01_01_000000_create_users_table.php`. Пароль хранится как bcrypt-хеш.

`Gate::authorize`, `user_id`, `middleware('auth')`, `tasks.index`.