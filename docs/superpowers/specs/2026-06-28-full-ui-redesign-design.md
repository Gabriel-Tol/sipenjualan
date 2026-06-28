# Design Spec — Full UI Redesign (Premium Utilitarian Minimalism)

**Date:** 2026-06-28
**Status:** Approved (inherited from login page redesign)
**Scope:** 7 views — main layout, dashboard, barang (index/show/form), kategori (index/form)

---

## 1. Design Tokens (Reference)

All tokens inherited from login page redesign (`auth.php` layout):

```css
:root {
  /* Neutral Warm Palette */
  --bg-primary: #F7F6F3;        /* page background */
  --bg-card: #FFFFFF;            /* card surfaces */
  --bg-sidebar: #FFFFFF;         /* sidebar panel — NOT dark */
  --bg-subtle: #F3F2EE;         /* hover states, subtle bg */

  --text-primary: #111111;
  --text-secondary: #787774;
  --text-tertiary: #9C9A97;
  --text-inverse: #FFFFFF;

  --border-light: #EAEAEA;
  --border-medium: #D4D3D0;

  /* Accent — muted pastel only for status indicators */
  --accent-success: #2D6A4F;    /* stok aman */
  --accent-success-bg: #D8F3DC;
  --accent-warning: #BC6C25;    /* stok kritis */
  --accent-warning-bg: #FEFAE0;
  --accent-danger: #9B2226;     /* stok habis / delete */
  --accent-danger-bg: #FDE2E4;
  --accent-info: #457B9D;       /* links, info */
  --accent-info-bg: #A8DADC;

  /* Typography */
  --font-serif: 'Playfair Display', Georgia, serif;
  --font-sans: 'Helvetica Neue', -apple-system, 'SF Pro Display', Arial, sans-serif;

  /* Spacing */
  --space-xs: 0.25rem;
  --space-sm: 0.5rem;
  --space-md: 1rem;
  --space-lg: 1.5rem;
  --space-xl: 2rem;
  --space-2xl: 3rem;

  /* Radius */
  --radius-sm: 4px;
  --radius-md: 8px;
  --radius-lg: 12px;

  /* Shadows */
  --shadow-xs: 0 1px 2px rgba(0,0,0,0.04);
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  --shadow-md: 0 4px 6px rgba(0,0,0,0.05), 0 2px 4px rgba(0,0,0,0.03);

  /* Transitions */
  --transition-fast: 150ms ease;
  --transition-base: 250ms ease;
  --transition-slow: 400ms cubic-bezier(0.16, 1, 0.3, 1);
}
```

---

## 2. Main Layout (`layouts/main.php`)

