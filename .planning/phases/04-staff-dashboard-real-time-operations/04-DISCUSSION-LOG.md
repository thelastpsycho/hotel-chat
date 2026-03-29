# Phase 4: Staff Dashboard & Real-Time Operations - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-03-29
**Phase:** 4-Staff Dashboard & Real-Time Operations
**Areas discussed:** Dashboard layout, Real-time updates, Assignment workflow, Staff chat

---

## Dashboard Layout

| Option | Description | Selected |
|--------|-------------|----------|
| Split-view (list + detail) | List on left, detail panel on right — best for reviewing requests while keeping context | ✓ |
| Expandable table | Click-to-expand rows — familiar pattern, works well on mobile (you have MessageList pattern) | |
| Card-based list | Visually distinct cards — premium feel, each request feels important | |
| You decide | Let you decide based on what works best with the existing chat components | |

**User's choice:** Split-view (list + detail)

---

| Option | Description | Selected |
|--------|-------------|----------|
| Newest first | Most recent first — staff see new requests immediately at top | ✓ |
| Urgency priority | Urgent at top, then newest — ensures urgent requests get attention | |
| Status then time | Pending first, then by time — focuses on work to be done | |
| You decide | User chooses default, remember preference | |

**User's choice:** Newest first

---

| Option | Description | Selected |
|--------|-------------|----------|
| Dense (one-line rows) | All info visible at once — room number, time, department, status, assigned staff | ✓ |
| Medium (two-line rows) | Room + status on one line, time + department below — cleaner but needs more scroll | |
| Spacious (cards) | Large cards with spacing — premium feel, easier to tap on mobile | |
| You decide | Choose based on what fits the existing MessageBubble style | |

**User's choice:** Dense (one-line rows)

**Note:** After selecting "dense", user clarified wanting "4 elements (minimal)" — specifically: room, time, status badge, department.

---

| Option | Description | Selected |
|--------|-------------|----------|
| List + modal | List view only, tap opens full-screen detail — keeps list accessible | ✓ |
| List ↔ detail transition | List slides out, detail slides in — native app feel | |
| Stacked layout | Detail always shows below list — less navigation | |
| You decide | Choose best approach for mobile UX | |

**User's choice:** List + modal

---

| Option | Description | Selected |
|--------|-------------|----------|
| 6 elements | Room, time, status badge, department, urgency indicator, assigned staff avatar | |
| 4 elements (minimal) | Room, time, status, department — minimal, tap for more | ✓ |
| 8+ elements (rich) | Everything above plus guest message preview, created time, department icon | |
| You decide | Include what fits cleanly in one line | |

**User's choice:** 4 elements (minimal)

**Notes:** Dense rows but with minimal elements for cleanliness.

---

## Real-Time Updates

| Option | Description | Selected |
|--------|-------------|----------|
| Top insertion + flash | Insert at top with brief flash/highlight animation — draws attention without disruption | ✓ |
| Notification style | Sound + visual notification — alerts staff but can be intrusive | |
| Silent insertion | Just appear, top of list — minimal, staff must notice themselves | |
| You decide | Choose based on typical dashboard patterns | |

**User's choice:** Top insertion + flash

---

| Option | Description | Selected |
|--------|-------------|----------|
| Badge animation | Smooth transition of status badge — clear but non-disruptive | ✓ |
| List re-sort | Request jumps to new position in list — very clear but can be jarring | |
| Instant update | Badge updates instantly, no animation — fastest, least distracting | |
| You decide | Choose clearest approach for status visibility | |

**User's choice:** Badge animation

---

| Option | Description | Selected |
|--------|-------------|----------|
| Auto-retry with banner | Show "Reconnecting..." banner, auto-retry with exponential backoff | ✓ |
| Silent retry | Silent retry in background, show error if fails after N attempts | |
| Status indicator | Show connection status indicator in header, let user see state | |
| You decide | Choose reliable WebSocket pattern | |

**User's choice:** Auto-retry with banner

---

