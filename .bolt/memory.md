# Project memory

## Product intent & audience

- WordPress website (classic PHP theme, no page builders); work is front-end only, focused on the front page first.
- Business appears to be product sales with categories/featured products; mentions of "Logo printing", "Bulk pricing", "MOQ from 25" suggest a B2B/wholesale supplier (likely custom-branded goods).
- User wants iterative design improvement: personalize the front page, then extend to other areas.

## Brand personality & voice

- Brand color: red (used as primary accent).
- Desired feel: modern, premium, confident — moving away from "functional but plain".

## Visual design & UX direction

- Typography: Sora for headings/brand, Inter for body; preconnect for fast webfont loading. Theme previously declared Inter but never loaded it — verify fonts actually load in future edits.
- Design tokens: gradient accent (red→orange), softer borders, glow shadows.
- Hero: gradient highlighted headline words, soft animated background glows, tilted gradient backdrop behind product photo, pill-shaped trust chips, floating "MOQ from 25" badge.
- Header/title bar: airier dark top bar, brand name in heading font with tighter letter spacing, glowing CTA, nav underline styling.
- Micro-interactions: card lifts, icon color flips, arrow nudges, eyebrow accent lines; all respect `prefers-reduced-motion`.
- Dark CTA band with red corner glow and increased padding.
- Keep inlined critical CSS in `functions.php` in sync with the main stylesheet to avoid flash of unstyled/old design.

## Decisions, constraints & rationale

- Edits live in theme files: `functions.php` (font loading, critical CSS) and the main stylesheet/script; no builder plugins involved.
- Front-end only scope; no visual preview possible (renders on user's WordPress server), so changes are verified via code consistency checks.

## Open questions & assumptions

- Hero headline copy not yet personalized — user may want to rewrite it to speak to customers next.
- Exact product niche and target customer not confirmed (inferred B2B/wholesale from MOQ/bulk messaging).
- Which pages/sections to improve after the front page is undecided.