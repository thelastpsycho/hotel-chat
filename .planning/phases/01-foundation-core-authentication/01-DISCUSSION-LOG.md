# Phase 1: Foundation & Core Authentication - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-03-28
**Phase:** 1 - Foundation & Core Authentication

---

## Discussion: JWT & Sessions

### Q1: How should staff JWT authentication work?

**Options presented:**
1. **Access + refresh** — Short access token (15min) + long-lived refresh token (7 days)
2. **Long token** — Single long-lived token (7 days) stored in httpOnly cookie
3. **Simple token** — Single token (1 day) with localStorage, manual refresh

**User selected:** Long token

**Decision:** Single long-lived token (7 days) stored in httpOnly cookie

---

### Q2: How long should guest room-based sessions last?

**Options presented:**
1. **24 hours** — 24 hours from first scan, auto-renew on activity
2. **Until checkout** — Session lasts until checkout (dates in room record)
3. **7 days** — 7 days from first scan, extended on activity

**User selected:** 24 hours

**Decision:** 24 hours from first scan, auto-renew on activity

---

### Q3: What should go in the staff JWT payload?

**Options presented:**
1. **Full access data** — user_id, hotel_id, role, department_access[]
2. **Minimal token** — user_id only, fetch permissions from DB
3. **Hybrid** — user_id, hotel_id, role — departments from DB

**User selected:** Full access data

**Decision:** user_id, hotel_id, role, department_access[]

---

### Q4: What should go in the guest JWT payload?

**Options presented:**
1. **Room + hotel** — room_id, hotel_id, expires_at
2. **Minimal** — room_id only, hotel looked up from DB
3. **Full context** — room_id, hotel_id, room_number, guest_name (optional)

**User selected:** Room + hotel

**Decision:** room_id, hotel_id, expires_at

---

## Gray Areas Not Discussed

The following gray areas were identified but user chose not to discuss:

- Multi-tenancy enforcement (middleware vs query scopes)
- Authentication library choice (Laravel Sanctum vs custom vs 3rd party)
- API response format standardization
- Rate limiting strategy (per user/IP/endpoint)

These are left to **Claude's discretion** in the planning phase.

---

*End of discussion log*
