# Task 8: Custom Shield Login View - Report

## What Was Implemented

Created a custom Bootstrap 5 login view for CodeIgniter Shield authentication.

### Changes Made

1. **Created `app/Views/Auth/login.php`** — Custom login view extending `layouts/auth` with:
   - Centered card layout with shadow
   - Store branding (icon + name "Toko Sinar Laris")
   - Email/username input field
   - Password input field
   - "Ingat saya" (Remember me) checkbox
   - Full-width "Masuk" (Login) button
   - Error/success message display
   - Form action pointing to Shield's `login` route

2. **Modified `app/Config/Auth.php`** — Updated login view path from:
   ```php
   'login' => '\CodeIgniter\Shield\Views\login',
   ```
   To:
   ```php
   'login' => 'Auth/login',
   ```

## What Was Tested

- PHP syntax check passed on both files (no errors)
- Login view extends the custom `layouts/auth` layout
- Form uses correct Shield route (`url_to('login')`)
- Error handling matches Shield's session-based error patterns
- Remember-me checkbox respects Shield's session config

## Files Changed

- `app/Views/Auth/login.php` (created)
- `app/Config/Auth.php` (modified)

## Self-Review Findings

- ✅ View correctly extends `layouts/auth` layout
- ✅ Form action uses `url_to('login')` (Shield's named route)
- ✅ Error handling follows Shield's pattern (`session('error')`, `session('errors')`)
- ✅ Remember-me checkbox respects `setting('Auth.sessionConfig')['allowRemembering']`
- ✅ Bootstrap 5 classes used throughout
- ✅ No comments added (per project convention)
- ✅ No overbuilding — only what was requested

## Issues or Concerns

None. Implementation is complete and follows the plan's specification.

## Commit

- SHA: `bb7f1cd`
- Message: `feat: customize shield login view with Bootstrap 5`
