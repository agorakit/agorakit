# CSS organization

Stylesheets are organized by what they style, not by whether a rule comes from
Tabler or the application. Each file contains the relevant purged Tabler
1.1.1/Bootstrap 5 rules followed by project styles for that same concern.

## Load order

1. `base.css` - resets, document defaults, typography, and shared design tokens.
2. `layout.css` - containers, responsive grid, and page-level structure.
3. `components.css` - reusable framework and application components.
4. `forms.css` - controls, validation, and form layout.
5. `utilities.css` - spacing, sizing, display, color, and text helpers.
6. `integrations.css` - Unpoly, FullCalendar, messages, and Tom Select.

The order follows the cascade: base rules first, then layout and components,
with utilities and integration-specific rules later. Additional page styles
are loaded after these files.

## Conventions

- Use the section headings in each stylesheet to find rules quickly.
- Keep each rule in the file that matches its purpose, regardless of origin.
- Define repeated application values as `--ak-*` custom properties in `base.css`.
- Keep selectors as simple and reusable as practical.
- Avoid duplicating Tabler utility classes; use the existing utility in Blade.
- Update this document and the stylesheet links in
  `resources/views/partials/header.blade.php` when the structure changes.

The section-comment convention follows the [MDN CSS organization guidance](https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics/Organizing).
