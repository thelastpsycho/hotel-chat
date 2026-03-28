# Phase 1: Foundation & Core Authentication - Context

**Gathered:** 2026-03-28
**Status:** Ready for planning

## Phase Boundary

Multi-tenant system foundation with:
- Staff authentication (email/password, JWT, roles: Admin/Manager/Staff)
- Guest room-based sessions (JWT with room_id, no password)
- Hotel & room management with QR code generation
- API infrastructure (versioned, rate-limited, validated)
- Infrastructure setup (logging, backups, monitoring)

## Implementation Decisions

### JWT & Sessions
- **D-01:** Staff authentication uses single long-lived JWT token (7 day expiry) stored in httpOnly cookie
- **D-02:** Guest room-based sessions last 24 hours from first scan, with auto-renewal on activity
- **D-03:** Staff JWT payload includes: user_id, hotel_id, role, department_access[]
- **D-04:** Guest JWT payload includes: room_id, hotel_id, expires_at

### Claude's Discretion
- Multi-tenancy enforcement approach (middleware vs query scopes)
- Authentication library choice (Laravel Sanctum vs custom vs 3rd party)
- API response format standardization
- Rate limiting strategy (per user/IP/endpoint)
- QR code URL structure and format
- Logging infrastructure approach
- Database migration strategy

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project Documentation
- `.planning/PROJECT.md` — Full project vision, tech stack decisions, constraints
- `.planning/REQUIREMENTS.md` — Complete v1 requirements with acceptance criteria
- `.planning/ROADMAP.md` — Phase 1 scope and success criteria

No external specs — requirements fully captured in decisions above.

## Existing Code Insights

This is a greenfield project. No existing code patterns or components to reference.

### Reusable Assets
- None (new project)

### Established Patterns
- None (new project)

### Integration Points
- Backend: `/backend` (Laravel)
- Frontend: `/frontend` (Next.js)
- Shared types: `/packages/types`

## Specific Ideas

No specific requirements — open to standard approaches for infrastructure decisions.

## Deferred Ideas

None — discussion stayed within phase scope.

---

*Phase: 01-foundation-core-authentication*
*Context gathered: 2026-03-28*
