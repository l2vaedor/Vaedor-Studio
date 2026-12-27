# Vaedor Base icon sprite

`sprite.svg` contains reusable interface and brand symbols for the base theme.
All symbols use a `24 × 24` view box. Interface symbols use `currentColor`
with a `1.75` outline; brand symbols use `currentColor` as a solid fill.

## Use from a template

```php
<?php $vaedor_sprite = get_theme_file_uri( '/assets/icons/sprite.svg' ); ?>
<svg class="icon" aria-hidden="true" focusable="false">
	<use href="<?php echo esc_url( $vaedor_sprite ); ?>#vaedor-icon-search"></use>
</svg>
```

`get_theme_file_uri()` lets a child theme override the complete sprite by
providing its own `assets/icons/sprite.svg` file.

```css
.icon {
	width: 1.25em;
	height: 1.25em;
	flex: 0 0 auto;
	color: currentColor;
}
```

Decorative icons should use `aria-hidden="true"`. An icon-only control needs an
accessible name on the control itself, for example `<button aria-label="Search">`.

## Symbol IDs

- Navigation: `menu`, `close`, `search`, `chevron-left`, `chevron-right`,
  `chevron-up`, `chevron-down`, `arrow-left`, `arrow-right`, `arrow-up`,
  `arrow-down`, `external-link`.
- Actions: `download`, `upload`, `share`, `link`, `check`, `plus`, `minus`,
  `heart`, `bookmark`, `play`, `eye`.
- Contact and content: `mail`, `phone`, `map-pin`, `calendar`, `clock`, `user`,
  `users`, `home`, `info`, `warning`, `file`, `image`, `globe`, `rss`, `quote`.
- Brands: `facebook`, `instagram`, `youtube`, `linkedin`, `discord`, `tiktok`.

Every ID is prefixed with `vaedor-icon-`, for example
`#vaedor-icon-arrow-right`.

## Brand notice

The brand symbols are based on Simple Icons, distributed under CC0-1.0.
Brand names and logos remain trademarks of their respective owners and should
be used in accordance with the relevant brand guidelines.
