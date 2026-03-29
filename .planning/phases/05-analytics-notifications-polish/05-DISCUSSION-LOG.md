# Phase 5 Discussion Log

**Date:** 2026-03-29
**Phase:** 05 - Analytics, Notifications & Polish
**Facilitator:** Claude
**Participants:** User

---

## Overview

Discussed 21 gray areas across 6 major categories: Telegram notifications, analytics dashboard, guest ratings, browser push notifications, admin management, and audit logging. All decisions captured in 05-CONTEXT.md.

---

## Decisions Made

### Telegram Notifications

**T-1: Account Linking**
- Decision: Option A - Staff sends `/start` to bot, enters verification code from admin panel
- Rationale: Good balance of UX and implementability. Staff can self-service with minimal admin overhead.

**T-2: Notification Content**
- Decision: Include current status and guest message preview (100 characters)
- Action button: "Mark in Progress"
- Rationale: Staff need to see status and understand request context. 100 chars gives enough preview without clutter.

**T-3: Message Formatting**
- Decision: HTML formatting
- Rationale: User preference despite Markdown recommendation.

### Analytics Dashboard

**A-1: Response Time Calculation**
- Decision: Track all three metrics separately (first response, status acknowledged, full resolution)
- Rationale: Each metric tells a different story. Staff and managers care about different aspects.

**A-2: Dashboard Visualizations**
- Decision: KPI cards top, line + bar charts middle, sortable table bottom
- Rationale: Clear hierarchy, matches best practices for analytics dashboards.

**A-3: Default Date Range**
- Decision: Last 7 days
- Rationale: Most useful for day-to-day operations, easy to change.

**A-4: Staff Performance Metrics**
- Decision: Add completion rate and first response time
- Rationale: Actionable metrics for staff performance management.

### Guest Ratings

**R-1: Rating Prompt Timing**
- Decision: Option B - 5-10 minute delay
- Rationale: Let guests experience service before asking for feedback. Not interrupting immediate interaction.

**R-2: Rating UI Design**
- Decision: Option B - 5 stars + emoji faces + optional comment
- Rationale: More expressive than stars alone, mobile-friendly, optional comment keeps friction low.

**R-3: Rating Persistence**
- Decision: First rating is final
- Rationale: Simpler implementation, prevents manipulation, first impression is most valuable.

### Browser Push Notifications

**P-1: Permission Request Timing**
- Decision: Option A - On first login with explanation
- Rationale: Higher permission grant rate when users understand value immediately.

**P-2: Notification Content**
- Decision: Include department name and urgency indicators
- Rationale: Staff need context to prioritize. Urgency indicators help with triage.

### Admin Management

**AM-1: Configurable Settings Scope**
- Decision: Hotel branding, staff notification preferences, operating hours
- Deferred: AI behavior, advanced department rules to v2
- Rationale: Focus on guest-experience and operational features for v1.

**AM-2: Admin Panel Location**
- Decision: Option B - Integrated into staff dashboard
- Rationale: Cohesive experience, admins are also staff, less code duplication.

### Audit Logging

**AL-1: Old/New Values Capture**
- Decision: Option B - Only changed attributes (diff)
- Rationale: Full snapshots get large, can reconstruct state if needed.

**AL-2: Query Interface**
- Decision: Option A - Simple filters only
- Deferred: Advanced search to v2
- Rationale: Power users can export, advanced search complex and rarely used.

---

## Items Deferred to Implementation

- Exact 5-10 minute delay timing for rating prompt
- Verification code expiry time for Telegram linking
- Rating prompt message phrasing
- Emoji face meanings for each star level
- Notification permission explanation exact wording
- KPI card trend indicator calculation
- Chart color scheme and styling
- Operating hours format and AI response templates
- Audit log date range picker defaults

---

## No Scope Creep

Discussion stayed within Phase 5 boundaries. All deferred ideas were captured as "Claude's Discretion" or explicitly deferred to v2.

---

## Next Steps

1. Run `/gsd:plan-phase 5` to create executable plans
2. Implement analytics dashboard
3. Implement Telegram notification system
4. Implement guest rating system
5. Implement admin management features
6. Enhance audit logging

---

*Phase: 05-analytics-notifications-polish*
*Discussion completed: 2026-03-29*
