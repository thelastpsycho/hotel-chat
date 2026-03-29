# Roadmap — Hotel Guest Request System

## Phases

- [x] **Phase 1: Foundation & Core Authentication** - Multi-tenant system with authentication, hotel/room management, and infrastructure (completed 2026-03-29)
- [ ] **Phase 2: Guest Chat & AI FAQ** - Chat interface with AI-powered FAQ responses for guests
- [ ] **Phase 3: Service Requests & AI Routing** - Service request creation with AI classification and routing to departments
- [ ] **Phase 4: Staff Dashboard & Real-Time Operations** - Staff dashboard with real-time updates and request management
- [ ] **Phase 5: Analytics, Notifications & Polish** - Analytics, notifications, ratings, admin features, and polish

## Phase Details

### Phase 1: Foundation & Core Authentication

**Goal**: Multi-tenant system foundation with secure authentication for staff and guests, hotel/room management, and core infrastructure

**Depends on**: Nothing (foundation phase)

**Requirements**:
- AUTH-01, AUTH-02, AUTH-03, AUTH-04, AUTH-05
- HOTEL-01, HOTEL-02
- ROOM-01, ROOM-02, ROOM-03, ROOM-04
- API-01, API-02, API-03, API-04, API-05, API-06
- INFRA-01, INFRA-02, INFRA-03, INFRA-04, INFRA-05
- UI-01, UI-02, UI-04

**Success Criteria** (what must be TRUE):
1. Staff can log in with email/password and remain authenticated across sessions
2. Guests can access chat by scanning room QR code without password
3. Admin can create hotels, rooms, and generate printable QR codes
4. System properly isolates data by hotel (staff only see their hotel's data)
5. API endpoints are secured with JWT authentication and proper rate limiting

**Plans**: 6 plans

**Plan List**:
- [x] 01-01-PLAN.md — Database schema for multi-tenant hotels, users, rooms, and departments (SUMMARY: 01-01-SUMMARY.md)
- [x] 01-02-PLAN.md — JWT authentication service with staff login and guest sessions
- [x] 01-03-PLAN.md — Hotel and room management API with QR code generation (SUMMARY: 01-03-SUMMARY.md)
- [x] 01-04-PLAN.md — Infrastructure setup including logging, backups, and audit trails
- [x] 01-05-PLAN.md — API rate limiting, request validation, and error handling
- [x] 01-06-PLAN.md — Next.js frontend with Tailwind CSS, API client, and authentication

**Progress**: 6 of 6 plans complete (100%)

### Phase 2: Guest Chat & AI FAQ

**Goal**: Guests can access chat interface and receive AI-powered responses to common questions

**Depends on**: Phase 1 (requires authentication, rooms, QR codes)

**Requirements**:
- CHAT-01, CHAT-02, CHAT-03, CHAT-04
- WIDGET-01, WIDGET-02, WIDGET-03
- PAGE-01
- AI-FAQ-01, AI-FAQ-02, AI-FAQ-03, AI-FAQ-04
- UI-03, UI-05, UI-06, UI-07, UI-08, UI-09, UI-10

**Success Criteria** (what must be TRUE):
1. Guest can open chat via QR code or embedded widget and see friendly greeting
2. Guest can send text messages and see conversation history
3. AI automatically answers common questions (hours, WiFi, checkout, etc.)
4. AI responses are visually distinct from human responses
5. Chat is mobile-responsive, touch-friendly, and accessible (WCAG AA)

**Plans**: TBD
**UI hint**: yes

### Phase 3: Service Requests & AI Routing

**Goal**: Guests can make service requests via natural language and AI automatically classifies and routes them to appropriate departments

**Depends on**: Phase 2 (requires chat interface and AI integration)

**Requirements**:
- REQ-01, REQ-02, REQ-03, REQ-04
- ROUTE-01, ROUTE-02, ROUTE-03, ROUTE-04, ROUTE-05
- STATUS-01, STATUS-02, STATUS-03, STATUS-04, STATUS-05
- DEPT-01, STAFF-01, STAFF-02, STAFF-03, STAFF-04

**Success Criteria** (what must be TRUE):
1. Guest can make service request using natural language (no categorization required)
2. AI classifies request into department and urgency level with logged confidence
3. Request appears in appropriate department queue with correct status
4. Guest sees live status updates in chat (pending → in progress → completed)
5. Staff can be assigned to one or more departments and see only their departments' requests

**Plans**: TBD

### Phase 4: Staff Dashboard & Real-Time Operations

**Goal**: Staff can manage requests through real-time dashboard with filtering, assignment, and response capabilities

**Depends on**: Phase 3 (requires requests, routing, and status tracking)

**Requirements**:
- DASH-01, DASH-02, DASH-03, DASH-04, DASH-05, DASH-06, DASH-07, DASH-08
- ASSIGN-01, ASSIGN-02, ASSIGN-03, ASSIGN-04, ASSIGN-05
- REAL-01, REAL-02, REAL-03, REAL-04, REAL-05
- RESP-01

**Success Criteria** (what must be TRUE):
1. Staff sees department-filtered request list with only their assigned departments
2. Dashboard updates in real-time without refresh (new requests, status changes)
3. Manager can assign requests to specific staff members
4. Staff can view full conversation history and respond to guests
5. Dashboard supports filtering by status, department, and urgency

**Plans**: TBD
**UI hint**: yes

### Phase 5: Analytics, Notifications & Polish

**Goal**: Complete system with analytics dashboards, notifications, guest ratings, admin management, and audit logging

**Depends on**: Phase 4 (requires operational data and request workflows)

**Requirements**:
- ANAL-01, ANAL-02, ANAL-03, ANAL-04, ANAL-05, ANAL-06, ANAL-07
- NOTIF-01, NOTIF-02, NOTIF-03, NOTIF-04, NOTIF-05, NOTIF-06
- RATE-01, RATE-02, RATE-03, RATE-04
- ADMIN-01, ADMIN-02, ADMIN-03, ADMIN-04, ADMIN-05, ADMIN-06
- AUDIT-01, AUDIT-02, AUDIT-03, AUDIT-04, AUDIT-05

**Success Criteria** (what must be TRUE):
1. Admin can view analytics dashboard with request volume, response times, and staff performance
2. Guests receive browser push notifications for status changes
3. Staff receive browser push and Telegram notifications when assigned requests
4. Guests can rate completed requests and ratings appear in analytics
5. All system actions are logged in audit trail with who, what, and when

**Plans**: TBD
**UI hint**: yes

## Progress

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. Foundation & Core Authentication | 6/6 | Complete   | 2026-03-29 |
| 2. Guest Chat & AI FAQ | 0/0 | Not started | - |
| 3. Service Requests & AI Routing | 0/0 | Not started | - |
| 4. Staff Dashboard & Real-Time Operations | 0/0 | Not started | - |
| 5. Analytics, Notifications & Polish | 0/0 | Not started | - |

## Backlog

### Phase 999.1: User Management Feature (BACKLOG)

**Goal**: Ability for admin to manage users, add/edit/delete staff members, assign roles and departments

**Requirements**: TBD
**Plans**: 0 plans

Plans:
- [ ] TBD (promote with /gsd:review-backlog when ready)
