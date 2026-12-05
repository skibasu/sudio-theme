# Sudio design system

Source: [Figma foundations](https://www.figma.com/design/FlANigi2IZO43h8ZedUNzZ/Untitled?node-id=4-181), frame `7:108`. Read on 2026-12-05.

## Sources and build

- `assets/styles/tokens.css`: the 23 semantic colors, 12 typography roles, spacing, radii, container and breakpoint from Figma, defined with Tailwind 4 `@theme static`.
- `assets/styles/rethink-sans.css`: local font loading. See `assets.md` for provenance and license.
- `assets/styles/design-system.scss`: shared SCSS styles composed with `@apply` and the existing Flynt variable bridge. Import new component SCSS partials that use `@apply` into this entry.
- `assets/main.css`: Tailwind entry, token imports, generated SCSS import and explicit source scanning.
- `.cache/sudio-design-system.css`: generated intermediate CSS; do not edit or commit.

Tailwind 4 does not directly support Sass. To preserve SCSS authoring, `styles:generate` compiles the dedicated SCSS entry first; Tailwind then resolves its `@apply` directives together with the theme. Keep Tailwind's own imports and `@theme` in plain CSS. Existing legacy SCSS remains in its original pipeline; import new `@apply` partials only through the dedicated entry to avoid duplicate styles.

`npm start` compiles SCSS, then watches SCSS and runs Vite concurrently. `npm run build` runs all linters, compiles SCSS, and creates production assets. `npm run watch` watches both stages for production output. No dependencies were added. Use these npm commands rather than invoking Vite directly on a clean checkout.

## Utilities

Use semantic colors directly: `bg-canvas`, `bg-surface`, `text-ink`, `text-muted`, `border-line`, `bg-action`, `hover:bg-action-hover`, `active:bg-action-pressed`, `focus-visible:outline-focus`, `disabled:bg-disabled`, `disabled:text-disabled-text`.

Typography utilities include the Figma size, line height, letter spacing, and weight:

| Utility | Size / line height | Weight | Tracking |
| --- | --- | --- | --- |
| `text-heading` | 52 / 58 px | 500 | -0.032em |
| `text-heading-mobile` | 36 / 42 px | 500 | -0.025em |
| `text-section` | 40 / 48 px | 500 | -0.025em |
| `text-section-mobile` | 28 / 36 px | 500 | -0.016em |
| `text-card` | 28 / 36 px | 500 | -0.016em |
| `text-lead` | 20 / 30 px | 400 | 0 |
| `text-body` | 18 / 28 px | 400 | 0 |
| `text-small` | 14 / 20 px | 400 | 0 |
| `text-eyebrow` | 16 / 24 px | 500 | 0 |
| `text-label` | 14 / 20 px | 500 | 0 |
| `text-control` | 16 / 24 px | 500 | 0 |
| `text-value` | 16 / 24 px | 400 | 0 |

Use `text-heading-mobile md:text-heading` and `text-section-mobile md:text-section` for responsive roles. Bare h1/h2 and `.h1`/`.h2` receive the same responsive styles through SCSS `@apply`.

- Base spacing: 4 px (`--spacing: 0.25rem`).
- Desktop breakpoint: `md:` = 48rem / 768 px.
- Content width: `max-w-sudio` = 85rem / 1360 px.
- Gutters: `px-5 md:px-10` = 20 / 40 px.
- Keep gutters outside the content cap: `.sudio-container` outer wrapper, `mx-auto max-w-sudio` inner wrapper. At 1440 px, 1360 px remains for content.
- Heading/content gap: `gap-header-gap` = 40 px.
- Control height: `h-control` / `min-h-control` = 44 px.
- Textarea height: `h-textarea` / `min-h-textarea` = 104 px.
- Radii: `rounded-control` = 8 px; `rounded-panel` = 20 px.

Default Tailwind utilities remain available for existing components. The semantic Sudio tokens define the new design system. This task implements foundations; full button, form and page component designs remain separate work.

## Local preview

With `npm start`, open http://localhost:5173/docs/design-system.html. It uses the actual theme styles and exercises the complete token set. A production copy is built to `dist/docs/design-system.html` and can be served by the local WordPress web server under the theme directory.

The preview is a development reference, with no WordPress page, CMS content, navigation item or external publication.

## Verification — 2026-12-05

- Full `npm run build`: JavaScript, PHP, SCSS and CSS lint plus production bundle passed.
- Production preview checked in the browser at CSS viewport widths 1440, 390 and 360 px; no horizontal overflow at the checked widths.
- All 23 swatches matched the Figma RGB values; all 12 text roles matched size, line height, weight and tracking.
- Responsive headings: 52/58 px on desktop, 36/42 px on mobile; section headings: 40/48 px and 28/36 px.
- Rethink Sans loaded locally; Polish sample text was checked in the browser.
- Control/textarea heights, panel radius and heading gap matched 44/104/20/40 px (subject to browser subpixel rounding).
- `npm start` launched Vite and Sass together. Touching the SCSS source triggered automatic recompilation. The development preview rendered the expected font, body line height and background without console errors.
- `package-lock.json` and dependency versions are unchanged.
- This verification covers the foundation preview and asset pipeline, not the implementation of the five full page designs.


## Text structure and spacing

- Do not use hardcoded `<br>` tags in components or templates to separate text, content blocks or interface elements, or to force heading wraps.
- Use semantic elements and layout/spacing utilities (for example, paragraphs, flex/grid, gap, margin and padding). Let text wrap naturally according to its available width.
- Preserve `<br>` elements originating from WYSIWYG content. This exception does not permit adding breaks in component markup or injecting them into plain-text fields.
