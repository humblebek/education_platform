# Project Skills Catalog

Defines reusable "skills" (capabilities) that agents or engineers can invoke.

## Skill Format
```
- id: unique slug
  name: Human readable name
  description: Summary of capability
  owner: Team/agent responsible
  inputs: Required data
  outputs: Expected artifacts
  triggers: Events that should invoke the skill
```

## Current Skills
- `skill:lms.migrations`
  - **Description**: Generate and maintain normalized LMS migrations.
  - **Owner**: Build agent / Backend team.
  - **Inputs**: Entity specs, constraints.
  - **Outputs**: Laravel migration files + tests.
  - **Triggers**: Schema changes, new entities.
- `skill:lms.progress-service`
  - **Description**: Implement/update progress tracking service + events.
  - **Owner**: Build agent / Backend team.
  - **Inputs**: Business rules, scoring thresholds.
  - **Outputs**: Service class, events, listeners, coverage tests.
  - **Triggers**: Logic updates, new course types.
- `skill:lms.filament-admin`
  - **Description**: Scaffold/maintain Filament resources.
  - **Owner**: Build agent / Admin squad.
  - **Inputs**: CRUD requirements, form fields.
  - **Outputs**: Filament resources, tables, actions.
  - **Triggers**: New entities, admin UX requests.
- `skill:lms.api-docs`
  - **Description**: Keep API and domain documentation current (`project.md`).
  - **Owner**: Plan agent / Tech writers.
  - **Inputs**: Endpoint changes, version notes.
  - **Outputs**: Updated docs, change log entries.
  - **Triggers**: API additions/changes, releases.
- `skill:lms.domain-architecture`
  - **Description**: Model entities, relationships, and boundaries for the LMS domain.
  - **Owner**: Architect agent.
  - **Inputs**: Business rules, legacy constraints.
  - **Outputs**: ERDs, ADRs, service contracts.
  - **Triggers**: New modules/features impacting schema or services.
- `skill:lms.events`
  - **Description**: Define and evolve domain events plus listener choreography.
  - **Owner**: Architect agent.
  - **Inputs**: Event sourcing needs, progress rules.
  - **Outputs**: Event classes, sequencing diagrams.
  - **Triggers**: New workflows, integration hooks.
- `skill:lms.auth`
  - **Description**: Manage Sanctum auth, guards, and policies.
  - **Owner**: Backend agent.
  - **Inputs**: Credential rules, token scopes.
  - **Outputs**: Auth services, middleware, tests.
  - **Triggers**: Auth changes, security reviews.
- `skill:ui.vue-shell`
  - **Description**: Bootstrap and maintain the Vue SPA shell (routing, layout, state).
  - **Owner**: Frontend agent.
  - **Inputs**: UX flows, API contracts.
  - **Outputs**: Vue components, router config.
  - **Triggers**: New navigation flows, layout updates.
- `skill:ui.api-client`
  - **Description**: Create API client layers, composables, and error handling for the SPA.
  - **Owner**: Frontend agent.
  - **Inputs**: Endpoint specs, auth tokens.
  - **Outputs**: Axios instances, composables, unit tests.
  - **Triggers**: API additions, refactors.
- `skill:qa.api`
  - **Description**: Execute automated API regression suites and smoke tests.
  - **Owner**: QA agent.
  - **Inputs**: Endpoint list, fixtures.
  - **Outputs**: Test scripts, reports.
  - **Triggers**: Backend releases, hotfixes.
- `skill:qa.ui`
  - **Description**: Validate SPA flows end-to-end via Cypress/Playwright.
  - **Owner**: QA agent.
  - **Inputs**: User journeys, staging URL.
  - **Outputs**: E2E suites, screenshots, bug tickets.
  - **Triggers**: Frontend releases.
- `skill:qa.load`
  - **Description**: Run load/performance tests for critical endpoints.
  - **Owner**: QA agent.
  - **Inputs**: Target scenarios, thresholds.
  - **Outputs**: Load test scripts, metrics.
  - **Triggers**: Before launches, traffic spikes.
- `skill:ops.docker`
  - **Description**: Maintain Dockerfiles, compose stacks, and runtime images.
  - **Owner**: DevOps agent.
  - **Inputs**: Service requirements, env vars.
  - **Outputs**: Dockerfiles, compose.yaml, build docs.
  - **Triggers**: Dependency upgrades, env changes.
- `skill:ops.ci`
  - **Description**: Configure CI pipelines for build/test/deploy.
  - **Owner**: DevOps agent.
  - **Inputs**: Repo layout, test commands.
  - **Outputs**: CI workflows, badges, secret docs.
  - **Triggers**: New stages, branching strategies.
- `skill:ops.monitoring`
  - **Description**: Set up logging/metrics/alerts for the LMS stack.
  - **Owner**: DevOps agent.
  - **Inputs**: SLOs, infra endpoints.
  - **Outputs**: Dashboards, alert policies.
  - **Triggers**: Release hardening, incidents.
- `skill:ops.status-report`
  - **Description**: Compile weekly status, blockers, and release readiness.
  - **Owner**: Plan & DevOps agents.
  - **Inputs**: Sprint burndown, deployment logs.
  - **Outputs**: Status docs, stand-up notes.
  - **Triggers**: Weekly cadence, exec requests.

Add/update skills as the platform grows to keep automation hooks explicit.

