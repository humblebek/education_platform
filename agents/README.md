# Project Agents

Centralized definitions for automation agents supporting the LMS delivery pipeline.

## Directory Structure
- `agents/README.md`: overview (this file)
- `agents/templates/`: reusable task prompts
- `agents/logs/`: execution notes per sprint
- `agents/{agent}/README.md`: detailed charter, workflows, and skill hooks per agent

## Available Agents
| Agent | Charter | Primary Skills | Deliverables |
| --- | --- | --- | --- |
| Plan | Break product goals into milestones, surface risks, maintain roadmaps | `skill:lms.api-docs`, `skill:ops.status-report` | Ordered plans, dependency maps |
| Architect | Owns domain modeling, service boundaries, event design | `skill:lms.domain-architecture`, `skill:lms.events` | Architecture memos, decision records |
| Backend | Implements Laravel services, controllers, events, tests | `skill:lms.migrations`, `skill:lms.progress-service`, `skill:lms.auth` | Code patches, migrations, coverage reports |
| Frontend | Builds Vue SPA flows that consume the API | `skill:ui.vue-shell`, `skill:ui.api-client` | Components, composition functions, UI tests |
| Admin | Maintains Filament resources/pages for all entities | `skill:lms.filament-admin` | Admin resources, forms, tables |
| QA | Validates features end-to-end, regression sweeps | `skill:qa.api`, `skill:qa.ui`, `skill:qa.load` | Test plans, reports, failure logs |
| DevOps | Owns Docker, CI/CD, observability, and release automation | `skill:ops.docker`, `skill:ops.ci`, `skill:ops.monitoring` | Compose files, pipeline configs, runbooks |

## Agent Guidelines
1. Keep prompts concise and objective-driven.
2. Always include acceptance criteria in the task description.
3. Capture outcomes in `agents/logs/{date}-{agent}.md` for traceability.
4. Prefer delegating repeatable workflows to agents before manual execution.
5. Map every dispatched task to at least one skill from `skills/README.md` to ensure coverage.

## Adding a New Agent
1. Create `agents/{agent-name}/` for artifacts.
2. Add entry to the table above.
3. Include prompt template + usage notes.
4. Reference in `project.md` under "Agents & Skills".
5. Link relevant skills (existing or new) so automation is discoverable.
