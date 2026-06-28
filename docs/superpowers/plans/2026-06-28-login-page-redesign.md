# Login Page Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign halaman login Toko Sinar Laris menggunakan Premium Utilitarian Minimalism protocol — split-screen layout, editorial typography, warm monochrome palette, dan micro-animations.

**Architecture:** Tailwind CDN + CSS custom properties untuk design tokens. Split-screen layout dengan panel branding di kiri (abstract + typography) dan form login di kanan (ultra-flat). Phosphor Icons untuk iconography. Micro-animations untuk fade-in, hover states, dan ambient motion.

**Tech Stack:** Tailwind CSS CDN, Google Fonts (Playfair Display), Phosphor Icons CDN, CSS custom properties, CSS animations.

## Global Constraints

- Tidak menggunakan Inter/Roboto/Open Sans untuk body text (menggunakan Helvetica Neue/SF Pro Display system fonts)
- Tidak menggunakan Bootstrap Icons (menggunakan Phosphor Icons)
- Tidak menggunakan heavy drop shadows, gradients (kecuali subtle ambient), atau rounded-full pada container besar
- Tidak menggunakan emojis dalam kode atau konten
- Warna body text: off-black `#111111`, bukan `#000000`
- Border: `1px solid #EAEAEA` untuk semua card/divider
- Border-radius: maks `12px` untuk card, `8px` untuk input, `6px` untuk button
- Hanya animate `transform` dan `opacity` untuk performance

---

## File Structure

| File | Action | Responsibility |
|------|--------|----------------|
| `app/Views/layouts/auth.php` | Modify | Tailwind CDN, design tokens, base styles, responsive layout |
| `app/Views/Auth/login.php` | Modify | Split-screen layout, form elements, error states |

---

### Task 1: Update Auth Layout with Tailwind CDN and Design Tokens

**Files:**
- Modify: `app/Views/layouts/auth.php`

**Interfaces:**
- Produces: Base HTML layout dengan Tailwind CDN, Google Fonts, Phosphor Icons, CSS custom properties untuk semua design tokens

- [ ] **Step 1: Read current auth layout**

```php
// Current file at app/Views/layouts/auth.php
// Contents: Basic HTML5 with Bootstrap 5.3.0 CDN, gray background, centered content
```

