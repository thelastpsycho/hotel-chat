# Phase 3: Service Requests & AI Routing - Context

**Gathered:** 2026-03-29
**Status:** Ready for planning

## Phase Boundary

Service request system with:
- Guest-initiated requests via chat (quick action buttons + natural language)
- AI classification into 5 departments with urgency detection
- Request status tracking (Pending → In Progress → Completed)
- Live status updates in chat for guests
- Staff dashboard integration points (created in Phase 4)

## Implementation Decisions

### Request Initiation
- **D-01:** Quick action buttons in chat header (e.g., "Request towels", "Need maintenance") + explicit quick prompt chips
- **D-02:** Natural language intent detection - AI detects when guest message is a request vs question
- **D-03:** AI auto-creation with confirmation - guest types request, AI creates and shows summary for confirmation

### Request Creation Flow
- **D-04:** Immediate creation - quick action creates request immediately, guest can edit details after
- **D-05:** Message-based flow - quick action sends pre-written message, AI responds and creates request from conversation
- **D-06:** AI asks follow-up questions for details - "Any specific time preferred?", "How many?" etc. for common request types

### AI Classification & Confidence Display
- **D-07:** Typing indicator + result - brief animation showing AI's decision process, then present classification result
- **D-08:** AI detects keywords for urgency (urgent, emergency, ASAP, etc.)
- **D-09:** Classification confidence logged for analytics (ROUTE-04)
- **D-10:** Staff and guest can reclassify mis-routed requests (ROUTE-05)

### Request Display in Chat
- **D-11:** Badge on regular message - request messages look like normal chat but have "Request" badge and status pill
- **D-12:** In-chat expandable cards for status - guest taps request card to expand full timeline with timestamps
- **D-13:** In-chat message + card update for status changes - new status message appears, request card badge updates

### Status Tracking & Display
- **D-14:** Status flow: Pending → In Progress → Completed (STATUS-01)
- **D-15:** Visual badges/indicators clearly show status (STATUS-05)
- **D-16:** Status timeline shows history of changes (STATUS-04)

### Urgency Detection
- **D-17:** AI detects urgent keywords - all requests start normal, AI or staff escalates based on content
- **D-18:** Urgency is a boolean field (normal/urgent) with AI confidence logged

### Department Routing
- **D-19:** 5 pre-defined departments: Housekeeping, Engineering/Maintenance, F&B, Front Desk/Concierge, General
- **D-20:** Requests routed to appropriate department queue (ROUTE-03)

### Claude's Discretion
- Exact quick action button labels and count (3-5 typical requests)
- Follow-up question phrasing for each request type
- Confidence threshold for escalation prompts
- Urgent keyword list (start with: urgent, emergency, ASAP, broken, leak, fire, hurt, sick)
- Request card expansion animation
- Status badge styling and colors
- Timeline detail format

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project Documentation
- `.planning/PROJECT.md` — Full project vision, tech stack decisions, constraints
- `.planning/REQUIREMENTS.md` — Complete v1 requirements with acceptance criteria (REQ-01 through REQ-04, ROUTE-01 through ROUTE-05, STATUS-01 through STATUS-05)
- `.planning/ROADMAP.md` — Phase 3 scope and success criteria

### Prior Phase Context
- `.planning/phases/01-foundation-core-authentication/01-CONTEXT.md` — JWT sessions, department model, multi-tenancy
- `.planning/phases/02-guest-chat-ai-faq/02-CONTEXT.md` — Chat UI patterns, AI integration, guest message flow

### Existing Code to Reuse
- `backend/app/Models/Conversation.php` — Message history context
- `backend/app/Models/Message.php` — Guest message structure
- `backend/app/Services/AI/AIService.php` — OpenAI integration pattern
- `backend/app/Models/Department.php` — 5 pre-defined departments
- `frontend/src/components/chat/ChatContainer.tsx` — Chat UI foundation
- `frontend/src/components/chat/MessageBubble.tsx` — Message display component
- `packages/types/src/index.ts` — Shared type definitions

## Existing Code Insights

### Reusable Assets
- **ChatContainer** - Extend to add quick action buttons in header
- **MessageBubble** - Add badge variant for request messages
- **AIService** - Extend with classification and urgency detection
- **Conversation/Message models** - Add requests table with foreign key to messages

### Established Patterns
- UUID primary keys for all models
- Guest JWT with room_id for auth
- OpenAI GPT for AI responses
- Royal Blue (#1e40af) primary color
- Mobile-first responsive design
- Service layer pattern for business logic

### Integration Points
- Backend: Create `ServiceRequest` model with migration
- Backend: Extend `AIService` for classification logic
- Backend: Add request status enum and tracking
- Frontend: Add quick action buttons to chat header
- Frontend: Create request card component (expandable)
- Frontend: Update MessageBubble for request badges

## Specific Ideas

### Quick Action Buttons (start with these)
- "Request towels"
- "Need maintenance"
- "Room service"
- "Extra amenities"
- "Front desk help"

### Follow-Up Questions by Request Type
- Housekeeping: "What time should we come?" / "How many towels?"
- Maintenance: "What seems to be the problem?" / "Is it an emergency?"
- Room Service: "What would you like to order?" / "What time?"
- Front Desk: "How can we help?" / "Are you in the room now?"

### Urgent Keywords (initial list)
- urgent, emergency, ASAP, immediately, hurry, quickly, broken, leak, fire, smoke, hurt, sick, injured, pain, bleeding, dangerous, unsafe

## Deferred Ideas

None — discussion stayed within phase scope.

---

*Phase: 03-service-requests-ai-routing*
*Context gathered: 2026-03-29*
