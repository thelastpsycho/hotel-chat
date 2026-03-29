# Requirements — Hotel Guest Request System

## v1 Requirements

### Authentication & Multi-Tenancy

- [x] **AUTH-01**: Users (staff) can log in with email/password and stay authenticated across sessions
- [x] **AUTH-02**: Staff authentication is scoped to their hotel (hotel_id in JWT)
- [x] **AUTH-03**: Guests access via room-based sessions (JWT with room_id, no password required)
- [x] **AUTH-04**: Staff roles (Admin, Manager, Staff) control access permissions
- [x] **AUTH-05**: Per-hotel admin manages only their own hotel's data

### Hotels & Rooms

- [x] **HOTEL-01**: System supports multiple hotels with data isolation
- [x] **HOTEL-02**: Hotels can be created and managed by super admin
- [x] **ROOM-01**: Rooms can be created per hotel with room number and QR code
- [ ] **ROOM-02**: Each room has a unique QR code that links to that room's chat
- [ ] **ROOM-03**: QR codes are generated in-app and are printable
- [ ] **ROOM-04**: Rooms can be activated/deactivated (for maintenance, etc.)

### Guest Chat Interface

- [ ] **CHAT-01**: Guests can send text messages through the chat interface
- [ ] **CHAT-02**: Guests see friendly greeting message when first opening chat
- [ ] **CHAT-03**: Chat displays conversation history for the room session
- [ ] **CHAT-04**: Chat is mobile-responsive and touch-friendly
- [ ] **WIDGET-01**: Embeddable chat widget can be added to hotel websites
- [ ] **WIDGET-02**: Widget appears as chat bubble in corner, expands on click
- [ ] **PAGE-01**: Standalone chat page accessible via QR code URL
- [ ] **WIDGET-03**: Widget supports hotel branding (colors, logo)

### AI-Powered FAQ

- [ ] **AI-FAQ-01**: System automatically responds to common guest questions
- [ ] **AI-FAQ-02**: AI can answer questions about: hotel hours, WiFi password, checkout time, location info, amenities
- [ ] **AI-FAQ-03**: AI responses are clearly distinguishable from human responses
- [ ] **AI-FAQ-04**: AI escalates to human staff when confidence is low or question is complex

### Service Requests

- [ ] **REQ-01**: Guests can make service requests using natural language
- [ ] **REQ-02**: Guests don't need to categorize requests — AI handles classification
- [ ] **REQ-03**: Request types supported: Housekeeping, Engineering/Maintenance, Food & Beverage, Front Desk/Concierge, General
- [ ] **REQ-04**: Guests can include relevant details in their request message

### AI Classification & Routing

- [ ] **ROUTE-01**: AI classifies each guest request into a department
- [ ] **ROUTE-02**: AI determines request urgency (normal vs urgent)
- [ ] **ROUTE-03**: Requests are routed to the appropriate department queue
- [ ] **ROUTE-04**: Classification confidence is logged for analytics
- [ ] **ROUTE-05**: Mis-routed requests can be reclassified by staff

### Request Status Tracking

- [ ] **STATUS-01**: Requests have statuses: Pending, In Progress, Completed
- [ ] **STATUS-02**: Guests see live status updates for their requests in chat
- [ ] **STATUS-03**: Status changes trigger notifications to guests
- [ ] **STATUS-04**: Status timeline shows history of changes
- [ ] **STATUS-05**: Visual indicators (badges, progress bars) clearly show status

### Departments & Staff

- [x] **DEPT-01**: System supports 5 global departments: Housekeeping, Engineering/Maintenance, F&B, Front Desk/Concierge, General
- [x] **STAFF-01**: Staff belong to a specific hotel
- [x] **STAFF-02**: Staff can be assigned access to one or more departments
- [ ] **STAFF-03**: Staff profiles include: name, email, role, department access, Telegram ID (optional)
- [ ] **STAFF-04**: Managers can manage staff within their hotel

### Staff Dashboard

- [ ] **DASH-01**: Staff see department-filtered request lists (only their departments)
- [ ] **DASH-02**: Dashboard shows request details: guest message, room, status, time
- [ ] **DASH-03**: Dashboard is filterable by status, department, urgency
- [ ] **DASH-04**: Dashboard updates in real-time via WebSockets
- [ ] **DASH-05**: New requests appear immediately without refresh
- [ ] **DASH-06**: Staff can view full conversation history for each request
- [ ] **DASH-07**: Staff can respond to guests via chat
- [ ] **DASH-08**: Dashboard supports dark mode

### Request Assignment

- [ ] **ASSIGN-01**: Managers can assign requests to specific staff members
- [ ] **ASSIGN-02**: Staff can see which requests are assigned to them
- [ ] **ASSIGN-03**: Staff can see which requests are unassigned
- [ ] **ASSIGN-04**: Assignments trigger notifications to assigned staff
- [ ] **ASSIGN-05**: Managers can reassign requests between staff