- [ ] **Step 2: Replace entire auth.php with new layout**

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Sinar Laris</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#FFFFFF',
                        surface: '#F7F6F3',
                        border: '#EAEAEA',
                        'text-primary': '#111111',
                        'text-secondary': '#787774',
                        'pale-red': { bg: '#FDEBEC', text: '#9F2F2D' },
                        'pale-green': { bg: '#EDF3EC', text: '#346538' },
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Instrument Serif', 'serif'],
                        sans: ['Helvetica Neue', 'SF Pro Display', 'Switzer', 'sans-serif'],
                        mono: ['SF Mono', 'JetBrains Mono', 'monospace'],
                    },
                    borderRadius: {
                        sm: '4px',
                        md: '8px',
                        lg: '12px',
                    },
                }
            }
        }
    </script>

    <!-- Google Fonts: Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Design Tokens & Base Styles -->
    <style>
        :root {
            --color-canvas: #FFFFFF;
            --color-surface: #F7F6F3;
            --color-border: #EAEAEA;
            --color-text-primary: #111111;
            --color-text-secondary: #787774;
            --color-pale-red-bg: #FDEBEC;
            --color-pale-red-text: #9F2F2D;
            --color-pale-green-bg: #EDF3EC;
            --color-pale-green-text: #346538;
            --font-serif: 'Playfair Display', 'Instrument Serif', serif;
            --font-sans: 'Helvetica Neue', 'SF Pro Display', 'Switzer', sans-serif;
            --font-mono: 'SF Mono', 'JetBrains Mono', monospace;
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-none: 0 0 0 transparent;
            --shadow-subtle: 0 2px 8px rgba(0,0,0,0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            color: var(--color-text-primary);
            background: var(--color-canvas);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Form Fade-in Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 600ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 100ms;
            opacity: 0;
        }

        /* Ambient Blob Animation */
        @keyframes drift {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            25% {
                transform: translate(30px, -20px) scale(1.05);
            }
            50% {
                transform: translate(-20px, 30px) scale(0.95);
            }
            75% {
                transform: translate(20px, 20px) scale(1.02);
            }
        }

        .ambient-blob {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .ambient-blob::before {
            content: '';
            position: absolute;
            top: 30%;
            left: 30%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0,0,0,0.03) 0%, transparent 70%);
            border-radius: 50%;
            animation: drift 25s ease-in-out infinite;
        }

        /* Input Transitions */
        .input-field {
            transition: border-color 200ms ease, box-shadow 200ms ease;
        }

        .input-field:hover {
            border-color: #CCCCCC;
        }

        .input-field:focus {
            border-color: var(--color-text-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.05);
        }

        /* Button Transitions */
        .btn-primary {
            transition: background-color 200ms ease, transform 150ms ease;
        }

        .btn-primary:hover {
            background-color: #333333;
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        /* Custom Checkbox */
        .custom-checkbox {
            appearance: none;
            width: 16px;
            height: 16px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            background: var(--color-canvas);
            cursor: pointer;
            transition: all 150ms ease;
        }

        .custom-checkbox:checked {
            background: var(--color-text-primary);
            border-color: var(--color-text-primary);
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 10px;
        }

        .custom-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .split-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?= $this->renderSection('content') ?>
</body>
</html>
```

- [ ] **Step 3: Verify layout file is updated**

Open `app/Views/layouts/auth.php` and confirm:
- Tailwind CDN script is present
- Google Fonts (Playfair Display) is loaded
- Phosphor Icons is loaded
- CSS custom properties are defined in `:root`
- Animations (`fadeInUp`, `drift`) are defined
- No Bootstrap references remain

- [ ] **Step 4: Commit**

```bash
git add app/Views/layouts/auth.php
git commit -m "feat: update auth layout with Tailwind CDN and design tokens"
```

---

### Task 2: Redesign Login Form with Split-Screen Layout

**Files:**
- Modify: `app/Views/Auth/login.php`

**Interfaces:**
- Consumes: Layout from `app/Views/layouts/auth.php` (Tailwind CDN, design tokens, animations)
- Produces: Split-screen login page dengan left panel (branding) dan right panel (form)

- [ ] **Step 1: Read current login form**

```php
// Current file at app/Views/Auth/login.php
// Contents: Bootstrap card with shop icon, username/password fields, remember me, login button
```

- [ ] **Step 2: Replace entire login.php with new design**

```php
<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="flex min-h-screen split-layout">

    <!-- Left Panel: Branding -->
    <div class="hidden md:flex md:w-1/2 bg-surface relative overflow-hidden items-center justify-center">
        <!-- Ambient Blob -->
        <div class="ambient-blob"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-8">
            <!-- Icon -->
            <div class="mb-6">
                <i class="ph-bold ph-store text-text-primary text-4xl"></i>
            </div>

            <!-- Brand Name -->
            <h1 class="font-serif text-5xl lg:text-6xl font-bold text-text-primary tracking-tight leading-none mb-4">
                Toko Sinar Laris
            </h1>

            <!-- Separator -->
            <div class="w-12 h-0.5 bg-border mx-auto my-6"></div>

            <!-- Tagline -->
            <p class="font-sans text-base text-text-secondary">
                Sistem Informasi Penjualan & Stok
            </p>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center px-6 py-12 md:px-12 lg:px-16">
        <div class="w-full max-w-sm">

            <!-- Mobile Header (visible only on mobile) -->
            <div class="md:hidden text-center mb-10">
                <div class="mb-4">
                    <i class="ph-bold ph-store text-text-primary text-3xl"></i>
                </div>
                <h1 class="font-serif text-3xl font-bold text-text-primary tracking-tight leading-none mb-2">
                    Toko Sinar Laris
                </h1>
                <div class="w-10 h-0.5 bg-border mx-auto my-4"></div>
                <p class="font-sans text-sm text-text-secondary">
                    Sistem Informasi Penjualan & Stok
                </p>
            </div>

            <!-- Form Container -->
            <div class="animate-fade-in-up">

                <!-- Form Title -->
                <h2 class="font-sans text-xl font-medium text-text-primary mb-2">Masuk ke akun Anda</h2>
                <p class="font-sans text-sm text-text-secondary mb-8">Masukkan kredensial Anda untuk melanjutkan</p>

                <!-- Error Messages -->
                <?php if (session('error') !== null) : ?>
                    <div class="border-l-3 border-pale-red-text bg-pale-red-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <p class="text-sm text-pale-red-text"><?= esc(session('error')) ?></p>
                    </div>
                <?php elseif (session('errors') !== null) : ?>
                    <div class="border-l-3 border-pale-red-text bg-pale-red-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <?php if (is_array(session('errors'))) : ?>
                            <?php foreach (session('errors') as $error) : ?>
                                <p class="text-sm text-pale-red-text"><?= esc($error) ?></p>
                            <?php endforeach ?>
                        <?php else : ?>
                            <p class="text-sm text-pale-red-text"><?= esc(session('errors')) ?></p>
                        <?php endif ?>
                    </div>
                <?php endif; ?>

                <!-- Success Message -->
                <?php if (session('message') !== null) : ?>
                    <div class="border-l-3 border-pale-green-text bg-pale-green-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <p class="text-sm text-pale-green-text"><?= esc(session('message')) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form action="<?= url_to('login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Username Field -->
                    <div class="mb-5">
                        <label for="username" class="block text-sm font-medium text-text-primary mb-2">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?= old('username') ?>"
                            required
                            autofocus
                            placeholder="Masukkan username"
                            class="input-field w-full h-12 px-4 text-base text-text-primary bg-white border border-border rounded-md placeholder-text-secondary"
                        >
                    </div>

                    <!-- Password Field -->
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-medium text-text-primary mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan password"
                            class="input-field w-full h-12 px-4 text-base text-text-primary bg-white border border-border rounded-md placeholder-text-secondary"
                        >
                    </div>

                    <!-- Remember Me -->
                    <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                        <div class="flex items-center mb-8">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                class="custom-checkbox mr-2"
                                <?php if (old('remember')): ?> checked<?php endif ?>
                            >
                            <label for="remember" class="text-sm text-text-secondary cursor-pointer">
                                Ingat saya
                            </label>
                        </div>
                    <?php endif; ?>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="btn-primary w-full h-12 bg-text-primary text-white font-medium rounded-md flex items-center justify-center gap-2"
                    >
                        Masuk
                        <i class="ph-bold ph-arrow-right text-base"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
```

- [ ] **Step 3: Verify login form is updated**

Open browser and navigate to `/login`. Confirm:
- Split-screen layout visible on desktop (left panel with branding, right panel with form)
- Mobile view shows compact header above form
- Playfair Display font is used for brand name
- Phosphor icons are displayed
- Form fields have proper styling (48px height, 8px border-radius)
- Button is black with white text
- No Bootstrap elements visible
- Error/success message styling uses pale red/green colors

- [ ] **Step 4: Test login functionality**

1. Navigate to `/login`
2. Try logging in with empty fields — should show error
3. Try logging in with wrong credentials — should show error in pale red styling
4. Try logging in with correct credentials (`admin` / `admin123`) — should redirect to dashboard

- [ ] **Step 5: Test responsive design**

1. Resize browser to mobile width (< 768px)
2. Confirm left panel collapses to compact header
3. Confirm form is full-width and properly padded
4. Confirm all elements are readable and interactive

- [ ] **Step 6: Commit**

```bash
git add app/Views/Auth/login.php
git commit -m "feat: redesign login form with split-screen layout and editorial styling"
```

---

### Task 3: Verify and Test Complete Implementation

**Files:**
- Review: `app/Views/layouts/auth.php`
- Review: `app/Views/Auth/login.php`

**Interfaces:**
- Consumes: Updated layout and login form from Tasks 1 and 2
- Produces: Verified working login page per spec

- [ ] **Step 1: Run dev server**

```bash
php spark serve
```

Navigate to `http://localhost:8080/login`

- [ ] **Step 2: Verify all spec requirements**

Check each item from the design spec:

- [ ] Split-screen layout (50/50 on desktop)
- [ ] Left panel: warm bone background (#F7F6F3)
- [ ] Left panel: Playfair Display brand name, 3.5rem
- [ ] Left panel: separator line (48px, 2px, #EAEAEA)
- [ ] Left panel: tagline in Helvetica Neue
- [ ] Right panel: white background
- [ ] Right panel: max-width 380px, centered
- [ ] Input fields: 48px height, 8px border-radius
- [ ] Input fields: focus state with border #111111
- [ ] Button: black background, white text, 6px border-radius
- [ ] Button: hover state (#333333)
- [ ] Button: active state (scale 0.98)
- [ ] Error messages: pale red styling
- [ ] Success messages: pale green styling
- [ ] Form fade-in animation on load
- [ ] Ambient blob animation on left panel
- [ ] Responsive design (mobile header)
- [ ] No Bootstrap elements
- [ ] No emojis in code
- [ ] Phosphor icons displayed

- [ ] **Step 3: Test login flow**

1. Empty form submission → error message appears
2. Wrong credentials → error message appears
3. Correct credentials → redirect to dashboard
4. Remember me checkbox works

- [ ] **Step 4: Final commit**

```bash
git add -A
git commit -m "feat: complete login page redesign with premium utilitarian minimalism"
```

---

## Summary

| Task | Description | Estimated Time |
|------|-------------|----------------|
| 1 | Update auth layout with Tailwind CDN and design tokens | 10 minutes |
| 2 | Redesign login form with split-screen layout | 20 minutes |
| 3 | Verify and test complete implementation | 10 minutes |

**Total estimated time:** 40 minutes

## Success Criteria

1. Login page displays split-screen layout on desktop
2. Left panel shows branding with Playfair Display typography
3. Right panel shows login form with ultra-flat styling
4. All hover states and animations work correctly
5. Responsive design works on mobile
6. Login functionality works with username/password
7. Error/success messages display with proper styling
8. No Bootstrap elements remain
9. All spec requirements are met