| Option | Description | Selected |
|--------|-------------|----------|
| Avatar indicator | Green dot next to assigned staff avatar — shows who's active | ✓ |
| Status bar | Full status bar showing online/offline/away counts — more context | |
| None | No online indicators — simpler, less complexity | |
| You decide | Choose based on WebSocket capabilities | |

**User's choice:** Avatar indicator

**Notes:** Shows green dot next to staff avatar when online.

---

## Assignment Workflow

| Option | Description | Selected |
|--------|-------------|----------|
| Dropdown select | Dropdown in detail panel with staff list — familiar, works on mobile | ✓ |
| Drag and drop | Drag request to staff avatar sidebar — visual, fun, but complex on mobile | |
| Click to cycle | Inline edit, click staff avatar to cycle through — fast but less discoverable | |
| You decide | Choose clearest UX for assignment | |

**User's choice:** Dropdown select

---

| Option | Description | Selected |
|--------|-------------|----------|
| Yes, with button | "Assign to me" button in detail panel — clear, explicit | ✓ |
| No, managers only | Staff can only be assigned by managers — maintains clear chain of command | |
| Auto on first view | Auto-assign to first staff who opens the request — fast but can cause conflicts | |
| You decide | Choose based on operational needs | |

**User's choice:** Yes, with button

**Notes:** Staff can self-assign with explicit button action.

---

| Option | Description | Selected |
|--------|-------------|----------|
| All three | Browser notification + in-app badge + sound — ensures staff see it | ✓ |
| Badge + sound | In-app badge and sound only — less intrusive but still visible | |
| Badge only | Just in-app badge increment — minimal, relies on staff checking | |
| You decide | Choose balance of visibility vs intrusion | |

**User's choice:** All three

**Notes:** Maximum visibility for assignment notifications.

---

| Option | Description | Selected |
|--------|-------------|----------|
| Dropdown with current | Manager dropdown shows current assignee first, then others — prevents accidental | ✓ |
| Free reassign | Anyone with manager role can reassign freely — flexible but risks confusion | |
| Original assigner only | Only original assigner can reassign — maintains accountability | |
| You decide | Choose clearest policy | |

**User's choice:** Dropdown with current

---

## Staff Chat

| Option | Description | Selected |
|--------|-------------|----------|
| Same as guest chat | Reuse ChatContainer components — consistent, less code | |
| Staff-specific design | New staff-focused design with admin tools, metadata sidebar — different purpose | ✓ |
| Hybrid approach | Guest chat base + staff additions (room info, request actions) — hybrid approach | |
| You decide | Choose based on feature differences | |

**User's choice:** Staff-specific design

**Notes:** Different interface because staff have different needs (tools, context, actions).

---

| Option | Description | Selected |
|--------|-------------|----------|
| Room + history | Room number, hotel name, check-in date, conversation history | ✓ |
| Minimal (room only) | Only room number and current request — minimal, privacy-focused | |
| Full guest profile | Room, guest name (if shared), stay dates, previous requests — rich context | |
| You decide | Balance context with privacy | |

**User's choice:** Room + history

**Notes:** Staff get room context and conversation history but not guest PII.

---

| Option | Description | Selected |
|--------|-------------|----------|
| Yes, all visible | All messages visible with sender name — transparent, prevents confusion | ✓ |
| Partial visibility | Staff names shown but responses consolidated — cleaner but less clear who said what | |
| Guest sees less | Only guest messages visible to guest, staff see everything — dual mode | |
| You decide | Choose clearest approach | |

**User's choice:** Yes, all visible

**Notes:** Full transparency among staff prevents confusion and duplicate responses.

---

| Option | Description | Selected |
|--------|-------------|----------|
| Role badge | "Staff (Housekeeping)" badge on message — clear, professional | ✓ |
| Generic "Staff" | "Hotel Staff" generic label — friendly but less specific | |
| Actual name | Staff member name — personal but can cause favoritism issues | |
| You decide | Choose based on guest experience | |

**User's choice:** Role badge

**Notes:** Staff identified by role/department, not personal name. Maintains professionalism.

---

## Claude's Discretion

None — user made specific choices for all discussed areas.

## Deferred Ideas

None — discussion stayed within phase scope.
