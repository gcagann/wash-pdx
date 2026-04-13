# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

A standalone WordPress theme (`wash-pdx/`) for a Portland-area pressure washing business. Drop the folder into `/wp-content/themes/` on any WordPress installation and activate. There is no build step — all PHP, CSS, and JS are served directly.

## Customizing Business Data

All business-specific content lives in two functions in `functions.php` — edit these first when setting up a real deployment:

- `washpdx_company()` — phone, email, address, Google Place ID, social URLs, license number, service areas
- `washpdx_services()` — the 6 service names, slugs, icons, and descriptions used everywhere (nav, home page, schema, service pages)

Adding a service area: append to `washpdx_company()['service_areas']`, then create a new WordPress page using the **Service Area Page** template.

## Architecture

### Data Flow

There are no database queries for site-wide data. `washpdx_company()` and `washpdx_services()` return plain PHP arrays, called directly in templates. This means no caching layer is needed for that data — but it also means updates require a code edit, not a WP admin change.

### Template Hierarchy

```
front-page.php          → Home page
templates/
  page-service.php      → Assigned to each service page (matched by slug to washpdx_services())
  page-service-area.php → Assigned to each city landing page (reads page title as city name)
  page-contact.php      → Quote request page
  page-about.php        → About page
single.php              → Individual blog/article posts
archive.php             → Blog post listing
page.php                → Generic fallback for unassigned pages
```

Templates are assigned in WP Admin → Pages → Edit → Page Attributes → Template. The "Service Page" template matches the page slug against `washpdx_services()` to pull the right content — **the WP page slug must match the `slug` field in `washpdx_services()`** (e.g. page slug `roof-cleaning` maps to the Roof Cleaning service entry).

### inc/ Files

| File | Responsibility |
|---|---|
| `cpt.php` | Registers `testimonial` and `lead` CPTs; adds admin columns and meta boxes |
| `schema.php` | Outputs all JSON-LD in `<head>` via `wp_head`; also provides `washpdx_breadcrumb()` HTML helper |
| `seo.php` | Custom title/description/OG/Twitter meta — **only active when Yoast and RankMath are absent** |
| `reviews.php` | `washpdx_get_reviews()` query helper; `washpdx_stars()` renderer; `washpdx_reviews_section()` full carousel block |
| `forms.php` | AJAX handlers (`wp_ajax_washpdx_quote` / `wp_ajax_nopriv_washpdx_quote`); `washpdx_quote_form($variant)` renderer |

### Quote Form Flow

1. JS (`assets/js/main.js` → `submitQuoteForm()`) posts to `admin-ajax.php` with action `washpdx_quote`
2. `inc/forms.php:washpdx_handle_quote_form()` validates, stores a `lead` CPT post, emails the business, and sends a customer auto-reply via `wp_mail()`
3. The nonce (`washpdx_form_nonce`) is passed to JS via `wp_localize_script` in `functions.php`

The form has two variants: `washpdx_quote_form('compact')` (hero sidebar — single service dropdown) and `washpdx_quote_form('default')` (full form with service checkboxes, address, message).

### SEO Schema

`inc/schema.php:washpdx_output_schema()` fires on `wp_head` and stacks multiple JSON-LD blocks per page:
- `LocalBusiness` + `PressureWashingService` — on every page
- `Service` — on service pages (matched by slug)
- `FAQPage` — on service pages when `_faqs` post meta is set (JSON array: `[{"q":"...","a":"..."}]`)
- `Article` — on single posts
- `BreadcrumbList` — on all non-home pages

### CSS Architecture

`assets/css/main.css` uses CSS custom properties defined in `:root` for the full design system. All colors, shadows, radii, and fonts reference these variables — change a palette by editing the `:root` block only. `utilities.css` adds single-purpose helper classes (`.text-blue`, `.checklist`, etc.).

No preprocessor. No build step.

### JS

Two vanilla JS files, no jQuery, no bundler:
- `main.js` — mobile nav, sticky header, FAQ accordion, form AJAX
- `reviews-slider.js` — auto-advancing carousel with touch/swipe and keyboard support

Both are enqueued with `true` (footer) in `functions.php`, so they never block rendering.

## WordPress Setup Checklist

After activating the theme on a fresh WP install:

1. **Settings → Permalinks** → set to "Post name" and save (flushes rewrite rules)
2. **Create pages** and assign templates (see Template Hierarchy above)
3. **Reading settings** → set Home page to the static "Home" page
4. **Appearance → Menus** → create a menu and assign to "Primary Navigation"
5. **Testimonials** → add reviews in WP Admin → Testimonials (star rating, source, date set via meta box)
6. **Post categories** → create article categories matching the suggested ones: How-To, Seasonal Tips, Commercial, FAQ

## Google Reviews Live Integration (Approach B)

By default reviews come from the `testimonial` CPT (Approach A). To switch to live Google Places data, add to `wp-config.php`:

```php
define( 'WASHPDX_GOOGLE_PLACES_KEY', 'your-api-key' );
define( 'WASHPDX_GOOGLE_PLACE_ID',   'your-place-id' );
```

Results are cached as a WP transient for 24 hours (`washpdx_google_reviews` key). See `inc/reviews.php:washpdx_fetch_google_reviews()`.

## Git Workflow

**Commit and push frequently** — after every meaningful unit of work, not just at the end of a session. This ensures no progress is ever lost and the GitHub history is always an accurate record of the project state.

Remote: `https://github.com/gcagann/wash-pdx`

### When to commit

- After creating or completing any new file or template
- After a meaningful CSS/JS change (new component, layout fix, etc.)
- After any business data update (phone, services, areas)
- After fixing a bug
- Before starting a risky or wide-reaching change (so there's a clean revert point)

### Commit message format

Use a short imperative subject line, optionally followed by a blank line and bullet details for larger changes:

```
Add FAQ accordion to service page template

- Store FAQs as _faqs post meta (JSON array)
- Render FAQPage JSON-LD schema when FAQs present
- JS toggle handled by initFaqAccordion() in main.js
```

### Commands

```bash
git add <specific-files>          # stage only what changed
git commit -m "Your message"      # clean, descriptive message
git push                          # push immediately after every commit
git log --oneline -10             # review recent history
git diff                          # review unstaged changes before committing
```
