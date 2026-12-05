# Custom Theme

This theme belongs to Sudio. Read the site instructions at `/Users/su/sudio/temp/sudio-landing-page/AGENTS.md` and the Flynt skill at `/Users/su/.codex/skills/flynt/SKILL.md`, including when only the theme directory is open.

Use ACF, Twig, and Tailwind CSS 4 for new components. Run `npm ci`, `npm start`, and `npm run build` from this directory. For Composer, run `composer install` from this directory using the PHP environment for this Sudio site.

Write agent instructions, technical documentation, code identifiers, and comments in English. Keep site copy in the CMS and source strings for interface translations in English.

## Styling conventions

- Use SCSS for stylesheet authoring, including new components.
- Prefer Tailwind utility classes throughout the project, including directly in Twig templates.
- When a custom class is needed, prefer composing Tailwind utilities with `@apply` in SCSS wherever practical.
- Follow Tailwind's theme tokens, layers, responsive conventions, and state variants. Use custom CSS declarations when utilities or `@apply` do not express the required behavior clearly.
- This project convention takes precedence over skill guidance that limits SCSS to legacy components.

## Design system

Read `docs/design-system.md` before styling. The confirmed token source is the Sudio Figma foundations linked there. Use `assets/styles/tokens.css` for Tailwind theme definitions and `assets/styles/design-system.scss` for SCSS with `@apply`. New `@apply` component partials must be imported through that SCSS entry. The npm scripts compile SCSS before Tailwind and watch both stages. Do not edit generated `.cache` or `dist` files.


## Text structure and spacing

- Do not use hardcoded `<br>` tags in components or templates to separate text, content blocks or interface elements, or to force heading wraps.
- Use semantic elements and layout/spacing utilities (for example, paragraphs, flex/grid, gap, margin and padding). Let text wrap naturally according to its available width.
- Preserve `<br>` elements originating from WYSIWYG content. This exception does not permit adding breaks in component markup or injecting them into plain-text fields.