### Real-Time Updates

- [ ] **REAL-01**: Dashboard updates in real-time via WebSockets
- [ ] **REAL-02**: New messages appear instantly in active chats
- [ ] **REAL-03**: Status changes appear instantly across all connected clients
- [ ] **REAL-04**: WebSocket connection handles reconnection gracefully
- [ ] **REAL-05**: Online/offline status indicators for staff

### Notifications

- [ ] **NOTIF-01**: Guests receive browser push notifications for status changes
- [ ] **NOTIF-02**: Staff receive browser push notifications when assigned requests
- [ ] **NOTIF-03**: Staff receive Telegram notifications when assigned requests
- [ ] **NOTIF-04**: Managers receive browser push + Telegram for escalations
- [ ] **NOTIF-05**: Users can manage their notification preferences
- [ ] **NOTIF-06**: Notification failures are logged for debugging

### Guest Ratings

- [ ] **RATE-01**: Guests can rate completed requests (1-5 stars)
- [ ] **RATE-02**: Rating request appears after request is marked completed
- [ ] **RATE-03**: Ratings are anonymous (not tied to specific guest identity)
- [ ] **RATE-04**: Ratings are aggregated in analytics per staff and department

### Admin Management

- [ ] **ADMIN-01**: Per-hotel admin can manage hotel settings
- [ ] **ADMIN-02**: Admin can create, update, delete rooms
- [ ] **ADMIN-03**: Admin can generate QR codes for rooms
- [ ] **ADMIN-04**: Admin can manage staff (create, update, delete, assign roles)
- [ ] **ADMIN-05**: Admin can manage department access for staff
- [ ] **ADMIN-06**: Admin can view hotel-wide request history

### Analytics

- [ ] **ANAL-01**: Dashboard shows total request volume (with date range filters)
- [ ] **ANAL-02**: Dashboard shows request breakdown by department
- [ ] **ANAL-03**: Dashboard shows average response time
- [ ] **ANAL-04**: Dashboard shows response time by department
- [ ] **ANAL-05**: Dashboard shows staff performance metrics (requests handled, avg rating, avg response time)
- [ ] **ANAL-06**: Dashboard shows guest rating summaries
- [ ] **ANAL-07**: Analytics support date range filtering

### Audit Logging

- [x] **AUDIT-01**: All data changes are logged (who, what, when)
- [x] **AUDIT-02**: Audit logs track: create, update, delete actions
- [ ] **AUDIT-03**: Audit logs include old and new values for changes
- [ ] **AUDIT-04**: Audit logs are queryable by admin
- [ ] **AUDIT-05**: Full data retention (no automatic purge)

### UI/UX

