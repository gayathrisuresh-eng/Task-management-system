# TaskFlow

A premium task management web app built with **Laravel**, plain **CSS** and vanilla **JavaScript** (no Tailwind, no build step).

## Features

- Own authentication: register, login, logout, rate-limited login, password strength meter
- Tasks CRUD with priority, status, due date, category
- Categories with colors (CRUD, modal forms, live preview)
- Search, filters (status, priority, category, due date), sorting, custom pagination
- Dashboard: stat cards, Chart.js charts, upcoming and recently completed tasks
- AJAX task toggle with optimistic UI and Undo
- Kanban board with drag and drop (touch fallback included)
- Profile: update details, change password, delete account
- Light / dark theme, fully responsive, keyboard shortcuts (`N`, `/`, `T`)
- Policies for authorization, Form Requests for validation
- 80+ automated tests

## Tech stack

Laravel · PHP 8.3 · MySQL · Blade · Vanilla JS · Chart.js · PHPUnit

## Setup (Laragon)

```bash
git clone <your-repo-url> taskflow
cd taskflow
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (`taskflow`) and update `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

Open `http://taskflow.test` (Laragon auto virtual host).
Demo login: `demo@taskflow.test` / `password`

## Tests

Create a separate database `taskflow_test` (see `phpunit.xml`), then:

```bash
php artisan test
```

## Project structure

```
app/Http/Controllers   Auth, Dashboard, Task, Board, Category, Profile
app/Http/Requests      TaskRequest, CategoryRequest
app/Models             User, Task, Category (query scopes)
app/Policies           TaskPolicy, CategoryPolicy
public/css             variables, base, layout, components, pages/*
public/js              api, modal, toast, tasks, board, dashboard ...
resources/views        layouts, partials, pages
tests/Feature          Auth, Task, Filter, Dashboard, Ajax, Board, Profile
```

## Screenshots

Add screenshots here (landing, dashboard, tasks, board, dark mode).

## License

MIT