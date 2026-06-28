# Task 4 Report: Layout Views (main.php + auth.php)

## Status: DONE

## What I Implemented

Created two layout view files for view inheritance:

1. **`app/Views/layouts/main.php`** — Fixed sidebar + topbar layout
   - Dark sidebar (250px, fixed) with brand, nav links (Dashboard, Barang, Kategori), user info, and logout
   - Active link highlighting via `uri_string()` checks
   - Topbar with page title and date
   - Flash message display (success/error) with dismissible alerts
   - Render sections: `title`, `content`, `scripts`
   - Bootstrap 5.3 CDN + Bootstrap Icons CDN
   - Bootstrap 5.3 JS bundle

2. **`app/Views/layouts/auth.php`** — Centered card layout for auth pages
   - Centered vertically and horizontally with `min-vh-100`
   - Max-width 400px container
   - Render section: `content`
   - Bootstrap 5.3 CDN + JS bundle

## Files Created

- `app/Views/layouts/main.php` (79 lines)
- `app/Views/layouts/auth.php` (18 lines)

## Commit

- `a8b7d2a` — `feat: add main and auth layout views with Bootstrap 5`

## Self-Review

- **Completeness:** Both layout files fully match the plan spec. All required sections (`title`, `content`, `scripts`) present in main.php; `content` section in auth.php.
- **Quality:** Clean HTML, proper Bootstrap 5 classes, Indonesian lang attribute, flash messages handled.
- **Discipline:** No overbuilding. Only created what was specified — two layout files.
