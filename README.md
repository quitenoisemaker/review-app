# Applicant Review Workflow

A recruiter applicant review workflow built as a single Laravel + React (Inertia + TypeScript) application. Recruiters can select a role, filter applicants by status, and record review decisions (`Shortlisted` or `Declined`) for `New` applications with strict backend business-rule validation and database persistence.

## Technology Stack

- **Backend:** PHP 8.3+, Laravel 13, Eloquent ORM, Laravel API Resources, Form Requests
- **Frontend:** React 19, TypeScript (strict mode), Inertia.js v3, Tailwind CSS v4, Vite+ (`vp`)
- **Database:** MySQL 8+ (local development) / SQLite in-memory (automated tests)
- **Testing & Formatting:** Pest v4 (`pestphp/pest`, `pestphp/pest-plugin-laravel`), Laravel Pint, `vp check`, `tsc`

## Implemented Features

### Application Queue

- **Application listing & role filtering (`GET /api/roles`, `GET /api/applications?role_id={id?}&status={status?}`):** Displays all applicants with their name, associated role, and current status by default (`All Roles`), and strictly scopes results to the selected role when a role is chosen.
- **Combined role + status filtering:** Supports filtering by `All`, `New`, `Shortlisted`, or `Declined` within the selected role.
- **Sample seed data:** `RecruitmentSeeder` seeds two sample roles (_Senior Backend Engineer_ and _Full-Stack Product Engineer_) with applicants across `New`, `Shortlisted`, and `Declined` statuses.

### Review Decisions

- **Decision endpoint (`PATCH /api/applications/{application}/decision`):** Allows transitioning `New` applications to `Shortlisted` or `Declined`.
- **Backend state-transition enforcement:** Rejects `Shortlisted -> Declined`, `Declined -> Shortlisted`, `Shortlisted -> New`, `Declined -> New`, `New -> New`, and any unsupported status value with HTTP `422 Unprocessable Entity` and a clear error message, leaving the database record unchanged.
- **Persistence & frontend resilience:**
    - Confirmed decisions persist in the database and remain after refreshing the page.
    - Action buttons are disabled with a loading state while saving to prevent duplicate submissions.
    - Displayed status updates only after backend `200 OK` confirmation; failed requests display an understandable error banner and preserve the last saved status.

## Installation & Setup

### Prerequisites

- PHP `^8.3` with Composer
- Node.js `^22` with npm
- MySQL (or SQLite if preferred for local development)

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Configuration

Copy `.env.example` to `.env` if `.env` does not already exist, and generate an application key only if `APP_KEY` is empty:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database connection in `.env` (for example, local MySQL):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=review-app
DB_USERNAME=root
DB_PASSWORD=
```

_(Ensure the `review-app` database exists before migrating, or switch `DB_CONNECTION=sqlite` and create `database/database.sqlite`.)_

### 3. Database Migration & Seeding

Run migrations and seed the two sample roles and applicants:

```bash
php artisan migrate
php artisan db:seed
```

To reset and re-seed from scratch:

```bash
php artisan migrate:fresh --seed
```

### 4. Build & Run the Application

Build frontend assets (or run Vite in dev mode):

```bash
npm run build
```

Start the Laravel development server:

```bash
php artisan serve
```

Visit `http://localhost:8000` to open the **Applicant Review Queue**.

_(For hot-reloading during local development, run `npm run dev` alongside `php artisan serve`.)_

## Running Automated Tests & Checks

Automated tests use **Pest** against an in-memory SQLite database configured in `phpunit.xml`.

Run the full Pest test suite (all application workflow tests + starter tests):

```bash
php vendor/bin/pest
```

Run only the applicant review workflow tests:

```bash
php vendor/bin/pest tests/Feature/Applications
```

Run code formatting, type checking, and frontend checks:

```bash
php vendor/bin/pint --test
npm run types:check
npm run check
```

## Architecture & Important Technical Decisions

### Service-Oriented Backend with Separated Validation Layers

- **Thin Controllers:** `RoleController`, `ApplicationController`, and `ApplicationDecisionController` delegate to `ApplicationService` and `ApplicationDecisionService` and return `RoleResource` / `ApplicationResource` responses rather than raw Eloquent models.
- **Request Validation vs. Business-Rule Validation (Key Technical Decision):**
    - `UpdateApplicationDecisionRequest` validates request structure and ensures `status` is a recognized `ApplicationStatus` enum value.
    - `ApplicationDecisionService` enforces domain state transitions via `ApplicationStatus::canTransitionTo()` inside a `DB::transaction()`, raising Laravel's native `ValidationException::withMessages(...)` (`422`) when a transition is disallowed.
    - Keeping business rules in the service ensures transition invariants hold even if the service is invoked outside HTTP, without introducing unnecessary custom exception boilerplate.
