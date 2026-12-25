# Vaedor Base

A lightweight base theme for client sites and demos. PHP templates, one compiled
stylesheet, core Gutenberg blocks plus one theme block (product grid). No page builder,
no settings tables.

Requirements: WordPress 6.6+, PHP 8.0+.

## What lives where

| Concern | Where |
| --- | --- |
| Palette, fonts, font sizes, heading sizes (h1–h6), body typography, spacing scale, content/wide widths, shell width, radii, button look | `theme.json` |
| Logo | Customizer → Site Identity (core) |
| Brand colors (accent, text, headings, background) | Customizer → Colors (overrides the `theme.json` palette) |
| Header button, breadcrumbs, footer description, copyright | Customizer → Header / Footer |
| Address, opening hours, phone, email | Settings → Contacts |
| Page content and section layout | Gutenberg, with core blocks (Group, Columns, Cover, Buttons…) |

Customizer values are theme mods. An empty value falls back to `theme.json`.
Colors that depend on others follow them: a new accent sets the hover color and the text on
accent; a new text or background color sets the muted text (kept at 4.5:1 contrast or more) and
the border color. An accent that does not read as text gets a readable version for links, outline
buttons and focus (`--accent-text-color`, 4.5:1). On a dark background the surface color (cards, footer, inputs) follows it, and
text or headings that were not set by hand switch to a readable color.

## Structure

```
functions.php        loads inc/*
inc/setup.php        theme supports, text domain, content width (from theme.json), pattern category
inc/enqueue.php      main.min.css + navigation.js (only when a primary menu exists)
inc/customizer.php   the 3 Customizer sections + palette filter
inc/breadcrumbs.php  trail above the title (Yoast SEO's own when it is on)
inc/menus.php        menu locations, BEM menu classes
inc/widgets.php      sidebar and footer widget areas
inc/product-grid.php product grid block (render, assets) + post list column sliders
inc/block-styles.php block styles: Group "Card", Paragraph "Eyebrow" / "Lead"
blocks/product-grid/ block.json, editor.js (+ editor.asset.php); its CSS is in assets/scss/components/_product-grid.scss
front-page.php       no own layout: page template for a static front page, home.php for posts
patterns/            hero, cards, content (process), media, faq, cta, contact (English text, translated in languages/)
page-templates/      landing.php: page without title, sidebar or comments
template-parts/      post card, page/single/none content, post-list (grid + pagination for home, archive, search)
assets/scss/         source; assets/css/ is generated
assets/js/navigation.js  mobile menu + submenu buttons (aria-expanded, Escape, outside click)
languages/           .pot, bg_BG.po (source) and the generated bg_BG.l10n.php + JSON
bin/                 i18n.mjs (translations), check-css.mjs (CSS budget)
phpcs.xml.dist       WordPress Coding Standards config
.github/workflows/   the same checks on every pull request
```

## CSS

```sh
npm ci
npm run build   # or: npm run watch
npm run check   # build + fail if a stylesheet is over budget
```

Output: `assets/css/main.min.css` (frontend) and `assets/css/editor.min.css` (editor).
Do not edit the generated files. Production needs no Node.js.

`base/_root.scss` only maps short names (`--accent-color`, `--space-md`…) to the
`--wp--preset--*` and `--wp--custom--*` variables that WordPress creates from `theme.json`.
To change a value, change `theme.json`.

Budget: `main.min.css` stays **under 24 KB** (about 5 KB gzipped), `editor.min.css` under 14 KB; the pattern section kit
(`sections/_sections.scss`) is about 3 KB of that. `npm run check` fails when it is over.

## Class naming (BEM)

- `.site`: page wrapper (sticky footer). One per page.
- `.shell`: centered, padded width container. Modifiers: `.shell--narrow`, `.shell--full`.
- `.section` with `__head`, `__eyebrow`, `__title`, `__description`: a page section
  (`layout/_section.scss`, the only place these are defined). `.section__head--split` puts the
  title on the left and a link/button on the right. Pattern modifiers (`.section--hero`,
  `--cards`, `--content`, `--media`, `--faq`, `--cta`, `--contact`) only set padding
  and live in `sections/_sections.scss`. On a block with its own text color the head inherits it.
