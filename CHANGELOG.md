# Changelog

Child themes built on this base: check the "Child themes" notes before updating.

## 2.9.0 — 2026-12-25

### Fixed
- A child theme with its own `inc/setup.php`, `inc/customizer.php` or `inc/enqueue.php` replaced the base
  files of the same name and every page ended in a fatal error. The base now always loads its own `inc/` files.
- Custom accent that does not read as text (e.g. yellow on white): links, outline buttons and the focus outline
  use a darker or lighter version of it with 4.5:1 contrast. Filled buttons keep the chosen color.
- Logo: the browser loads a file that fits its box (`sizes`), and the high loading priority goes to the
  first large image of the page, not to the logo.
- Opening the mobile menu from the keyboard moves the focus to its first link; before, Tab skipped the menu.
- No empty author link on posts without an author.

### Added
- Breadcrumbs above the title of pages, posts, archives and search results. Switch: Customizer → Header →
  Show breadcrumbs. Yoast SEO prints the trail when its breadcrumbs are on. `vaedor_breadcrumbs()`, filter `vaedor_breadcrumbs`.
- `theme.json` → `settings.custom.accent-text` and `accent-text-hover` (`--accent-text-color`, `--accent-text-hover-color`).
- GitHub Actions: CSS budget, generated files, PHP syntax (8.0 and 8.4), WordPress Coding Standards.

### Changed
- Archive titles without "Category:", "Tag:"… in front.

### Child themes
- Checked with 7 child themes and WooCommerce at 1280 and 375px.
- Breadcrumbs are off under a child theme until switched on in the Customizer. To turn them on from code, return
  `'1'` for the key `breadcrumbs` in `vaedor_option_default`. A child with its own page, post or archive template
  calls `vaedor_breadcrumbs()` where it wants them.
- Archive titles lose the prefix. To keep it, on `after_setup_theme`:
  `remove_filter( 'get_the_archive_title_prefix', '__return_empty_string', 5 )`.
- A child palette with a light accent sets `accent-text` in its own `theme.json` to a color that reads on its background.
- Child CSS that used `--accent-color` for text keeps working, but does not get the readable version; use `--accent-text-color`.

## 2.8.0 — 2026-12-25

### Fixed
- Customizer colors: with a dark background, cards, the footer and inputs stayed white and their text
  was unreadable. The surface color now follows the background, muted text keeps 4.5:1 on both, and
  text or headings that were not set by hand switch to a readable color.
- Text on a custom accent is always readable (4.5:1), also with light headings; the hover color gets
  lighter instead of darker when dark text on it would become hard to read.
- One H1 per page: H1 headings in the content become H2 below the page or post title; the front page
  and Landing get a visually hidden H1 when their content has none (filter `vaedor_hidden_title`).
- Wide blocks: `theme.json` `wideSize` was ignored on the site (1400px) and used in the editor (960px).
  Both now use it. The base value is 1400px, so the site looks the same.
- `vaedor_disable_emoji` also removes the emoji CSS, not only the script.
- Contact pattern shows the details from Settings → Contacts instead of sample ones; empty ones are hidden.

### Added
- Customizer → List columns shows the chosen number next to each slider.
- `vaedor_get_content()`, `vaedor_hidden_title()`.

### Child themes
- Wide blocks are never wider than `shell-width`. A child with a `shell-width` under 1400px and no own
  `wideSize` should set `wideSize` to the same value, so the editor matches the site.
- A page with a visible title and an H1 heading in the content: that heading now has the H2 size.
- Contact patterns already inserted in pages do not change.

## 2.7.0 — 2026-12-11

### Changed
- Address, opening hours, phone and email moved from the Customizer to **Settings → Contacts**
  (options `vaedor_contact_*`). Address and hours are multiline. Values typed in the Customizer
  before are used until the page is saved. `vaedor_option()` keys are unchanged.
- New `vaedor_address_line()` and `vaedor_address_html()`.

## 2.6.0 — 2026-12-11

### Added
- Header: `vaedor_before_header` and `vaedor_header_bottom` actions; template parts
  `header/brand`, `header/search`.
- Footer: template parts `footer/main` and `footer/bottom`, so a child theme changes the
  columns without copying `footer.php`.
- Customizer: opening hours. Shortcodes `[vaedor_phone]`, `[vaedor_email]`, `[vaedor_address]`,
  `[vaedor_hours]`; links `#vaedor-phone` / `#vaedor-email` in blocks. Filter `vaedor_option_default`.