- [x] **UI-01**: Premium minimal design aesthetic
- [x] **UI-02**: Mobile-first responsive design
- [ ] **UI-03**: Royal Blue (#1e40af) as primary color
- [x] **UI-04**: Dark mode supported
- [ ] **UI-05**: WCAG AA accessibility compliance
- [ ] **UI-06**: Keyboard navigation support
- [ ] **UI-07**: Skeleton screens for loading states
- [ ] **UI-08**: Friendly error messages with retry options
- [ ] **UI-09**: Illustrated empty states
- [ ] **UI-10**: Minimal animations/motion

### API

- [x] **API-01**: RESTful API with versioned endpoints (/api/v1/)
- [x] **API-02**: API returns JSON responses
- [ ] **API-03**: API uses proper HTTP status codes
- [x] **API-04**: API requires authentication (JWT tokens)
- [x] **API-05**: API rate limiting to prevent abuse
- [x] **API-06**: API request validation with clear error messages

### Infrastructure

- [x] **INFRA-01**: System supports 24/7 availability
- [x] **INFRA-02**: Database backups are configured
- [x] **INFRA-03**: Environment variables are properly configured
- [x] **INFRA-04**: Logging is configured for debugging
- [x] **INFRA-05**: WebSocket server handles concurrent connections

## v2 Requirements (Deferred)

- Multi-language support (internationalization)
- Native mobile apps (iOS/Android)
- Voice input for requests
- Payment processing for F&B orders
- Third-party integrations (PMS, door locks)
- Video chat support
- Advanced AI features (sentiment analysis, suggested responses)
- Guest profiles and request history across stays
- Automated escalation rules
- Custom branded mobile apps per hotel

## Out of Scope

- **Guest registration/login system** — Room-based sessions only for privacy and simplicity
- **Social media integration** — No direct social login or sharing
- **Email marketing** — System is operational, not promotional
- **Loyalty program integration** — Out of scope for v1
- **Multi-currency support** — Not relevant for internal hotel system
- **Blockchain/crypto payments** — Not applicable
- **Face recognition** — Privacy concerns, not needed

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| AUTH-01 | 1 | Complete |
| AUTH-02 | 1 | Complete |
| AUTH-03 | 1 | Complete |
| AUTH-04 | 1 | Complete |
| AUTH-05 | 1 | Complete |
| HOTEL-01 | 1 | Complete |
| HOTEL-02 | 1 | Complete |
| ROOM-01 | 1 | Complete |
| ROOM-02 | 1 | Pending |
| ROOM-03 | 1 | Pending |
| ROOM-04 | 1 | Pending |
| API-01 | 1 | Complete |
| API-02 | 1 | Complete |
| API-03 | 1 | Pending |
| API-04 | 1 | Complete |
| API-05 | 1 | Complete |
| API-06 | 1 | Complete |
| INFRA-01 | 1 | Complete |
| INFRA-02 | 1 | Complete |
| INFRA-03 | 1 | Complete |
| INFRA-04 | 1 | Complete |
| INFRA-05 | 1 | Complete |
| UI-01 | 1 | Complete |
| UI-02 | 1 | Complete |
| UI-04 | 1 | Complete |
| CHAT-01 | 2 | Pending |
| CHAT-02 | 2 | Pending |
| CHAT-03 | 2 | Pending |
| CHAT-04 | 2 | Pending |
| WIDGET-01 | 2 | Pending |
| WIDGET-02 | 2 | Pending |
| WIDGET-03 | 2 | Pending |
| PAGE-01 | 2 | Pending |
| AI-FAQ-01 | 2 | Pending |
| AI-FAQ-02 | 2 | Pending |
| AI-FAQ-03 | 2 | Pending |
| AI-FAQ-04 | 2 | Pending |
| UI-03 | 2 | Pending |
| UI-05 | 2 | Pending |
| UI-06 | 2 | Pending |
| UI-07 | 2 | Pending |
| UI-08 | 2 | Pending |
| UI-09 | 2 | Pending |
| UI-10 | 2 | Pending |
| REQ-01 | 3 | Pending |
| REQ-02 | 3 | Pending |
| REQ-03 | 3 | Pending |
| REQ-04 | 3 | Pending |
| ROUTE-01 | 3 | Pending |
| ROUTE-02 | 3 | Pending |
| ROUTE-03 | 3 | Pending |
| ROUTE-04 | 3 | Pending |
| ROUTE-05 | 3 | Pending |
| STATUS-01 | 3 | Pending |
| STATUS-02 | 3 | Pending |
| STATUS-03 | 3 | Pending |
| STATUS-04 | 3 | Pending |
| STATUS-05 | 3 | Pending |
| DEPT-01 | 3 | Complete |
| STAFF-01 | 3 | Complete |
| STAFF-02 | 3 | Complete |
| STAFF-03 | 3 | Pending |
| STAFF-04 | 3 | Pending |
| DASH-01 | 4 | Pending |
| DASH-02 | 4 | Pending |
| DASH-03 | 4 | Pending |
| DASH-04 | 4 | Pending |
| DASH-05 | 4 | Pending |
| DASH-06 | 4 | Pending |
| DASH-07 | 4 | Pending |
| DASH-08 | 4 | Pending |
| ASSIGN-01 | 4 | Pending |
| ASSIGN-02 | 4 | Pending |
| ASSIGN-03 | 4 | Pending |
| ASSIGN-04 | 4 | Pending |
| ASSIGN-05 | 4 | Pending |
| REAL-01 | 4 | Pending |
| REAL-02 | 4 | Pending |
| REAL-03 | 4 | Pending |
| REAL-04 | 4 | Pending |
| REAL-05 | 4 | Pending |
| ANAL-01 | 5 | Pending |
| ANAL-02 | 5 | Pending |
| ANAL-03 | 5 | Pending |
| ANAL-04 | 5 | Pending |
| ANAL-05 | 5 | Pending |
| ANAL-06 | 5 | Pending |
| ANAL-07 | 5 | Pending |
| NOTIF-01 | 5 | Pending |
| NOTIF-02 | 5 | Pending |
| NOTIF-03 | 5 | Pending |
| NOTIF-04 | 5 | Pending |
| NOTIF-05 | 5 | Pending |
| NOTIF-06 | 5 | Pending |
| RATE-01 | 5 | Pending |
| RATE-02 | 5 | Pending |
| RATE-03 | 5 | Pending |
| RATE-04 | 5 | Pending |
| ADMIN-01 | 5 | Pending |
| ADMIN-02 | 5 | Pending |
| ADMIN-03 | 5 | Pending |
| ADMIN-04 | 5 | Pending |
| ADMIN-05 | 5 | Pending |
| ADMIN-06 | 5 | Pending |
| AUDIT-01 | 5 | Complete |
| AUDIT-02 | 5 | Complete |
| AUDIT-03 | 5 | Pending |
| AUDIT-04 | 5 | Pending |
| AUDIT-05 | 5 | Pending |