- `.card` with `__media`, `__body`, `__meta`, `__title`, `__link`, `__content`, `__actions`.
  Modifiers sit on `.card` itself, e.g. `.card--flat`. `.card-grid` is a separate block for listings.
- `.btn` with `__label`. Modifiers: `.btn--primary` (filled), `.btn--outline`, `.btn--text`.
  Always add a modifier: plain `.btn` is only the shape. This is the only button class.
- `.product-grid`: grid with columns per breakpoint (CSS variables from the block or the Customizer).
- `.breadcrumbs` with `__list`, `__item`, `__link`; current page `.breadcrumbs__item--current`.
- `.header__*`, `.footer__*`, `.menu--primary|footer`, `.entry__*`.

Variants are modifiers on the block itself, never wrapper or context classes.

## Product grid block

`Product grid` / `Продуктов грид` (`vaedor/product-grid`) holds any blocks (cards, groups) in a grid.
Columns: desktop 1–6, tablet 1–4, mobile 1–2, set in the block sidebar.
It supports extra CSS classes, wide/full alignment and an HTML anchor.
Post lists (`home.php`, `archive.php`, `search.php`) use the same grid; their columns are in
Customizer → List columns (Колони на списъците). Card images get a matching `sizes` attribute.
The grid CSS is part of `main.min.css` (`components/_product-grid.scss`), so a child theme's `style.css`,
which loads after it, can override `.product-grid` without extra specificity.

## Block styles

Editors pick these in the block sidebar → Styles, no class names to type:

| Block | Style | Class | Looks like |
| --- | --- | --- | --- |
| Group | Card | `is-style-card` | card surface: border, radius, shadow, padding |
| Paragraph | Eyebrow | `is-style-eyebrow` | `.section__eyebrow` |
| Paragraph | Lead | `is-style-lead` | larger intro text |

Patterns still use the BEM classes; both work.

## Switches

Filters for a child theme or a plugin (they must run before `after_setup_theme`):

| Filter | Default | Effect |
| --- | --- | --- |
| `vaedor_wp_block_styles` | `true` | `false` drops core's opinionated block CSS (`wp-block-styles`) |
| `vaedor_disable_emoji` | `false` | `true` removes WordPress emoji scripts and styles |
| `vaedor_content_width` | from `theme.json` | content width for embeds and images |
| `vaedor_breadcrumbs` | trail of the page | add, drop or rename steps (`label`, `url`) |
| `vaedor_entry_meta` | `date, author, categories, tags` | post details on single posts; drop or reorder parts |

## Contacts, header, footer

- Page content follows Settings → Contacts with `[vaedor_phone]`, `[vaedor_email]`,
  `[vaedor_address]`, `[vaedor_hours]` and the links `#vaedor-phone` / `#vaedor-email`.
- A child theme changes parts, not whole files: `template-parts/header/brand.php`,
  `template-parts/header/search.php`, `template-parts/footer/main.php`, `…/bottom.php`;
  actions `vaedor_before_header`, `vaedor_header_actions`, `vaedor_header_bottom`.
- Header search: `add_theme_support( 'vaedor-header-search' )`.

## One H1 per page

The template's title is the H1. H1 headings inside the content are printed as H2 then (the editor
still shows H1). The front page and the Landing template have no visible title: their first H1
block is the heading, and without one the theme prints a visually hidden H1 (site name on the
front page, page title on Landing; filter `vaedor_hidden_title`). A child theme with its own
`content-page.php` or `content-single.php` calls `vaedor_get_content()` to get the same.

## Breadcrumbs

`vaedor_breadcrumbs()` prints Home / parents / current page above the title of pages, posts, archives and
search results; not on the front page, Landing and 404. On or off: Customizer → Header → Show breadcrumbs.
On by default in the base, off under a child theme. The structured data (`BreadcrumbList`) comes from the SEO plugin.

## Single posts

Above the title: date · author · categories (the default "Uncategorized" alone is not shown).
Below the content: tags. A one-author site drops the author:

```php
add_filter( 'vaedor_entry_meta', fn( $parts ) => array_diff( $parts, array( 'author' ) ) );
```

## Fonts

