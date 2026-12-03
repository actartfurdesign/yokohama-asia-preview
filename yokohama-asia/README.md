# Yokohama Asia — WordPress Theme

Custom theme homepage inspired by [yokohama.eu](https://www.yokohama.eu/), built for the Yokohama Asia scope (Home first).

## Install

1. Copy the `yokohama-asia` folder into `wp-content/themes/`.
2. In **Appearance → Themes**, activate **Yokohama Asia**.
3. **Settings → Reading** → set homepage to a static page (or keep latest posts; `front-page.php` still loads when Front page displays is set to a static front page — create a page named Home and assign it).

For LocalWP / Laragon:

```text
wp-content/themes/yokohama-asia/
```

## Homepage sections

- Header: logo, nav, Dealers Map, Tyre Search, language panel
- Hero auto-slide + red “Find tyres for your vehicle” bar
- Seasons cards
- Tyre families (ADVAN / GEOLANDAR / BLUEARTH)
- Featured products
- Latest news (WP posts, with demo fallback)
- Dealer CTA
- Footer

## Tyre Search panel

Opens as a right-hand off-canvas panel:

- **BY CAR** — filterable brand list (demo data)
- **BY SIZE** — width / ratio / diameter form

## Language selector

EU-style dark panel with flags. Demo markets:

`en`, `th`, `my`, `id`, `vn`, `sg`

Edit the list in `functions.php` → `yokohama_asia_languages()`.

## Next steps

- Wire Polylang / WPML
- Replace Unsplash images with brand assets
- CPT for products / dealers
- Real fitment + search results pages

## Requirements

- WordPress 6.0+
- PHP 8.0+
