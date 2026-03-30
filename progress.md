# Project Progress Log

_All timestamps UTC unless noted._

## 2026-03-30
### Completed
- Scaffolded Laravel 12 backend in `backend/`, installed Sanctum, Filament 5 (Livewire 3), Spatie Permission.
- Auth/user domain updates: extended `users` migration for username-first auth, added profile fields, Sanctum tokens enabled on `App\Models\User` plus course/progress relations.
- LMS schema: created migrations/models for courses, modules, materials, tests, test answers, user_courses, user_module_progress; ran `php artisan migrate:fresh` to verify.
- Domain enums: `UserCourseStatus`, `ModuleProgressStatus`, `MaterialType` with model casts.
- Documentation: Authored `project.md` (architecture/task map), `agents/` + charters, `skills/` catalog.
- Docker: added `docker-compose.yml`, PHP-FPM + Nginx + MySQL + Redis + Node services, `.dockerignore`, `backend/.env.docker`, and runtime instructions in `docker/README.md`.
- Upgraded Filament to v5 + Livewire 4, published `AdminPanelProvider`, generated base resources (Users, Courses, Modules, Materials, Tests, TestAnswers), and set Uzbek (`uz`) as default locale for Filament/admin UI.
- Localized all Filament resources (labels, forms, tables), enhanced panel branding/UX, added Uzbek translations, and introduced a Tests→Answers relation manager for inline answer editing.
- Added domain service layer (AuthService, CourseService, ModuleService, ProgressService, AssessmentService) plus domain events for unlock/completion/progress to support upcoming API controllers.

### Next Up
1. Implement service layer (AuthService, CourseService, ModuleService, AssessmentService, ProgressService) with events/listeners for module unlock + course progress.
2. Wire up service layer into API controllers/resources for the documented endpoints using Sanctum auth.
3. Flesh out Filament resources: add nested materials/tests management, validation, and progress dashboards.
4. Seed Vue SPA shell (login dashboard, courses/modules/tests) consuming the API.
5. Integrate Docker workflow into CI (GitHub Actions) and add automated smoke/end-to-end tests for API + Filament.
