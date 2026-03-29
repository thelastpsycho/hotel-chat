# Phase 4: Staff Dashboard & Real-Time Operations - Context

**Gathered:** 2026-03-29
**Status:** Ready for planning

## Phase Boundary

Staff dashboard with real-time capabilities for:
- Department-filtered request list view (staff only see their assigned departments)
- Real-time updates via WebSockets (new requests, status changes, online staff)
- Request assignment workflow (managers assign, staff can self-assign)
- Staff chat interface for responding to guests
- Filtering by status, department, and urgency

## Implementation Decisions

### Dashboard Layout
- **D-01:** Split-view layout — request list on left, detail panel on right
- **D-02:** List sorted newest first by default
- **D-03:** Dense one-line rows with 4 elements: room number, time, status badge, department
- **D-04:** Mobile behavior: list view only, tap opens full-screen modal detail
- **D-05:** Detail panel shows full request info, conversation history, and action buttons

### Real-Time Updates
- **D-06:** New requests appear at top of list with brief flash/highlight animation
- **D-07:** Status changes show smooth badge animation (no list re-sort on change)
- **D-08:** WebSocket connection loss shows "Reconnecting..." banner, auto-retry with exponential backoff
- **D-09:** Online staff shown with green dot indicator next to their avatar
- **D-10:** Real-time updates for: new requests, status changes, new messages, assignments, staff online/offline

### Request Assignment Workflow
- **D-11:** Managers assign via dropdown in detail panel showing staff list
- **D-12:** Staff can self-assign unassigned requests with "Assign to me" button
- **D-13:** Assignment triggers all three notifications: browser push + in-app badge + sound
- **D-14:** Reassignment uses dropdown with current assignee shown first (prevents accidental reassign)

### Staff Chat Interface
- **D-15:** Staff-specific design (different from guest chat UI)
- **D-16:** Staff see room number, hotel name, check-in date, and conversation history
- **D-17:** All staff messages visible with sender name (transparent collaboration)
- **D-18:** Staff messages identified to guests with role badge: "Staff (Department)"

### Filtering & State
- **D-19:** Department filter pre-selected based on staff's department access (from JWT)
- **D-20:** Active filters shown as chips that can be dismissed
- **D-21:** Filter options: status (pending/in-progress/completed), department (accessible depts), urgency (all/urgent/normal)
- **D-22:** Filter state persists across sessions (localStorage)

### Claude's Discretion
- Exact flash animation duration and style for new requests
- Exponential backoff timing for WebSocket reconnection
- Sound notification choice and volume
- Badge animation style (fade, slide, pulse)
- Detail panel layout and component organization
- Number of requests shown before pagination/virtualization
- Filter chip styling and placement
- Chat message styling for staff vs guest vs AI

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project Documentation
- `.planning/PROJECT.md` — Full project vision, tech stack decisions, constraints
- `.planning/REQUIREMENTS.md` — Complete v1 requirements (DASH-01 through DASH-08, ASSIGN-01 through ASSIGN-05, REAL-01 through REAL-05, RESP-01)
- `.planning/ROADMAP.md` — Phase 4 scope and success criteria

### Prior Phase Context
- `.planning/phases/01-foundation-core-authentication/01-CONTEXT.md` — JWT sessions, department model, multi-tenancy, staff roles
- `.planning/phases/02-guest-chat-ai-faq/02-CONTEXT.md` — Chat UI patterns, message styling, mobile behavior
- `.planning/phases/03-service-requests-ai-routing/03-CONTEXT.md` — Service request model, status tracking, department routing

### Existing Code to Reuse
- `backend/app/Models/ServiceRequest.php` — Request model with status tracking and relationships
- `backend/app/Models/RequestStatusHistory.php` — Status history tracking
- `backend/app/Http/Controllers/Api/V1/ServiceRequestController.php` — Request CRUD endpoints
- `backend/app/Models/Department.php` — Department model for filtering
- `backend/app/Models/User.php` — Staff model with department_access
- `frontend/src/components/chat/ChatContainer.tsx` — Chat UI foundation (reuse patterns, not component)
- `frontend/src/components/chat/MessageBubble.tsx` — Message display patterns
- `frontend/src/components/chat/ServiceRequestCard.tsx` — Request card display component
- `packages/types/src/index.ts` — Shared ServiceRequest, Message, User types

### External Specifications
- **Laravel Echo Server** — WebSocket server for real-time broadcasts (self-hosted)
- **WebSocket API** — For real-time client-server communication
- **Push Notifications API** — For browser push notifications

## Existing Code Insights

### Reusable Assets
- **ServiceRequestController** — Extend with dashboard-specific endpoints (filtered lists, assignment)
- **ServiceRequest model** — Has `updateStatus()`, relationships to department/room/hotel/staff
- **MessageBubble** — Reference for message styling patterns, not direct reuse (staff-specific design)
- **ServiceRequestCard** — Can adapt for staff view with additional actions
- **JWT middleware** — Staff JWT includes department_access[] for filtering

### Established Patterns
- UUID primary keys for all models
- Hotel-scoped queries via middleware and middleware
- Service layer pattern for business logic
- Royal Blue (#1e40af) primary color
- Mobile-first responsive design
- Dark mode support via ThemeProvider

### Integration Points
- Backend: Create Laravel Echo Server broadcasting events
- Backend: Add dashboard endpoints to ServiceRequestController
- Backend: Add assignment middleware (manager-only check)
- Frontend: Create `/dashboard` route with authentication
- Frontend: WebSocket client setup with Laravel Echo
- Frontend: Push notification setup (service worker)

## Specific Ideas

### Staff Dashboard Structure
```
┌─────────────────────────────────────────────────────┐
│ Hotel Name        [Filter chips]  [☰]              │
├─────────────────────┬───────────────────────────────┤
│ Request List        │ Detail Panel                  │
│ ┌─────────────────┐ │ ┌───────────────────────────┐ │
│ │ Room 123  2:30pm │ │ │ Request Details           │ │
│ │ [Pending] Housek │ │ │ Room 123                 │ │
│ └─────────────────┘ │ │ Status: [Pending ▼]       │ │
│ ┌─────────────────┐ │ │ Assigned: [Unassigned ▼]  │ │
│ │ Room 201  2:15pm │ │ │                           │ │
│ │ [In Progress] Eng│ │ │ Conversation History      │ │
│ └─────────────────┘ │ │ ┌─────────────────────┐   │ │
│ ...                 │ │ │ Guest: Need towels  │   │ │
│                     │ │ │ AI: I've created... │   │ │
│                     │ │ └─────────────────────┘   │ │
│                     │ │                           │ │
│                     │ │ [Type response...]       │ │
│                     │ │ [Send]                   │ │
│                     │ └───────────────────────────┘ │
└─────────────────────┴───────────────────────────────┘
```

### WebSocket Events to Broadcast
- `ServiceRequestCreated` — to relevant department staff
- `ServiceRequestStatusChanged` — to all staff viewing that request
- `ServiceRequestAssigned` — to assigned staff + managers
- `MessageSent` — to staff and guest in conversation
- `StaffOnlineStatusChanged` — to all staff (presence channel)

### Filter Combinations (examples)
- "My Department + Pending + Urgent" — focused work queue
- "All Departments + In Progress" — manager overview
- "Assigned to Me + All Statuses" — personal workload

## Deferred Ideas

None — discussion stayed within phase scope.

---

*Phase: 04-staff-dashboard-real-time-operations*
*Context gathered: 2026-03-29*