### Current State
- Dark sidebar (#343a40) with Bootstrap Icons
- Bootstrap 5 CDN + Bootstrap Icons CDN
- Fixed sidebar + margin-left content area
- Topbar with title + date

### Target Design
- **White sidebar** with Phosphor Icons (same panel as auth layout — `--bg-sidebar: #FFFFFF`)
- Sidebar width: 240px (compact), fixed position
- Topbar: white, minimal, with page title + date + user avatar
- Content area: `--bg-primary` background with padding
- Flash messages: minimal alert style (not Bootstrap colored alerts)
- Remove all Bootstrap CSS/JS dependencies

### Sidebar Structure
```
┌──────────────────────────┐
│  ◆ Toko Sinar Laris      │  brand mark (◆ = Phosphor icon)
├──────────────────────────┤
│  ◎ Dashboard              │  active: left border accent
│  ◎ Barang                 │
│  ◎ Kategori               │
│  ─────────────────        │
│  ◎ Logout                 │  bottom-pinned
└──────────────────────────┘
```

- Active state: left 2px border `--text-primary`, background `--bg-subtle`
- Hover: background `--bg-subtle`
- Nav icons: Phosphor regular weight
- User section at bottom: avatar circle + name + logout link

### Implementation Notes
- Replace Bootstrap CDN with Tailwind CDN
- Replace Bootstrap Icons with Phosphor Icons CDN
- Use design tokens as CSS custom properties in `<style>` block
- No external CSS framework — Tailwind utility classes only
- Add `<link>` for Playfair Display font
- Flash messages: custom minimal banner (not Bootstrap alert)

---

## 3. Dashboard (`dashboard/index.php`)

### Current State
- 4 stat cards with Bootstrap colored backgrounds (bg-primary, bg-success, bg-danger, bg-warning)
- Recent barang table (Bootstrap table-striped)
- Stok kritis list

### Target Design
- **4 stat cards** in 4-column grid:
  - Total Barang: neutral icon, number + label
  - Stok Kritis: amber indicator dot
  - Transaksi Hari Ini: neutral icon
  - Total Kategori: neutral icon
- Cards: white bg, `--shadow-xs`, `--radius-lg`, no colored backgrounds
- Numbers: large Playfair Display or bold sans
- Labels: small `--text-secondary`
- **Recent Barang table**: minimal, no stripes, `--border-light` rows
- **Stok Kritis**: sidebar or card with compact list

### Stat Cards Layout
```
┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐
│   128    │  │    5     │  │    23   │  │    12   │
│  Barang  │  │ Kritis   │  │  Transaksi│ │ Kategori│
└─────────┘  └─────────┘  └─────────┘  └─────────┘
```

- Each card: icon (top-left, muted), number (large, bold), label (small, secondary)
- No colored backgrounds — keep neutral
- Kritis card: add small amber dot indicator next to number

### Recent Barang Table
- Header: `--text-secondary`, small caps or uppercase, `--font-sans`
- Rows: `--border-light` bottom border, hover `--bg-subtle`
- No striped rows
- Stock status: inline badge (not colored bg, use text color only)

---

## 4. Barang Index (`barang/index.php`)

### Current State
- Search input + "Tambah Barang" button
- Table with columns: #, SKU, Nama, Kategori, Harga, Stok, Aksi
- Delete confirmation via `onsubmit="return confirm(...)"`

### Target Design
- Page header: title + "Tambah Barang" button (right-aligned)
- Search input: minimal, Phosphor magnifying glass icon inside input
- Table: same minimal style as dashboard
- Stock badges: text color only (green/amber/red) — no background
- Edit icon: Phosphor pencil
- Delete: confirmation modal (not browser confirm) — minimal modal overlay
- Row hover: `--bg-subtle`

---

## 5. Barang Show (`barang/show.php`)

### Current State
- 2-column layout: image (col-md-4) + detail table (col-md-8)
- Card with header + table of fields
- Edit button (btn-warning) + Kembali button (btn-secondary)

### Target Design
- **2-column layout**: image panel (left, 35%) + detail panel (right, 65%)
- Image panel: white card, rounded image, placeholder icon if no photo
- Detail panel: white card, no header — use large serif title
- Fields displayed as label-value pairs (not table):
  ```
  SKU          BRG-20260628-0001
  Kategori     Sembako
  Harga Beli   Rp 15.000
  Harga Jual   Rp 18.500
  Stok         ● Aman (50)
  Stok Min.    10
  Satuan       kg
  ```
- Stok indicator: colored dot (green/amber/red) + text
- Action buttons: bottom of detail panel, minimal style
- Breadcrumb or back link at top

---

## 6. Barang Form (`barang/_form.php`)

### Current State
- Card with form fields in row/column Bootstrap grid
- SKU disabled input, Nama, Kategori select, Satuan select
- Harga Beli, Harga Jual, Stok in 3-column row
- Stok Minimum, Foto upload in 2-column row
- Submit + Batal buttons

### Target Design
- **Card**: white, `--radius-lg`, generous padding
- **Form layout**: 2-column grid (left: core info, right: pricing/stock)
  - Left column: SKU (disabled, subtle bg), Nama Barang, Kategori, Satuan
  - Right column: Harga Beli, Harga Jual, Stok, Stok Minimum, Foto
- **Input style**: 
  - Border: `--border-light`
  - Focus: `--text-primary` border, `--shadow-xs`
  - Label: small, `--text-secondary`, uppercase tracking
  - Disabled input: `--bg-subtle` bg, `--text-tertiary`
- **Select**: custom styled with Phosphor chevron icon
- **File upload**: styled drop zone with icon + text
- **Buttons**: Submit (primary, `--text-primary` bg), Batal (ghost/outline)
- Error display: inline below each field (not top alert)

---

## 7. Kategori Index (`kategori/index.php`)

### Current State
- "Tambah Kategori" button (right-aligned)
- Table: #, Nama Kategori, Deskripsi, Aksi

### Target Design
- Same minimal table style as barang index
- No search needed (small dataset)
- Add button: Phosphor plus icon
- Edit/Delete: icon-only actions

---

## 8. Kategori Form (`kategori/_form.php`)

### Current State
- Card with Nama Kategori input + Deskripsi textarea

### Target Design
- Clean card, centered max-width (max-w-lg)
- Nama Kategori input + Deskripsi textarea
- Submit + Batal buttons

---

## 9. Global Patterns

### Flash Messages
Replace Bootstrap alerts with minimal inline banners:
- Success: `--text-primary` text, subtle left border
- Error: `--accent-danger` text, subtle left border
- Auto-dismiss after 5s with fade-out

### Buttons
- **Primary**: bg `--text-primary`, text `--text-inverse`, `--radius-sm`, hover darken
- **Secondary/Ghost**: bg transparent, border `--border-medium`, text `--text-secondary`
- **Danger**: bg `--accent-danger`, text `--text-inverse`
- All buttons: `--radius-sm` (4px), padding `0.5rem 1rem`, font-size 0.875rem
- Icon buttons: 36px × 36px square, `--radius-sm`

### Tables
- No Bootstrap table classes
- Custom: full-width, `--border-light` bottom on rows
- Header: `--text-secondary`, font-size 0.75rem, uppercase, letter-spacing 0.05em
- Body: `--text-primary`, font-size 0.875rem
- Hover row: `--bg-subtle`

### Forms
- Labels: `--text-secondary`, 0.875rem, font-weight 500
- Inputs: 1px `--border-light` border, `--radius-sm`, padding 0.625rem 0.75rem
- Focus: 2px `--text-primary` border, outline none
- Disabled: `--bg-subtle` bg, `--text-tertiary` text
- Select: custom arrow icon overlay

### Cards
- White bg, `--shadow-xs` or `--shadow-sm`
- `--radius-lg` (12px)
- Padding: `--space-xl` (2rem) or `--space-lg` (1.5rem)
- No card headers — use inline titles

---

## 10. File Change List

| File | Action | Complexity |
|------|--------|------------|
| `app/Views/layouts/main.php` | Rewrite | High |
| `app/Views/dashboard/index.php` | Rewrite | Medium |
| `app/Views/barang/index.php` | Rewrite | Medium |
| `app/Views/barang/show.php` | Rewrite | Medium |
| `app/Views/barang/_form.php` | Rewrite | Medium |
| `app/Views/kategori/index.php` | Rewrite | Low |
| `app/Views/kategori/_form.php` | Rewrite | Low |

**Total:** 7 files to rewrite