- **No Optimistic Status Mutation:** The React UI (`resources/js/pages/applications/index.tsx`) updates an application's displayed status only after receiving a `200 OK` response from Laravel, guaranteeing the UI never misrepresents failed decisions.
- **Assumptions:**
    - Single-recruiter workflow without authentication (per requirements; existing starter Fortify routes were preserved untouched while `/` and `/api/*` remain directly accessible).
    - No undo/re-open actions, bulk actions, or notifications.

## Implementation Notes & Time Spent

Work was completed in phased increments within the two-hour assessment window:

- **Project Inspection & Architecture Planning:** ~15 min (inspected starter Laravel 13 + Inertia/React/TS setup, MySQL connection, `.env`, and testing configuration).
- **Phase 1 — Backend Foundation:** ~25 min (installed Pest v4, created `ApplicationStatus` enum, `roles`/`applications` migrations, models, factories, `RecruitmentSeeder`, `ApplicationService`, `ApplicationIndexRequest`, API Resources, thin controllers, and queue tests).
- **Phase 2 — Decision Workflow:** ~20 min (`UpdateApplicationDecisionRequest`, `ApplicationDecisionService`, `ApplicationDecisionController`, `PATCH /api/applications/{application}/decision`, and decision transition tests).
- **1-Hour Progress Checkpoint:** ~5 min (recorded verified backend progress, next steps, and delivery risks in `README.md`).
- **Phase 3 — React Frontend:** ~30 min (typed API client `applications-api.ts`, reusable components under `resources/js/components/applications/`, `applications/index.tsx`, TypeScript/lint/production Vite build).
- **Phase 4 — Integration & Verification:** ~15 min (added Inertia + reload-persistence integration tests; ran full 59-test Pest suite and Pint checks).
- **Phase 5 — Final Documentation:** ~10 min (completed setup, testing, architecture, and AI disclosure documentation).

**Total Time:** ~120 minutes.

## Progress Checkpoint History (~1-Hour Mark)

At the one-hour mark, Phases 1 and 2 (database schema, two seeded roles, queue filtering API, decision transition API, and 14 Pest tests) were complete and verified green, with Phase 3 (React UI), Phase 4 (full integration verification), and Phase 5 (final README) queued next. All planned items have since been completed.

## AI-Assisted Development Disclosure

- **Tasks AI Helped With:** Drafting the phased implementation plan, scaffolding the backend service/request/resource/controller classes, generating Pest feature test datasets for valid and invalid status transitions, and structuring the modular React + TypeScript components and API client.
- **How AI Output Was Verified:**
    - Inspected every generated file against project conventions and business rules.
    - Executed actual database migrations and seeding against local MySQL (`php artisan migrate`, `php artisan db:seed`).
    - Executed the full Pest test suite (`59 passed, 0 failed, 245 assertions`), Laravel Pint (`passed`), TypeScript strict check (`tsc --noEmit`, 0 errors), `vp check` (0 warnings/errors), and `npm run build` (`vp build`).
- **Suggestions Modified or Rejected:**
    - **Rejected custom exception class (`InvalidStatusTransitionException`):** Replaced with Laravel's built-in `ValidationException::withMessages(...)` to avoid unnecessary abstraction while preserving consistent HTTP `422` JSON responses.
    - **Rejected `lockForUpdate()` row locking:** Removed unnecessary pessimistic locking inside the decision transaction since the workflow assumes a single recruiter.
    - **Removed Larastan from scope:** Focused verification on Pest, Laravel Pint, `tsc`, and `vp check` to respect the two-hour budget.
    - **Preserved existing `APP_KEY`:** Verified `.env` already had a valid `APP_KEY` before running commands and avoided overwriting it.

## Remaining Limitations & Unfinished Work

- **Frontend automated tests:** Backend HTTP endpoints, business rules, database persistence, and Inertia page rendering are covered by 17 Pest feature tests (59 total with starter tests), while frontend UI interactions are verified via TypeScript strict checking, linting, and production build rather than browser/component tests (e.g., Vitest/Playwright).
- **No pagination or search:** The queue renders all applicants for the selected role/status directly; pagination would be a natural next step for high-volume roles.
