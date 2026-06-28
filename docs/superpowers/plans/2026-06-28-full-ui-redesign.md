# Implementation Plan — Full UI Redesign

**Date:** 2026-06-28
**Status:** Ready to execute
**Design Spec:** `docs/superpowers/specs/2026-06-28-full-ui-redesign-design.md`

---

## Execution Strategy

Tasks grouped by dependency. Independent tasks marked for parallel execution.

---

### Track A: Main Layout (PREREQUISITE)

**Task 1: Rewrite `layouts/main.php`**
- Replace Bootstrap CDN with Tailwind CDN + Phosphor Icons
- Add design tokens as CSS custom properties
- Add Playfair Display font
- Implement white sidebar with Phosphor Icons
- Implement minimal topbar
- Implement flash message component
- **Blocks:** All other tasks (they extend this layout)

---

### Track B: Dashboard (depends on Track A)

**Task 2: Rewrite `dashboard/index.php`**
- 4-column stat card grid (neutral, no colored backgrounds)
- Recent barang minimal table
- Stok kritis compact list
- Uses: main layout, design tokens, Phosphor Icons

---

### Track C: Barang Pages (depends on Track A, can run parallel with Track B)

**Task 3: Rewrite `barang/index.php`**
- Minimal search input with Phosphor search icon
- Minimal table with stock text badges
- Delete confirmation modal
- Uses: main layout, design tokens, Phosphor Icons

**Task 4: Rewrite `barang/show.php`**
- 2-column layout (image + detail)
- Label-value pairs (not table)
- Stock indicator dot
- Uses: main layout, design tokens, Phosphor Icons

**Task 5: Rewrite `barang/_form.php`**
- 2-column form layout
- Styled inputs, selects, file upload
- Inline error display
- Uses: main layout, design tokens, Phosphor Icons

---

### Track D: Kategori Pages (depends on Track A, can run parallel with Tracks B+C)

**Task 6: Rewrite `kategori/index.php`**
- Minimal table (same pattern as barang index)
- Uses: main layout, design tokens, Phosphor Icons

**Task 7: Rewrite `kategori/_form.php`**
- Centered card form
- Uses: main layout, design tokens, Phosphor Icons

---

## Parallel Execution Map

```
Track A (Task 1) ─── prerequisite
    │
    ├── Track B (Task 2) ──────────┐
    │                               │
    ├── Track C (Tasks 3,4,5) ─────┤
    │                               │
    └── Track D (Tasks 6,7) ───────┘
                                    │
                            Final Verification
```

**Phase 1:** Task 1 (main layout) — must complete first
**Phase 2:** Tasks 2, 3, 4, 5, 6, 7 — all in parallel (independent views)
**Phase 3:** Final verification

---

## Dependencies

| Task | Depends On | Can Parallelize With |
|------|-----------|---------------------|
| Task 1 | None | None (prerequisite) |
| Task 2 | Task 1 | Tasks 3-7 |
| Task 3 | Task 1 | Tasks 2, 4-7 |
| Task 4 | Task 1 | Tasks 2, 3, 5-7 |
| Task 5 | Task 1 | Tasks 2-4, 6-7 |
| Task 6 | Task 1 | Tasks 2-5, 7 |
| Task 7 | Task 1 | Tasks 2-6 |

---

## Risk Assessment

- **Low risk:** All tasks are view-only rewrites (no controller/model changes)
- **No breaking changes:** Same URL structure, same variable names passed from controllers
- **Rollback:** Git revert if issues arise
- **Testing:** Visual verification via `php spark serve`