The base uses system fonts: no files to load, Cyrillic on every platform (Segoe UI, San
Francisco, Roboto, Helvetica/Arial, Noto). Four presets: `base` and `heading` (the same sans
stack), `serif` (Cambria, Georgia…) and `monospace` (for `code`). A child theme ships its own fonts as local `.woff2` files and
declares them in its `theme.json` with `fontFace`. WordPress then prints the `@font-face` rules
on the site **and** in the editor; no PHP, no Google Fonts request (which sends visitor IPs to
Google, a GDPR problem for EU clients). `file:./` resolves to the child theme folder.

```json
"typography": {
  "fontFamilies": [
    {
      "slug": "base",
      "name": "Manrope",
      "fontFamily": "'Manrope', system-ui, sans-serif",
      "fontFace": [
        { "fontFamily": "Manrope", "fontWeight": "400 700", "fontStyle": "normal", "fontDisplay": "swap",
          "src": ["file:./assets/fonts/Manrope-VariableFont_wght.woff2"] }
      ]
    },
    { "slug": "heading", "name": "Lora", "fontFamily": "'Lora', Georgia, serif", "fontFace": [ … ] }
  ]
}
```

Keep the slugs `base` and `heading`: the theme's CSS reads those two. A child's
`fontFamilies` replaces the whole base list; copy `serif` or `monospace` if the editor should
still offer them (`code` falls back to the system monospace font). Prefer one variable
font per family (`"fontWeight": "400 700"`) and only the styles you use. Download `.woff2`
files from the font's source (e.g. google-webfonts-helper or the foundry) and check the license
(OFL is fine). See `vaedor-restaurant` for a working example.

## Translations

Pattern text is English in the source too; Bulgarian sites get the `bg_BG` translation when the
pattern is inserted. Replace the copy after inserting: it is sample text.

Source strings are English; `languages/bg_BG.po` holds the Bulgarian translation.
No WP-CLI or gettext tools needed:

```sh
npm run i18n:pot     # extract strings into languages/vaedor-theme.pot, add new ones to every .po
# translate the empty msgstr "" entries in languages/*.po (text editor or Poedit)
npm run i18n:build   # compile .po → {locale}.l10n.php (PHP) + JSON for the block editor script
```

Commit the generated files: production needs no Node.js. Another language: copy `bg_BG.po`
to `{locale}.po`, change the `Language` header, translate, build.

## Code style

`phpcs.xml.dist` configures the WordPress Coding Standards (text domain, `vaedor` prefix).
Install once with Composer:

```sh
composer global config allow-plugins.dealerdirect/phpcodesniffer-composer-installer true
composer global require wp-coding-standards/wpcs:"^3.0"
```

Then run `phpcs` in the theme folder (`phpcbf` fixes formatting). The code passes with no errors or
warnings; keep it that way.

## Accessibility

Skip link, labelled navigation landmarks, `aria-expanded` menu toggle with Escape support,
a button after every parent menu item that opens its submenu (touch and keyboard; hover still works on desktop),
focus moves into the mobile menu when it is opened from the keyboard,
visible `:focus-visible` outlines, and `prefers-reduced-motion`, which disables transitions and animations.

## Theme screenshot

`screenshot.png` (1200×900) shows the base with the Hero and Services patterns. A child theme
ships its own `screenshot.png` with its look.

## Child themes and plugins

A child theme is **only** `theme.json` + `style.css` + a few template/pattern files.
Base loads the child's `style.css` automatically, on the frontend and in the editor, so the child needs no `functions.php`
(fonts included, see below; `editor-styles`, `responsive-embeds` and `add_editor_style` are already set by the base).
The footer has a **Footer** widget area for extra columns such as opening hours or social links.
On the front page the title is hidden and `.alignfull` blocks span the full viewport. For other
landing pages pick the page template **Landing (no title)**: same layout, no sidebar or comments.
The base has no landing page of its own. A child theme that needs a fixed landing page
ships its own `front-page.php` (see `vaedor-studio-child`).
If a child theme needs PHP logic (CPTs, forms, integrations, options), that logic belongs in a plugin.

A demo on this base should take 1–2 days. If it takes longer, the base is still too heavy.
