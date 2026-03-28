# Phase 2: Guest Chat & AI FAQ - Context

**Gathered:** 2026-03-28
**Status:** Ready for planning

## Phase Boundary

Guest-facing chat interface with:
- Chat UI for sending/receiving messages (guests)
- AI-powered FAQ responses to common questions
- Embeddable widget for hotel websites
- Standalone chat page accessible via QR code
- Mobile-first, touch-friendly, WCAG AA accessible

## Implementation Decisions

### Chat Greeting & Welcome
- **D-01:** Hotel-customizable greeting message (configured by admin in panel)
- **D-02:** Greeting always shows when chat opens (every time, not just first visit)

### AI Message Presentation
- **D-03:** AI messages use same visual styling (color/bubbles) as human responses, but include "AI Assistant" text label
- **D-04:** Show animated typing indicator ("..." dots) while AI is generating response
- **D-16:** AI offers escalation option when uncertain ("Would you like to speak to a staff member?")

### Chat Visual Design & Layout
- **D-05:** Classic left/right split - guest messages on right, responses on left, different background colors
- **D-06:** Fixed bottom bar for message input (send button visible, full-width text field)
- **D-07:** Load last 20 messages initially, scroll up to load more (infinite scroll pattern)
- **D-11:** Enter to send, Shift+Enter for newline (multi-line support)
- **D-12:** Checkmark delivery indicators - single check for sent, double for delivered
- **D-13:** Empty state shows greeting + quick suggestion chips (fixed prompts)
- **D-14:** Fixed quick prompts: "What time is checkout?", "What's the WiFi password?", etc.
- **D-17:** 500 character limit with visible counter

### Chat Widget Behavior
- **D-08:** Widget starts collapsed as chat bubble icon in corner
- **D-09:** Widget position configurable by hotel (bottom-right or bottom-left)
- **D-10:** Slide + fade animation for opening/closing widget

### Mobile Behavior
- **D-18:** Full screen mode on mobile devices (chat takes full viewport, browser chrome hidden)

### Error Handling
- **D-15:** Auto-retry up to 3 times on AI failure, then show error message

### Claude's Discretion
- Specific color values for guest vs response message backgrounds (use Royal Blue #1e40af as primary)
- Quick prompt chip phrasing and count (3-4 suggestions)
- Exact timing for typing indicator delay
- Error message wording
- Scroll-to-bottom behavior on new messages
- Widget sizing/dimensions (collapsed and expanded)
- Avatar/initial display for AI vs staff messages

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project Documentation
- `.planning/PROJECT.md` — Full project vision, tech stack decisions, constraints
- `.planning/REQUIREMENTS.md` — Complete v1 requirements with acceptance criteria
- `.planning/ROADMAP.md` — Phase 2 scope and success criteria
- `.planning/phases/01-foundation-core-authentication/01-CONTEXT.md` — JWT/session decisions (guest sessions use room_id JWT)

### External Specifications
- **OpenAI API** — For AI chat completions (GPT model for FAQ responses)
- **WCAG 2.1 AA** — Accessibility compliance requirements

## Existing Code Insights

This is a greenfield project. No existing chat components or UI patterns.

### Reusable Assets
- None (Phase 1 will create authentication foundation)

### Established Patterns
- None yet (Phase 1 will establish auth patterns)

### Integration Points
- Backend: `/backend` (Laravel) — API endpoints for chat messages
- Frontend: `/frontend` (Next.js) — Chat UI components
- Shared types: `/packages/types` — Message, Conversation types

## Specific Ideas

### Quick Prompt Suggestions
Fixed prompts to implement (customize exact wording):
- "What time is checkout?"
- "What's the WiFi password?"
- "What are the hotel hours?"
- "Where is [location]?"

### Hotel Branding in Widget
- Hotels should be able to customize accent color (within reason)
- Hotels should be able to add their logo to widget header
- These will be configurable in hotel admin settings

## Deferred Ideas

None — discussion stayed within phase scope.

---

*Phase: 02-guest-chat-ai-faq*
*Context gathered: 2026-03-28*