- `vaedor_icon()` (filter `vaedor_icon_href`) and the `.icon` block.
- Optional header search: `add_theme_support( 'vaedor-header-search' )`.
- Page template "No sidebar". Button modifier `.btn--secondary`.

### Child themes
- Nothing is required. A child with its own `header.php` / `footer.php` is not affected.

## 2.5.1 — 2026-12-04

Checked the primary menu without JavaScript (desktop 1280, mobile 375): on desktop submenus
open on hover and keyboard focus, the second level shows inside the panel; on mobile the menu
is a full open list. No change needed.

### Changed
- Fonts: fuller system font stack (Roboto, Helvetica Neue, Arial, Noto Sans, Liberation Sans and
  emoji fonts after `system-ui` / Segoe UI), so every platform gets a sans with Cyrillic.
- New font presets `serif` (Cambria, Georgia, Noto Serif, Times New Roman) and `monospace`
  (ui-monospace, Cascadia Mono, Menlo, Consolas). `code` uses the `monospace` preset.

### Child themes
- A child with its own `fontFamilies` is unchanged; it does not get the two new presets
  (theme.json replaces the list) and `code` keeps the system monospace font.

## 2.5.0 — 2026-12-04

Checked the primary menu with 2 submenu levels on desktop (1280) and mobile (375): toggles, hover,
one open branch at a time, Escape (innermost first, focus back to its button), outside click.

### Added
- Transitions on all links, buttons, `summary` and form buttons (color, background, border,
  underline color, shadow, opacity), using `--transition`. Inputs fade their border and focus ring.
- Menu: submenus and the mobile menu panel fade and slide in (`opacity`, `translate`,
  `display … allow-discrete` with `@starting-style`). Browsers without it open them at once.
- Menu links and `.btn--text` fade their underline in on hover instead of switching it on.

### Changed
- Desktop dropdowns have rounded corners, a soft shadow and sit above the content (`z-index: 10`).
- Footer menu links get the hover color.
- CSS budget: main 24 KB.

### Child themes
- A child that set `transition` on `a` or `.btn` keeps its own; the base rule uses `:where()`
  (zero specificity).

## 2.4.0 — 2026-12-04

### Added
- Single posts show the author and the categories next to the date (`date · author · categories`;
  the default category alone is hidden) and the tags below the content. Filter `vaedor_entry_meta`
  drops or reorders the parts.
- Customizer: a new text or background color also sets the muted text color (as light as it can be
  while it keeps 4.5:1 contrast on the background) and the border color.
- `screenshot.png` (1200×900): the base with the Hero and Services patterns.
- `.gitattributes`: LF line endings for text files, binary fonts and images.
- Git tags for each version (`v2.2.0` …).

### Child themes
- A child theme that styled `.entry__meta` as one line of text: it is now a flex row with `·` separators.

## 2.3.2 — 2026-12-04

### Changed
- Code passes `phpcs` (WordPress Coding Standards, `phpcs.xml.dist`) with no errors or warnings.
  Only formatting and doc comments changed (arrays one item per line, function doc blocks,
  `@package` in pattern headers); no security or i18n findings. No change in output.

## 2.3.1 — 2026-12-04

Checked in the block editor: all 7 patterns parse as valid blocks; the Card, Eyebrow and Lead
styles and the Landing template show up translated.

### Fixed
- Product grid in the editor showed one column: `InnerBlocks` added a wrapper inside the grid.
  `editor.js` now uses `useInnerBlocksProps`, so the inner blocks are grid items, as on the site.
- Project cards in the editor: the tag and the dark overlay sat below the image (the editor's block
  wrapper `position: relative` won). They are now scoped to `.card--project`.
- Service cards in a pattern grid had different heights (`.section__grid` centres items); a
  `.section__grid.product-grid` stretches them.
- The pattern placeholder image showed at 300×150: the SVG had no `width`/`height`. It now has
  1200×800 and fills its column; `<description>` is now the valid SVG `<desc>`.

## 2.3.0 — 2026-12-04

### Fixed
- The product grid stylesheet loaded after a child theme's `style.css`, so a child could not change
  `.product-grid` (gap, columns) without extra specificity. The grid CSS is now in `main.min.css` and
  `editor.min.css` (`components/_product-grid.scss`); `blocks/product-grid/style.css` and
  `editor.css` are gone, and so is the separate request on post lists.
