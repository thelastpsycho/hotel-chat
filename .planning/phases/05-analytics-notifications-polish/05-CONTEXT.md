# Phase 5: Analytics, Notifications & Polish - Context

**Gathered:** 2026-03-29
**Status:** Ready for planning

## Phase Boundary

Complete system polish with:
- Analytics dashboard for request volume, response times, staff performance, guest ratings
- Browser push notifications for guests and staff (permission flow, content structure)
- Telegram notifications for staff and managers (account linking, message content, action buttons)
- Guest ratings for completed requests (timing, UI, persistence)
- Admin management features (hotel settings, staff management integrated into dashboard)
- Enhanced audit logging (changed attributes tracking, query interface)

## Implementation Decisions

### Analytics Dashboard (ANAL-01 through ANAL-07)

- **D-01:** Track three response time metrics separately: first staff response, status acknowledged (in_progress), full resolution
- **D-02:** Dashboard structure: KPI cards top (total requests, avg response time, completion rate, avg rating), line + bar charts middle, sortable table bottom
- **D-03:** Default date range: Last 7 days
- **D-04:** Additional staff performance metrics: completion rate (% completed vs abandoned) and first response time (acknowledgment speed)

### Telegram Notifications (NOTIF-03, NOTIF-04)

- **D-05:** Account linking flow: Staff sends `/start` to bot, enters verification code from admin panel (time-limited codes)
- **D-06:** Notification content: Request details (room number, department), current status, guest message preview (100 characters)
- **D-07:** Action buttons: "Mark in Progress" button in notifications
- **D-08:** Message formatting: HTML (`<b>bold</b>`, `<i>italic</i>`, `<a href="url">link</a>`, `<code>code</code>`)

### Browser Push Notifications (NOTIF-01, NOTIF-02, D-13)

- **D-09:** Permission request timing: On first login with clear explanation "Stay updated on guest requests with browser notifications"
- **D-10:** Notification content includes: Department name ("Room 123 - Housekeeping request") and urgency indicators for urgent requests
- **D-11:** Notification patterns: "🔔 New Assignment" / "Room {room} - {department} request", "📋 Request Updated" / "Room {room} - Status is now {status}", "💬 Room {room}" / "{message preview}"

### Guest Ratings (RATE-01 through RATE-04)

- **D-12:** Rating prompt timing: 5-10 minute delay after staff marks request complete (guest experiences service first)
- **D-13:** Rating UI: 5 stars + emoji faces (😃🙂😐) + optional comment field
- **D-14:** Rating persistence: First rating is final (no changes allowed, tied to room session)
- **D-15:** Ratings display in analytics: Aggregated per staff and department with rating distribution breakdown

### Admin Management (ADMIN-01 through ADMIN-06)

- **D-16:** Phase 5 configurable settings scope: Hotel branding (logo, accent colors for widget), staff notification preferences, operating hours (for AI auto-responses)
- **D-17:** Admin panel location: Integrated into staff dashboard as "Admin" or "Settings" tab (only visible to admins/managers)
- **D-18:** Deferred to v2: AI behavior settings (confidence thresholds, auto-escalation), advanced department rules (auto-assignment, escalation timeouts)

### Audit Logging Enhancement (AUDIT-03 through AUDIT-05)

- **D-19:** Old/new values capture: Only changed attributes (diff), not full model snapshots
- **D-20:** Query interface: Simple filters only (date range, user, action type, model type)
- **D-21:** Deferred to v2: Advanced search (filter by field changes, search in values), both simple and advanced modes

### Claude's Discretion

- Exact 5-10 minute delay timing for rating prompt (5 min? 10 min? somewhere in between?)
- Verification code expiry time for Telegram linking (5 min? 15 min? 30 min?)
- Rating prompt message phrasing
- Emoji face meanings (which emoji for which star level?)
- Notification permission explanation exact wording
- KPI card trend indicator calculation (week over week? day over day?)
- Chart color scheme and styling
- Operating hours format and AI response templates
- Audit log date range picker defaults

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project Documentation
- `.planning/PROJECT.md` — Full project vision, tech stack decisions, constraints
- `.planning/REQUIREMENTS.md` — Complete v1 requirements (ANAL-01 through ANAL-07, NOTIF-01 through NOTIF-06, RATE-01 through RATE-04, ADMIN-01 through ADMIN-06, AUDIT-01 through AUDIT-05)
- `.planning/ROADMAP.md` — Phase 5 scope and success criteria

