# Hotel Guest Request System

## What This Is

A multi-tenant hotel guest request system with AI-powered chat. Guests access via room-specific QR codes or embedded web widget, get AI-powered FAQ responses via OpenAI GPT, and make service requests. AI classifies and routes requests to the appropriate department (Housekeeping, Engineering/Maintenance, Food & Beverage, Front Desk/Concierge, General). Staff see department-filtered dashboards with real-time WebSocket updates. Available 24/7 with full analytics and audit logging.

## Core Value

**Streamline hotel communication through intelligent chat-based routing that improves operational efficiency and guest experience.**

If everything else fails, a guest must be able to make a request and have it reach the right staff. This is the one thing that drives all prioritization.

## Requirements

### Validated

(None yet — ship to validate)

### Active

#### Multi-Hotel & Access
- [ ] **MULTI-01**: Multiple hotels can be managed in a single system with proper isolation
- [ ] **ROOM-01**: Each room has a unique QR code that guests can scan to access the chat
- [ ] **AUTH-01**: Guests access via room-based sessions (JWT with room_id embedded)
- [ ] **ADMIN-01**: Per-hotel admin manages their own hotel's rooms, staff, and settings
- [ ] **QR-01**: In-app QR code generator for creating printable QR codes per room

#### Guest Experience
- [ ] **CHAT-01**: Guests can send text messages through the chat interface
- [ ] **AI-FAQ-01**: AI responds to common questions automatically (hours, wifi, checkout, etc.)
- [ ] **REQ-01**: Guests can make service requests via natural language
- [ ] **ROUTE-01**: AI classifies requests and routes to appropriate department
- [ ] **STATUS-01**: Guests see live status updates for their requests in chat (pending → in progress → completed)
- [ ] **WIDGET-01**: Embeddable chat widget for hotel websites
- [ ] **PAGE-01**: Standalone chat page accessible via QR code
- [ ] **GREET-01**: Friendly greeting message when guests first open the chat

#### Departments
- [ ] **DEPT-01**: Support for 5 departments (Housekeeping, Engineering/Maintenance, F&B, Front Desk/Concierge, General)

#### Staff Workflow
- [ ] **STAFF-01**: Department-filtered dashboards (staff only see requests for their departments)
- [ ] **ASSIGN-01**: Managers can assign requests to specific staff members
- [ ] **UPDATE-01**: Staff can update request status (pending, in progress, completed)
- [ ] **REAL-01**: Real-time dashboard updates via WebSockets (Laravel Echo Server)
- [ ] **RESP-01**: Staff can respond to guests via chat

#### Notifications
- [ ] **NOTIF-G-01**: Guests receive browser push notifications for status changes
- [ ] **NOTIF-S-01**: Staff receive browser push + Telegram notifications when assigned requests
- [ ] **NOTIF-M-01**: Managers receive alerts for escalations and delays

#### Analytics & Admin
- [ ] **ANAL-01**: Request volume metrics (total, by department, by hotel)
- [ ] **ANAL-02**: Response time tracking (average, by department, by staff)
- [ ] **ANAL-03**: Staff performance metrics
- [ ] **ANAL-04**: Guest ratings (1-5 stars) for completed requests
- [ ] **AUDIT-01**: Full audit log of all system actions

#### Data & Infrastructure
- [ ] **RETAIN-01**: Full data retention with audit logs
- [ ] **WS-01**: Real-time WebSocket connectivity for live updates
- [ ] **AVAIL-01**: System available 24/7

### Out of Scope

- **Multi-language** — English only for v1. Can be added post-MVP based on demand.
- **Mobile apps** — Web-based responsive interface only. Native apps are future consideration.
- **Voice input** — Text-based chat only. Voice adds complexity and privacy concerns.
- **Payment processing** — Requests are service-related only. F&B orders assume hotel's existing payment system.
- **Third-party integrations** — No PMS, door lock, or other system integrations in v1.
- **Video chat** — Text and potentially images only. Video adds bandwidth and complexity.

## Context

**Target users:** Hotels of all sizes needing a modern guest communication system. Primary pain point: Guests struggle to reach the right department, phones go unanswered, and requests get lost.

**Technical environment:**
- New greenfield project
- Monorepo structure with separate backend and frontend
- Default Laravel structure with service layer pattern
- Next.js App Router with route groups
- Shared TypeScript types package

**User research themes:**
- Guests prefer texting over calling for requests
- Staff need real-time visibility to avoid duplicate work
- Managers need analytics to identify bottlenecks
- Current solutions are either too complex or lack intelligence

## Constraints

- **Tech stack**: Laravel, Next.js, PostgreSQL, OpenAI GPT, Laravel Echo Server, Tailwind CSS — chosen for ecosystem maturity and developer velocity
- **Budget**: No hard constraints — build efficiently but don't cut corners on quality
- **Timeline**: No hard deadline — prioritize quality and completeness over speed
- **Deployment**: Self-hosted (no cloud vendor lock-in)
- **Data residency**: Full data retention with audit logs for compliance

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| OpenAI GPT for AI | Best-in-class natural language understanding, reliable API | — Pending |
| Laravel Echo Server for WebSockets | Native Laravel integration, self-hosted, no external dependencies | — Pending |
| Shared database with hotel_id | Simpler ops, easier cross-hotel analytics, sufficient for scale | — Pending |
| Room-based sessions (no named guests) | Privacy-focused, reduces friction, sufficient for request handling | — Pending |
| Message-based data model | Flexible, allows AI messages as first-class citizens, easier threading | — Pending |
| Manager assigns requests | Clear accountability, prevents "not my job" issues, tracks performance | — Pending |
| Browser push + Telegram notifications | Widely supported, reliable, no SMS costs | — Pending |
| Per-hotel admin (not chain-wide) | Autonomy for each property, simpler permissions model | — Pending |
| Monorepo structure | Shared types, coordinated releases, simpler CI/CD | — Pending |
| Premium minimal UI | Matches hotel brand expectations, clean UX, timeless design | — Pending |
| Mobile-first design | Guests use phones, staff increasingly mobile-first | — Pending |

## Evolution

This document evolves at phase transitions and milestone boundaries.

**After each phase transition** (via phase completion):
1. Requirements invalidated? → Move to Out of Scope with reason
2. Requirements validated? → Move to Validated with phase reference
3. New requirements emerged? → Add to Active
4. Decisions to log? → Add to Key Decisions
5. "What This Is" still accurate? → Update if drifted

**After each milestone** (via milestone completion):
1. Full review of all sections
2. Core Value check — still the right priority?
3. Audit Out of Scope — reasons still valid?
4. Update Context with current state (users, feedback, metrics)
---
*Last updated: 2026-03-28 after initialization*
