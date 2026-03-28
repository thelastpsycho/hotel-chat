<!-- GSD:project-start source:PROJECT.md -->
## Project

**Hotel Guest Request System**

A multi-tenant hotel guest request system with AI-powered chat. Guests access via room-specific QR codes or embedded web widget, get AI-powered FAQ responses via OpenAI GPT, and make service requests. AI classifies and routes requests to the appropriate department (Housekeeping, Engineering/Maintenance, Food & Beverage, Front Desk/Concierge, General). Staff see department-filtered dashboards with real-time WebSocket updates. Available 24/7 with full analytics and audit logging.

**Core Value:** **Streamline hotel communication through intelligent chat-based routing that improves operational efficiency and guest experience.**

If everything else fails, a guest must be able to make a request and have it reach the right staff. This is the one thing that drives all prioritization.

### Constraints

- **Tech stack**: Laravel, Next.js, PostgreSQL, OpenAI GPT, Laravel Echo Server, Tailwind CSS — chosen for ecosystem maturity and developer velocity
- **Budget**: No hard constraints — build efficiently but don't cut corners on quality
- **Timeline**: No hard deadline — prioritize quality and completeness over speed
- **Deployment**: Self-hosted (no cloud vendor lock-in)
- **Data residency**: Full data retention with audit logs for compliance
<!-- GSD:project-end -->

<!-- GSD:stack-start source:STACK.md -->
## Technology Stack

Technology stack not yet documented. Will populate after codebase mapping or first phase.
<!-- GSD:stack-end -->

<!-- GSD:conventions-start source:CONVENTIONS.md -->
## Conventions

Conventions not yet established. Will populate as patterns emerge during development.
<!-- GSD:conventions-end -->

<!-- GSD:architecture-start source:ARCHITECTURE.md -->
## Architecture

Architecture not yet mapped. Follow existing patterns found in the codebase.
<!-- GSD:architecture-end -->

<!-- GSD:workflow-start source:GSD defaults -->
## GSD Workflow Enforcement

Before using Edit, Write, or other file-changing tools, start work through a GSD command so planning artifacts and execution context stay in sync.

Use these entry points:
- `/gsd:quick` for small fixes, doc updates, and ad-hoc tasks
- `/gsd:debug` for investigation and bug fixing
- `/gsd:execute-phase` for planned phase work

Do not make direct repo edits outside a GSD workflow unless the user explicitly asks to bypass it.
<!-- GSD:workflow-end -->



<!-- GSD:profile-start -->
## Developer Profile

> Profile not yet configured. Run `/gsd:profile-user` to generate your developer profile.
> This section is managed by `generate-claude-profile` -- do not edit manually.
<!-- GSD:profile-end -->
