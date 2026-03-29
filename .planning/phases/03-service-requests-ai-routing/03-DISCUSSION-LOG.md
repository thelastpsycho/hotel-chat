# Phase 3: Service Requests & AI Routing - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-03-29
**Phase:** 3-Service Requests & AI Routing
**Areas discussed:** Request Initiation, AI Classification, Status Display, Request Flow, Request Display, Details Capture, Mis-routing Handling, Status Updates

---

## Request Initiation

| Option | Description | Selected |
|--------|-------------|----------|
| Quick action buttons | Button in chat header + explicit quick prompt chips like 'Request towels' or 'Need maintenance' | ✓ |
| Natural language intent detection | AI detects when guest message is a request vs question, prompts to confirm details | |
| AI auto-creation with confirmation | Guest types 'I need...' and AI auto-creates request, showing summary for confirmation | |

**User's choice:** Quick action buttons

---

## AI Classification Confidence Display

| Option | Description | Selected |
|--------|-------------|----------|
| Show confidence + offer change option | Show 'X% confident' badge on request summary, offer 'Send to different dept' option if below 90% | |
| Silent classification with correction | Just show classified department, provide 'Wrong department?' button for manual correction | |
| Typing indicator + result | Brief animation showing AI's decision process, then present result | ✓ |

**User's choice:** Typing indicator + result

---

## Status Display to Guests

| Option | Description | Selected |
|--------|-------------|----------|
| In-chat expandable cards | Guest taps request card to expand full timeline with timestamps and status changes | ✓ |
| Separate section in chat | Dedicated 'My Requests' section above chat message list with status badge per request | |
| Message-level badges | Each message gets status indicator badge, guest filters by status | |

**User's choice:** In-chat expandable cards

---

## Urgency Determination

| Option | Description | Selected |
|--------|-------------|----------|
| AI detects keywords | All guest requests start as normal, AI or staff can escalate based on keywords/content | ✓ |
| Guest self-selects with prompt | After AI classifies department, guest sees 'Is this urgent?' toggle/slider before confirming | |
| Silent (staff changes later) | Everything normal unless guest uses urgent language; staff can change from dashboard | |

**User's choice:** AI detects keywords

---

## Request Creation Flow

| Option | Description | Selected |
|--------|-------------|----------|
| Draft then confirm | Guest clicks quick action → AI fills draft → guest edits → confirms → request created | |
| Immediate creation | Guest clicks quick action → request created immediately → guest can edit details after | ✓ |
| Message-based flow | Quick action sends pre-written message, AI responds and creates request from conversation | |

**User's choice:** Immediate creation

---

## Request Display in Chat

| Option | Description | Selected |
|--------|-------------|----------|
| Special card styling | Request card styled differently from normal chat - icon, department badge, status indicator | |
| Badge on regular message | Looks like regular message but has 'Request' badge and status pill | ✓ |
| Message + card combo | Summary message + separate collapsible card with full details | |

**User's choice:** Badge on regular message

---

## Additional Details Capture

| Option | Description | Selected |
|--------|-------------|----------|
| AI asks follow-up questions | AI prompts: 'Any specific time preferred?' 'How many?' etc. for common request types | ✓ |
| Single message capture | Guest enters all info in one message, AI extracts and categorizes | |
| Optional detail field | Quick action has optional 'Add details' field, guest can add or skip | |

**User's choice:** AI asks follow-up questions

---

## Mis-routed Request Handling

| Option | Description | Selected |
|--------|-------------|----------|
| Staff/guest can reclassify | Guest or staff can click 'Wrong dept' → AI re-analyzes or staff picks correct one | ✓ |
| Staff-only reclassify | Staff can reclassify from dashboard; guests request change via chat message | |
| AI asks for confirmation | AI flags low confidence (<70%), prompts guest to confirm or select department | |

**User's choice:** Staff/guest can reclassify

---

## Status Change Notification

| Option | Description | Selected |
|--------|-------------|----------|
| In-chat message + card update | New status message appears in chat; request card's badge updates automatically | ✓ |
| Card update only | Request card badge updates; no new message (check card for latest status) | |
| Notification + animation | Notification badge + subtle card animation; tap to see what changed | |

**User's choice:** In-chat message + card update

---

## Claude's Discretion

Areas where user deferred to Claude's judgment:
- Specific color values for request badges and status indicators
- Exact timing for typing indicator delay during classification
- Request card expansion animation behavior
- Follow-up question phrasing for each request type
- Urgent keyword list (start with: urgent, emergency, ASAP, broken, leak, fire, hurt, sick)

## Deferred Ideas

None — discussion stayed within phase scope.
