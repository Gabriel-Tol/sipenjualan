# Login Page Redesign — Premium Utilitarian Minimalism

## Overview

Redesign halaman login Toko Sinar Laris menggunakan protocol Premium Utilitarian Minimalism. Layout split-screen dengan panel branding di kiri dan form login di kanan, menggunakan Tailwind CDN + CSS design tokens.

## Decisions

- **CSS Approach:** Tailwind CDN + CSS custom properties (Approach B)
- **Layout:** Split-screen 50/50
- **Left Panel:** Abstract background + typography (Playfair Display)
- **Icons:** Phosphor Icons (Bold/Fill)
- **Animations:** Full micro-animations (fade-in, hover states, ambient motion)

## Design Tokens (CSS Custom Properties)

```css
:root {
  /* Colors */
  --color-canvas: #FFFFFF;
  --color-surface: #F7F6F3;
  --color-border: #EAEAEA;
  --color-text-primary: #111111;
  --color-text-secondary: #787774;

  /* Pastels */
  --color-pale-red-bg: #FDEBEC;
  --color-pale-red-text: #9F2F2D;
  --color-pale-green-bg: #EDF3EC;
  --color-pale-green-text: #346538;
  --color-pale-blue-bg: #E1F3FE;
  --color-pale-blue-text: #1F6C9F;
  --color-pale-yellow-bg: #FBF3DB;
  --color-pale-yellow-text: #956400;

  /* Typography */
  --font-serif: 'Playfair Display', 'Instrument Serif', serif;
  --font-sans: 'Helvetica Neue', 'SF Pro Display', 'Switzer', sans-serif;
  --font-mono: 'SF Mono', 'JetBrains Mono', monospace;

  /* Spacing */
  --radius-sm: 4px;
  --radius-md: 8px;
  --radius-lg: 12px;

  /* Shadows */
  --shadow-none: 0 0 0 transparent;
  --shadow-subtle: 0 2px 8px rgba(0,0,0,0.04);
}
```

## Layout Structure

### Split-Screen Layout

- **Desktop (> 768px):** Two panels side-by-side, each 50% width, full viewport height
- **Tablet (480px - 768px):** Left panel becomes compact header (200px), form below
- **Mobile (< 480px):** Left panel becomes full-width header (150px), form below

### Left Panel (Branding)

- **Background:** `#F7F6F3` with subtle radial gradient
- **Ambient motion:** Slow-moving radial blob, `opacity: 0.03`, `animation: 25s`
- **Content:**
  - Phosphor icon `icon-store` (32px, `#111111`, stroke-width 1.5px)
  - Brand name: "Toko Sinar Laris" — Playfair Display, 3.5rem (desktop) / 2rem (mobile), `#111111`, tracking `-0.03em`, line-height `1.1`, weight `700`
  - Separator: `width: 48px`, `height: 2px`, background `#EAEAEA`, margin `24px 0`
  - Tagline: "Sistem Informasi Penjualan & Stok" — Helvetica Neue, 1rem (desktop) / 0.875rem (mobile), `#787774`, weight `400`

### Right Panel (Login Form)

- **Background:** `#FFFFFF`
- **Content:** Max-width `380px`, centered vertically and horizontally
- **Spacing:** `40px` padding, `24px` between form fields
- **No card wrapper** — ultra-flat, form directly on white background

## Form Elements

### Input Fields (Username & Password)

- **Label:** `0.875rem`, weight `500`, color `#111111`, margin-bottom `8px`
- **Input height:** `48px`
- **Border:** `1px solid #EAEAEA`, `border-radius: 8px`
- **Padding:** `0 16px`
- **Font:** `1rem`, color `#111111`, placeholder `#787774`
- **Focus:** border `#111111`, outline none, transition `200ms`
- **Hover:** border `#CCCCCC`
- **Background:** `#FFFFFF`

### Remember Me Checkbox

- Custom styled checkbox (not browser default)
- Label: `0.875rem`, color `#787774`
- Margin-top: `8px`

### Login Button

- Full width, height `48px`
- Background: `#111111`, text: `#FFFFFF`, weight `500`
- Border-radius: `6px`, no shadow
- Hover: background `#333333`
- Active: `transform: scale(0.98)`, transition `150ms`
- Icon: Phosphor `icon-arrow-right` (16px) + text "Masuk"

### Error State

- Border-left: `3px solid #9F2F2D`
- Background: `#FDEBEC`
- Text: `#9F2F2D`, font-size `0.875rem`
- No alert box — inline error styling

### Success Message

- Border-left: `3px solid #346538`
- Background: `#EDF3EC`
- Text: `#346538`

## Micro-Animations

### Form Fade-in (Page Load)

- Form container: `opacity: 0` → `1`, `translateY(12px)` → `0`
- Duration: `600ms`, easing: `cubic-bezier(0.16, 1, 0.3, 1)`
- Delay: `100ms` after page load
- Only `transform` and `opacity` animated

### Hover States

- Input fields: border color transition `200ms` (`#EAEAEA` → `#111111`)
- Button: background transition `200ms` (`#111111` → `#333333`)
- Button active: `transform: scale(0.98)`, duration `150ms`

### Left Panel Ambient Motion

- Subtle radial gradient blob: `position: fixed`, `pointer-events: none`
- Animation: slow drift, `25s` duration, `ease-in-out`, infinite
- Opacity: `0.03` — almost invisible, adds depth only

### Performance

- Animate only `transform` and `opacity`
- `will-change: transform` only on actively animating elements
- No layout-triggering properties (`top`, `left`, `width`, `height`)

## Responsive Behavior

### Desktop (> 768px)

- Full split-screen, 50/50 panels
- Brand typography: 3.5rem
- Tagline: 1rem
- Form padding: 40px

### Tablet (480px - 768px)

- Left panel: compact header, 200px height
- Brand typography: 2.5rem
- Form below, full-width
- Form padding: 32px

### Mobile (< 480px)

- Left panel: full-width header, 150px height
- Brand typography: 2rem
- Form below, full-width
- Form padding: 24px

## Typography Loading

- Google Fonts: `Playfair Display` (serif) — sans-serif uses system fonts (Helvetica Neue, SF Pro Display)
- `<link rel="preconnect" href="https://fonts.googleapis.com">`
- Fallback fonts in CSS variables

## Accessibility

- Focus states clearly visible (border `#111111`)
- Color contrast ratio meets WCAG AA
- `aria-label` on icon buttons
- `required` attribute on required fields
- Semantic HTML (`<form>`, `<label>`, `<fieldset>`)

## File Structure

- `app/Views/layouts/auth.php` — Updated layout with Tailwind CDN + design tokens
- `app/Views/Auth/login.php` — Updated form per design spec
- No additional CSS/JS files in `public/assets/` — all inline

## Banned Elements (per Protocol)

- No Inter/Roboto/Open Sans for body text (using Helvetica Neue/SF Pro Display system fonts)
- No Lucide/Feather/Heroicons (using Phosphor Icons)
- No heavy drop shadows
- No bright colored backgrounds
- No gradients (except subtle ambient radial)
- No `rounded-full` on large containers
- No emojis
- No placeholder text (Lorem Ipsum)
- No AI copywriting cliches
