# UI/UX Review Checklist

Use this checklist when the user asks for a full audit, brutal critique, or systematic review.
Prioritize major usability issues before cosmetic polish.

## Table of Contents
1. [Critical: Task Clarity](#critical-task-clarity)
2. [High: Interaction and Flow](#high-interaction-and-flow)
3. [High: Accessibility](#high-accessibility)
4. [High: Visual Hierarchy](#high-visual-hierarchy)
5. [Medium: Layout and Spacing](#medium-layout-and-spacing)
6. [Medium: Component Quality](#medium-component-quality)
7. [Low: Polish and Trust Signals](#low-polish-and-trust-signals)

---

## Critical: Task Clarity

- **Primary action is unclear** — the user cannot quickly tell what the main action on the screen is
- **Screen purpose is ambiguous** — the page does not immediately communicate what it is for
- **Competing calls to action** — too many buttons or equally emphasized actions create indecision
- **Copy hides meaning** — generic wording like "Submit", "Proceed", or "Manage" without context
- **Important status is buried** — errors, warnings, success states, or pending actions are not obvious enough

## High: Interaction and Flow

- **Too many decisions too early** — users are asked to choose before they understand consequences
- **Weak next-step guidance** — after finishing one action, the UI does not make the next action obvious
- **Inadequate system feedback** — no visible response after clicking, saving, loading, filtering, or failing
- **Forms feel risky or long** — poor sequencing, too many fields, or missing reassurance and validation
- **Navigation lacks orientation** — users cannot tell where they are, what section they are in, or how to go back
- **Destructive actions are under-signaled** — deletion, reset, and irreversible actions are too easy to trigger

## High: Accessibility

- **Insufficient contrast** — text or controls are hard to read against their background
- **Focus state is missing or weak** — keyboard users cannot tell where they are
- **Labels are missing** — placeholders are used in place of persistent labels
- **Color-only meaning** — success, warning, and validation depend only on color cues
- **Touch targets are too small** — buttons, toggles, and close controls are difficult to hit
- **Heading structure is illogical** — heading levels do not reflect the real hierarchy of the page

## High: Visual Hierarchy

- **Everything has equal weight** — headings, cards, metrics, buttons, and metadata all compete equally
- **Focal point is missing** — the eye does not know where to land first
- **Important information looks secondary** — key data, actions, or statuses are visually under-emphasized
- **Overuse of decoration** — borders, colors, shadows, and badges create noise instead of hierarchy
- **Typography lacks scale** — text sizes and weights do not clearly distinguish importance levels

## Medium: Layout and Spacing

- **Weak grouping** — related content is visually disconnected or unrelated content is packed together
- **Inconsistent spacing rhythm** — gaps vary arbitrarily between similar elements
- **Poor container usage** — cards, panels, and sections are used without a clear reason
- **Line length is hard to read** — content stretches too wide or feels too cramped
- **Responsive collapse is accidental** — layout works on desktop only and breaks into awkward stacks on smaller screens

## Medium: Component Quality

- **Buttons lack hierarchy** — primary, secondary, and tertiary actions look too similar
- **Forms are visually noisy** — excessive borders, inconsistent input sizing, or unclear helper text
- **Tables are hard to scan** — dense rows, weak alignment, unclear sorting, or actions detached from data
- **Empty states are unhelpful** — they do not explain what is missing or what to do next
- **Modals are overused** — simple tasks are hidden behind disruptive overlays
- **Filters are disconnected** — controls are far from the content they affect or require too much effort to use

## Low: Polish and Trust Signals

- **UI feels dated** — heavy borders, inconsistent radii, outdated spacing, or low-quality defaults reduce trust
- **State design is incomplete** — hover, focus, disabled, loading, selected, and error states are not well defined
- **Microcopy is weak** — labels and helper text feel generic, robotic, or ambiguous
- **Visual noise exceeds value** — icons, badges, dividers, and shadows are present without improving comprehension
- **Tone does not match product** — interface feels too playful, too sterile, or too dense for its context
