# Task 6 Report: BarangModel + BarangController

## Status: DONE

## What I Implemented

### BarangModel (`app/Models/BarangModel.php`)
- `beforeInsert()` hook auto-generates SKU in format `BRG-YYYYMMDD-NNNN`
- `generateKodeSKU()` queries last SKU for the day and increments
- `getStokKritis()` / `getStokKritisCount()` — items where stok <= stok_minimum
- `search($keyword)` — searches by nama_barang or kode_sku
- `getBarangCount()` — total barang count

### BarangController (`app/Controllers/BarangController.php`)
- Full CRUD: index, create, store, show, edit, update, delete
- File upload with validation (is_image, max 2MB)
- Image resize to 500x500px via CI4 Image service
- Old photo deletion on update/delete
- `search()` endpoint returns JSON

### Views (`app/Views/barang/`)
- `index.php` — Table with client-side search, stock badges (Habis/Kritis/Aman), action buttons
- `_form.php` — Shared create/edit form with file upload preview, SKU auto-generate display
- `show.php` — Detail view with photo, category name lookup, formatted prices

## Improvements Over Plan
- Show view fetches actual kategori name via `$this->kategoriModel->find()` instead of displaying raw `kategori_id`

## Files Changed
| File | Action |
|------|--------|
| `app/Models/BarangModel.php` | Created |
| `app/Controllers/BarangController.php` | Created |
| `app/Views/barang/index.php` | Created |
| `app/Views/barang/_form.php` | Created |
| `app/Views/barang/show.php` | Created |

## Verification
- All 5 PHP files pass `php -l` syntax check (no errors)
- Commit: `a5a7fa6` — "feat: add barang CRUD (model, controller, views, file upload)"

## Self-Review
- **Completeness:** All spec requirements met — model, controller, views, file upload, SKU generation
- **Quality:** Follows existing KategoriController patterns; clean naming; proper validation
- **Discipline:** No overbuilding; only implemented what was specified
- **Concerns:** Routes.php already has barang resource route from Task 3 — no changes needed
