# Item Inspection Management System

A full-stack web application for managing item inspections through a structured workflow: **open → for_review → completed**.

The system consists of:
- **Backend (BE):** Laravel 12 RESTful API with PostgreSQL
- **Frontend (FE):** Vue 3 + TypeScript Single-Page Application

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend framework | Laravel 12 (PHP 8.3+) |
| Database | PostgreSQL 16 |
| Frontend framework | Vue 3 + TypeScript |
| Build tool | Vite 8 |
| State management | Vuex 4 |
| HTTP client | Axios |
| Form validation | vee-validate + yup |
| Testing (BE) | PHPUnit 11 |
| Testing (FE) | Vitest + @testing-library/vue |

---

## Prerequisites

| Tool | Minimum version |
|---|---|
| Docker + Docker Compose | 24+ |
| PHP | 8.3+ |
| Composer | 2+ |
| Node.js | 20+ |
| npm / pnpm | - |

---

## Running the Projects

### Option A: Docker (Recommended)

This starts the Laravel app and PostgreSQL database together.

```bash
cd BE
cp .env.example .env        # only needed on first run
docker compose up --build
```

The backend will be available at `http://localhost:8000`.

Migrations and seeders run automatically via the Docker entrypoint on startup.

---

### Option B: Local (Two Terminals)

**Terminal 1 — Backend**

```bash
cd BE
cp .env.example .env        # configure DB_* values for your local PostgreSQL
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Backend available at `http://localhost:8000`.

**Terminal 2 — Frontend**

```bash
cd FE
cp .env.example .env        # set VITE_API_BASE_URL=http://localhost:8000/api/v1
npm install
npm run dev
```

Frontend available at `http://localhost:3000`.

---

### Access URLs

| Service | URL |
|---|---|
| Frontend app | http://localhost:3000 |
| Backend API | http://localhost:8000/api/v1 |
| API docs | http://localhost:8000/api/documentation |

---

## Running Tests

**Backend**

```bash
cd BE
php artisan test --compact
```

**Frontend**

```bash
cd FE
npm run test
```

**Frontend with coverage**

```bash
cd FE
npm run test:coverage
```

---

## Creating a New Feature

### Backend Flow

Follow this order when implementing a new backend feature:

1. **Migration** — create the table or alter an existing one
   ```bash
   php artisan make:migration create_example_table
   php artisan migrate
   ```

2. **Model** — define relationships and casts only; no business logic
   ```bash
   php artisan make:model Example
   ```

3. **Form Request** — all write endpoint validation lives here
   ```bash
   php artisan make:request StoreExampleRequest
   ```

4. **Service** — all business logic and transaction orchestration
   ```bash
   php artisan make:class App/Services/ExampleService
   ```

5. **Repository** — database access only; no workflow decisions
   ```bash
   # Implement App\Repositories\Contracts\ExampleRepositoryInterface
   # Implement App\Repositories\Eloquent\ExampleRepository
   ```

6. **Resource** — API response transformation; never return Eloquent models directly
   ```bash
   php artisan make:resource ExampleResource
   ```

7. **Controller** — thin; receives request, delegates to service, returns resource
   ```bash
   php artisan make:controller Api/V1/ExampleController --api
   ```

8. **Routes** — register under `/api/v1` prefix in `routes/api.php`

9. **Tests** — feature tests for happy path and failure path
   ```bash
   php artisan make:test Feature/ExampleTest
   ```

10. **Format** — run Pint before finalizing
    ```bash
    vendor/bin/pint --dirty --format agent
    ```

---

### Frontend Flow

Follow this order when implementing a new frontend feature:

1. **Feature folder** — create `src/features/<feature-name>/` with subfolders:
   `components/`, `views/`, `composables/`

2. **API module** — raw HTTP calls only, no state management
   ```
   src/api/modules/<feature>.api.ts
   ```

3. **Store module** — holds reactive state; actions dispatch to API module
   ```
   src/store/modules/<feature>.store.ts
   ```
   Register the module in `src/store/index.ts`.

4. **Composables** — bridge between store and components; handle loading/error state
   ```
   src/features/<feature-name>/composables/use<Feature>.ts
   ```

5. **Components and Views** — feature components use composables only; views are thin wrappers
   ```
   src/features/<feature-name>/components/<Feature>Component.vue
   src/features/<feature-name>/views/<Feature>View.vue
   ```

6. **Validation schemas** — define yup schemas in a dedicated file
   ```
   src/features/<feature-name>/schemas/<feature>-create.schema.ts
   ```

7. **Routes** — add lazy-loaded routes to the feature route file
   ```
   src/features/<feature-name>/<feature>.routes.ts
   ```
   Register in `src/router/routes/index.ts`.

8. **Tests** — unit tests for utils, component tests for UI behavior, integration tests for flows
   ```
   tests/unit/
   tests/component/features/
   tests/integration/<feature-name>/
   ```

---

## API Response Contract

All API responses follow this standard envelope:

**Success — list**
```json
{
  "status_code": 200,
  "message": "Success get inspection list.",
  "items": [],
  "meta": {
    "total_page": 1,
    "total": 0,
    "page": 1,
    "per_page": 10
  },
  "success": true,
  "version": "1.0.0"
}
```

**Success — detail**
```json
{
  "status_code": 200,
  "message": "Success get inspection detail.",
  "data": {},
  "success": true,
  "version": "1.0.0"
}
```

**Error**
```json
{
  "success": false,
  "error_message": "Business error message.",
  "stack_trace": null,
  "errors": null,
  "status_code": 422,
  "version": "1.0.0"
}
```

> `stack_trace` is always `null` outside the local environment.

---

## Architecture Reference

- Backend architecture rules: [`BE/CLAUDE.md`](BE/CLAUDE.md)
- Frontend architecture rules: [`FE/project-structure.md`](FE/project-structure.md)
