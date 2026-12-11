# CodeIgniter 4 News App

## Student Details

- **Name:** B.Harshith
- **Registration Number:** 24UG00354

## Project Overview

This project is a News Application redeveloped in **CodeIgniter 4** following MVC architecture and security best practices.

### Key Implemented Features

- **MVC Structure, Routing & Shared Layout:**
  - Models (`app/Models/NewsModel.php`, `app/Models/UserModel.php`), Controllers (`Pages`, `News`, `Auth`, `Admin\NewsController`), and Views organized by feature.
  - Shared CodeIgniter 4 View Layout (`app/Views/layouts/main.php`) extended across public, authentication, admin, and error pages.
  - Explicit route definitions in `app/Config/Routes.php` for public pages, authentication, and the `/admin` route group.
- **Models, Migrations & Admin CRUD (Validation, Image Upload & Pagination):**
  - Database migrations (`CreateUsersTable`, `CreateOrUpdateNewsTable`) and database seeder (`InitialSeeder`) in `app/Database/`.
  - Admin CRUD (`create`, `edit`, `update`, `delete`) with server-side validation for title, body, and optional image uploads (`JPG`, `PNG`, `WebP` up to 2 MB stored in `public/uploads/news/`).
  - Server-side pagination (5 items per page) on both `/news` and `/admin/news` using a plain HTML pager (`app/Views/pagers/plain.php`).
- **Authentication, Four Roles, Route Filters & Publish Workflow:**
  - Session-based login/logout (`app/Controllers/Auth.php`) with `password_verify()` and session ID regeneration.
  - Four user roles (`admin`, `editor`, `author`, `reader`) enforced via `AuthFilter` (`auth`) and `RoleFilter` (`role`) in `app/Filters/`.
  - Article publish workflow: `draft` → `pending_review` (`submit`) → `published` (`publish`) → `archived` (`archive`), plus `reject` (`pending_review` → `draft`). Only `published` articles appear in the public archive.
- **Security Controls:**
  - CSRF protection (`'POST' => ['csrf']` in `app/Config/Filters.php` and `csrf_field()` on all POST forms).
  - Context-appropriate output escaping (`esc(...)`) in all views.
  - Route-level role filters and controller-level ownership/status authorization checks (`Admin\NewsController`).

## Setup & Running Locally

1. Configure your database connection and `app.baseURL` in `.env` (for example, `http://localhost:8080/`).
2. Run database migrations and seed sample data:
   ```bash
   php spark migrate
   php spark db:seed InitialSeeder
   ```
3. Start the local development server:
   ```bash
   php spark serve
   ```
4. Open `http://localhost:8080/` in your browser.

## Demo Accounts

For local testing and evaluation, `InitialSeeder` creates four accounts covering all four roles.

Default password for all demo accounts: `password123`

| Email | Role | Permissions |
| --- | --- | --- |
| `admin@example.com` | `admin` | Full admin CRUD on all articles, image upload, and workflow transitions (`submit`, `publish`, `reject`, `archive`, `delete`). |
| `editor@example.com` | `editor` | View and edit all articles, image upload, and workflow transitions (`submit`, `publish`, `reject`, `archive`, `delete`). |
| `author@example.com` | `author` | Create drafts (with image upload), view/edit own `draft` and `pending_review` articles, and submit drafts for review (`submit`). Blocked from publishing, deleting, or editing other/published articles. |
| `reader@example.com` | `reader` | Authenticated public reading only (`/news` and `/news/{slug}`); blocked (`403 Forbidden`) from all `/admin/*` routes. |

## Key Routes

- **Public:** `/`, `/about`, `/news`, `/news/{slug}` (published articles only, paginated)
- **Authentication:** `/login` (`GET`/`POST`), `/logout` (`POST`)
- **Admin & Workflow (authenticated + role-filtered):**
  - `GET /admin/news` — List and filter articles (`admin`, `editor`, `author`)
  - `GET /admin/news/new`, `POST /admin/news` — Create article (`admin`, `editor`, `author`)
  - `GET /admin/news/{id}/edit`, `POST /admin/news/{id}/update` — Edit/update article (`admin`, `editor`, or owning `author` on `draft`/`pending_review`)
  - `POST /admin/news/{id}/submit` — Submit `draft` for review (`admin`, `editor`, or owning `author`)
  - `POST /admin/news/{id}/publish`, `reject`, `archive`, `delete` — Editorial workflow & deletion (`admin`, `editor` only)
