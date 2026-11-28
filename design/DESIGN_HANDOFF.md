# What's On Cebu: design handoff for Claude Code

Reference design: `Main.dc.html` (homepage, 1360px desktop, fluid down to phone width).
It is a design-tool file, NOT production code. Its `<x-dc>`, `<sc-for>`, `<sc-if>` and `{{ }}` syntax
must be translated into real templates (Django or Laravel Blade). Treat it as the visual source of truth:
layout, spacing, colours, type, copy structure. Sample text in [brackets] is placeholder data.

## Design tokens

```css
:root {
  --ink: #0B2530;        /* text, dark bars, footer */
  --sea: #0B5C78;        /* primary blue, links, accents */
  --sea-dark: #083A4E;   /* newsletter strip */
  --sea-tint: #E4F0F4;   /* soft blue backgrounds, chips */
  --mango: #F28C28;      /* primary CTA background (text on it: --ink) */
  --mango-text: #A8470A; /* orange text on light backgrounds (passes contrast) */
  --mango-tint: #FDEBD6;
  --sand: #FBF8F3;      /* page background */
  --line: #E3DDD2;      /* borders */
  --muted: #4C6270;     /* secondary text */
  --font-display: 'Fraunces', Georgia, serif;   /* weights 500, 600 */
  --font-body: 'Inter', system-ui, sans-serif;  /* weights 400-700 */
  --radius-card: 16px; --radius-lg: 20px; --radius-btn: 12px;
  --maxw: 1240px; --gutter: 32px;
}
```

Type scale: H1 48/1.05 Fraunces 600 · H2 30 Fraunces 600 · card title 16-17 Inter 600 · body 15 · meta 13.
Eyebrow labels: 13px, 600, uppercase, letter-spacing .12em, `--mango-text`.
Cards: white, 1px `--line` border, hover lifts 2px with a soft shadow. Buttons min-height 44px.

## Homepage blocks, in order (from plan §6 / §16.3)

1. Utility bar + header (logo, 7-item menu, search, "Get the Thursday email")
2. Hero: "This week in Cebu", 5 picks (1 large, 4 small) + "Today & tomorrow" side panel
3. Newsletter strip (no ads above it)
4. This weekend + New & noteworthy
5. Builders of Cebu interview spotlight + 3 recent profiles
6. First week (tabs: Visiting / Moving here) + Neighbourhoods grid
7. Eat & Drink lists + Doable in a day? cards
8. New developments tracker + Live here guides
9. Cebu Business Brief + Directory search
10. Events for the business community
11. Footer (trust pages, socials, "An independent publication by [entity]")

## Rules to keep
- Every listing shows "Checked on {date}".
- Sponsored items are labelled "Partner", always in the same position.
- Ads never appear above the newsletter strip.
- Mobile first: blocks stack in the same order; tables scroll horizontally in a box.
- Use real `<a>`, `<button>`, `<label>` + `<input>` (accessibility).
