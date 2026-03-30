# Learning Management System (LMS)

## Overview
- Monolith Laravel 12 backend with Sanctum-authenticated API and Vue SPA frontend.
- Filament 5 admin for CRUD over users, courses, modules, materials, and assessments.
- Event-driven core: progress updates emit domain events to unlock next modules, record course progress, and notify clients.
- API-first: mobile-friendly endpoints under `api.php`; web guard for Filament.
- Dockerized stack (php-fpm, nginx, mysql, redis, node builder) for reproducible deploys.
- Service layer encapsulates business rules; controllers stay thin; responses via API Resources.

## Architecture
- **Presentation**: API controllers (Sanctum), API Resources, Vue SPA (resources/js), Filament admin (app/Filament).
- **Domain / Services**: Services orchestrate enroll/start course, module unlocks, test scoring, progress aggregation.
- **Persistence**: Eloquent models with repository-like services; migrations define normalized schema.
- **Events & Listeners**: `ModuleCompleted`, `TestSubmitted`, `ProgressUpdated`, `ModuleUnlocked`, `CourseProgressUpdated`.
- **Queues**: Redis-backed queue for async listeners (unlock notifications, stats).
- **Security**: Sanctum tokens for API; policies/guards for ownership checks.

## Database Schema (normalized)
- **users**: id, username, password, first_name, last_name, gender, image_path, group, course_level, remember_token, timestamps.
- **courses**: id, title, description, pass_percentage (default 70), is_active, order, timestamps.
- **modules**: id, course_id (fk), title, description, order, video_url, presentation_path, pass_percentage (override), is_active, timestamps.
- **materials**: id, module_id (fk), type (video|presentation|extra), title, url/path, meta (json), timestamps.
- **tests**: id, module_id (fk), question, order, timestamps.
- **test_answers**: id, test_id (fk), answer_text, is_correct (bool), order, timestamps.
- **user_courses**: id, user_id, course_id, started_at, completed_at, progress_percent, status (started|completed), timestamps.
- **user_module_progress**: id, user_id, module_id, status (locked|in_progress|completed), score, completed_at, unlocked_at, last_attempt_at, attempts, timestamps.
- **personal_access_tokens (Sanctum)**: standard Sanctum table for tokens.

## API Endpoints (API-first, Sanctum)
- **Auth**: POST `/api/login`, POST `/api/logout`.
- **Profile**: GET `/api/profile`, PUT `/api/profile` (update profile, avatar upload optional).
- **Courses**: GET `/api/courses` (list), POST `/api/courses/{id}/start`, GET `/api/my-courses`, GET `/api/courses/{id}` (details with modules/progress).
- **Modules**: GET `/api/courses/{id}/modules`, GET `/api/modules/{id}`.
- **Materials**: GET `/api/modules/{id}/materials`.
- **Tests**: GET `/api/modules/{id}/tests`, POST `/api/modules/{id}/submit-test`, GET `/api/modules/{id}/result`.
- **Progress**: GET `/api/courses/{id}/progress`, GET `/api/modules/{id}/progress`.

## Business Logic
1. **Authentication**: Admin creates users; API login issues Sanctum token; logout revokes token.
2. **Course start**: Creating/ensuring `user_courses` row; unlock first module.
3. **Module ordering**: Modules ordered per course; only first unlocked initially; next unlocks when current completed.
4. **Module completion**: Requires passing test: `score = (correct/total)*100`; compare with module/course `pass_percentage`.
5. **Progress persistence**: Store `user_module_progress` rows; recompute and persist course progress on changes.
6. **Unlock logic**: On `ModuleCompleted` (score >= pass%), emit `ModuleUnlocked` for next module.
7. **Materials**: Video (YouTube URL), presentation (file path), extra attachments supported via materials table.
8. **Profile**: Maintain demographic fields plus avatar upload; course_level/group for reporting.

## Event-Driven Flows (text diagrams)
- **Login**: User submits creds → AuthService validates → issue Sanctum token.
- **Start Course**: API `start` → CourseEnrollmentService creates `user_courses` (status started, progress 0) → unlock first module (`ModuleUnlocked`).
- **Submit Test**: API POST submit → AssessmentService scores → emit `TestSubmitted` → if pass emit `ModuleCompleted` → listener updates `user_module_progress` and course progress → unlock next module (`ModuleUnlocked`).
- **Progress Update**: Any module status change → `ProgressUpdated` listener recalculates course percent and writes to `user_courses`.

## Task Breakdown (execution order)
1. **Dependencies**: Add Sanctum, Filament 5, Vue stack (Vue 3 + router + pinia + axios), Redis client; configure Vite.
2. **Migrations**: Create schema tables listed above; add Sanctum tokens.
3. **Models & Relations**: User, Course, Module, Material, Test, TestAnswer, UserCourse, UserModuleProgress.
4. **Services**: AuthService, ProfileService, CourseService, ModuleService, AssessmentService, ProgressService; domain events.
5. **API Layer**: Controllers with thin actions calling services; API Resources for consistent output; routes in `routes/api.php`.
6. **Filament Admin**: Resources/pages/forms/tables for users, courses, modules, materials, tests/answers, user progress view.
7. **Vue Frontend Seed**: Basic SPA scaffolding (login, dashboard, course list, module view, test submission).
8. **Docker**: docker-compose with app (php-fpm), nginx, mysql, redis, node builder; env templates; make targets.
9. **Agents & Skills**: Add `agents/` and `skills/` directories for project automation notes/templates.
10. **Testing**: Pest/PHPUnit for services and routes; minimal Vue component/API tests.

## Conventions
- Service layer only place for business logic; controllers delegate.
- Use API Resources for all responses.
- Queue listeners for unlock/progress events (Redis driver).
- Keep module unlock decisions deterministic and persisted (no on-the-fly only).
- Prefer transactions around multi-write operations (test submission, progress updates).