### Prior Phase Context
- `.planning/phases/01-foundation-core-authentication/01-CONTEXT.md` — JWT sessions, audit trail infrastructure, User model with telegram_id
- `.planning/phases/02-guest-chat-ai-faq/02-CONTEXT.md` — Chat UI patterns, widget branding support
- `.planning/phases/03-service-requests-ai-routing/03-CONTEXT.md` — ServiceRequest model, status tracking, completion timestamps
- `.planning/phases/04-staff-dashboard-real-time-operations/04-CONTEXT.md` — Staff dashboard, real-time updates, push notifications (D-13)

### Existing Code to Reuse
- `backend/app/Models/ServiceRequest.php` — Request model with status, assigned_staff_id, completed_at, updateStatus()
- `backend/app/Models/User.php` — Staff model with telegram_id field, department_access, role
- `backend/app/Models/AuditLog.php` — Audit logging with old_values, new_values JSON columns, scopes for filtering
- `backend/app/Models/RequestStatusHistory.php` — Status change tracking for analytics
- `backend/app/Http/Controllers/Api/V1/StaffDashboardController.php` — Dashboard endpoints
- `frontend/src/app/dashboard/page.tsx` — Staff dashboard entry point
- `frontend/src/hooks/useNotifications.ts` — Push notification hook (extend for Telegram)
- `packages/types/src/index.ts` — Shared types (need to add Rating, Analytics types)

### External Specifications
- **Telegram Bot API** — For sending notifications with inline buttons and HTML formatting
- **Push Notification API** — For browser push notifications
- **Service Worker API** — For background notification support

## Existing Code Insights

### Reusable Assets
- **User.telegram_id** - Already exists in User model for Telegram account linking
- **ServiceRequest.completed_at** - Timestamp for response time calculations
- **RequestStatusHistory** - Timeline data for analytics and audit
- **AuditLog model** - Has old_values/new_values JSON, scopes for filtering (dateRange, action, forModel, byUser)
- **useNotifications hook** - Browser push notification foundation (extend for Telegram)
- **Staff dashboard** - Integration point for admin tab

### Established Patterns
- UUID primary keys for all models
- Hotel-scoped queries via middleware
- Service layer pattern for business logic
- Royal Blue (#1e40af) primary color
- Mobile-first responsive design
- Real-time updates via Laravel Echo

### Integration Points
- Backend: Create TelegramBot service for notification sending
- Backend: Create AnalyticsService for metrics calculation
- Backend: Add rating endpoints to ServiceRequestController
- Backend: Add admin/settings endpoints
- Backend: Extend AuditLog to track changed attributes
- Frontend: Create analytics dashboard components
- Frontend: Create rating prompt component
- Frontend: Extend useNotifications for Telegram
- Frontend: Add admin tab to staff dashboard
- Frontend: Add notification permission request on first login

## Specific Ideas

### Rating Prompt Message
```
"How was your service? Your feedback helps us improve."

[⭐⭐⭐⭐⭐] [😃 😀 😐 😟 😞]

(Optional: Leave a comment...)
```

### Telegram Notification HTML Format
```html
<b>🔔 New Assignment</b>

<b>Room:</b> 123
<b>Department:</b> Housekeeping
<b>Status:</b> Pending
<b>Urgency:</b> 🔴 Urgent

<b>Guest message:</b>
<i>"Need extra towels please..."</i>
```

### Analytics KPI Card Examples
- Total Requests: 247 <span style="color:green">↑ 12%</span>
- Avg Response Time: 8m 32s <span style="color:green">↓ 5%</span>
- Completion Rate: 94% <span style="color:green">↑ 2%</span>
- Avg Rating: 4.7 ⭐

### Admin Tab Sections
- Hotel Settings (logo upload, color picker, operating hours)
- Staff Management (list, add, edit, remove, department access)
- Notification Preferences (default settings, enable/disable by event type)
- Audit Logs (filterable list with simple filters)

### Operating Hours Format
```json
{
  "front_desk": { "open": "08:00", "close": "22:00", "timezone": "America/New_York" },
  "room_service": { "open": "07:00", "close": "23:00", "timezone": "America/New_York" },
  "housekeeping": { "open": "08:00", "close": "18:00", "timezone": "America/New_York" }
}
```

## Deferred Ideas

- AI behavior settings (confidence threshold, auto-escalation rules) - v2
- Advanced department settings (auto-assignment, escalation timeouts) - v2
- Advanced audit log search (filter by field changes, search in values) - v2

---

*Phase: 05-analytics-notifications-polish*
*Context gathered: 2026-03-29*