- Page template names from the base are translated under a child theme too (core used the child's text domain).

### Changed
- Pattern text is English and translatable (Bulgarian in `languages/bg_BG.po`), like the rest of the theme.
  Pattern descriptions no longer mention the internal design reference.
- Contact pattern: the text no longer mentions a form (there is none), sample email is `hello@example.com`.
- FAQ pattern: the `summary` copy in the block comment is gone (the block reads it from `<summary>`).
- `home.php`, `archive.php` and `search.php` share `template-parts/content/post-list.php`; pagination
  now sits in `.section__body` on all three (it was outside on archive and search).
- CSS budget: main 22 KB, editor 14 KB.

### Added
- Page template **Landing (no title)** (`page-templates/landing.php`): no title, sidebar or comments, for
  landing pages other than the front page. The article gets `.entry--landing`.

### Child themes
- A child that styled `.product-grid` with extra specificity to beat the late block stylesheet can drop it.
- A child that overrides `home.php`, `archive.php` or `search.php` keeps working; it can call
  `get_template_part( 'template-parts/content/post-list' )` for the grid.

## 2.2.0 — 2026-12-03

### Fixed
- `.section--hero` had no vertical padding: `--space-3xl` was used but never defined.
- `.section__head`, `__eyebrow`, `__title`, `__description` were defined twice with different
  values; now only in `layout/_section.scss`.
- `search.php` used a different grid than the posts page and archives.
- Content width: `$content_width` (760) did not match `theme.json` `contentSize` (640); it is now
  read from `theme.json`.
- Beside a sidebar, comments and post navigation had double side padding (visible on mobile).
- Block widgets (Recent Posts, Archives…) in the sidebar showed h2-sized titles; sidebar and footer
  widget headings now use the widget title size.
- `.btn--text` is `.btn.btn--text`, so a child theme's `.btn` padding/background no longer leaks into it.
- Customizer colors did nothing on a child theme without its own palette (the filter only saw the
  child's theme.json). The base palette is now used there.
- The editor had no styles for the pattern section kit (hero padding, project cards, steps, FAQ…);
  `editor.min.css` now includes `sections/_sections.scss`.
- Pattern buttons had no `href` (not focusable, not a link); they now have `href="#"`.
- Hero and media pattern images reserve their space (aspect ratio 3/2, cover) to avoid layout shift.

- "Nothing found" sat inside the post grid (`home.php`) and was indented by `.entry` padding;
  it is now `.entry--none` outside the grid.
- Text inputs were taller than the buttons next to them (body line height); inputs use 1.25.
- More space under the comment form title.

### Removed
- Pattern "Vaedor Base / Header" and `.section--header`: it duplicated the theme header
  (`header.php`); inserted into a page it gave two headers. Not used in any site content.

### Added (block editor and switches)
- Block styles: Group → "Card", Paragraph → "Eyebrow" and "Lead" (`inc/block-styles.php`).
- Search form on the 404 page and under the search results title.
- Filters `vaedor_wp_block_styles` (default true) and `vaedor_disable_emoji` (default false).

### Customizer
- A new accent color now also sets the hover color (accent 20% darker) and the text color on
  accent (white or the heading color, whichever has more contrast).

### Changed
- Heading sizes (h1–h6), heading font/weight/line height/letter spacing and body
  font/size/line height moved from SCSS to `theme.json` → `styles`. They now apply in the editor too.
- Pattern cards (`.card--project`, `.card__tag`, `.card__overlay`) use palette colors instead of
  hard-coded white and navy.
- Product grid: gap uses the `lg` spacing token (1.5rem, was 1.25rem); breakpoints in rem, the tablet
  one matches the menu (64rem).
- Post card images get a `sizes` attribute from the Customizer column settings.
- Source strings are English (block title, Customizer labels); Bulgarian moved to `languages/bg_BG.po`.
- `editor.asset.php` version follows `editor.js` (cache busting without manual bumps).
- CSS budget is 20 KB (`npm run check`).

### Added
- Submenu buttons in the primary menu (`aria-expanded`, Escape, outside click). Without JS the old
  hover/focus behaviour stays.
- `languages/` with `bg_BG.po`, generated `bg_BG.l10n.php` and block editor JSON; `bin/i18n.mjs`.
- `phpcs.xml.dist`, `bin/check-css.mjs`, `Update URI: false` (no update from wordpress.org).
- README: fonts via `theme.json` `fontFace`, translations, code style.

### Child themes
- Headings: base heading sizes now come from `theme.json` with zero specificity. A child's own
  `h1 { … }` in `style.css` still wins; a child can also set `styles.elements.h1…h6` in its `theme.json`.
- Archive/search heads stack title and description (no longer side by side). Use
  `.section__head--split` for a title with a link on the right.
- On a Group with its own text color, `.section__eyebrow/__title/__description` inherit that color.
