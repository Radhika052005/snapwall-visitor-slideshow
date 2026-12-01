# AI Log

This log documents key prompts, design decisions, and issues caught and fixed during development.

## Key Prompts & Interactions

| # | Prompt / Interaction | Outcome | Review & Verification |
|---|---|---|---|
| 1 | *"Analyze the Assignment 1 PDF requirements (returning visitors, privacy/consent, file validation, concurrency, smart TV display) and map out a clean PHP + MySQL architecture."* | Established two-table MySQL schema (`visitors`, `photos`), session-backed visitor flow, and separate TV display polling `api/get_photos.php`. | Verified foreign-key relationship (`ON DELETE CASCADE`) and composite index `(display_status, consent_status, created_at)`. |
| 2 | *"Create shared helper functions in `includes/functions.php` for CSRF validation, email normalization, visitor input validation, and `finfo` + `getimagesize` image checks."* | Extracted `validate_visitor_input()` and `validate_image_file()` into reusable, testable functions. | Tested valid, oversized, non-image, and invalid-email inputs with automated CLI tests in `tests/run_tests.php`. |
| 3 | *"Design a fresh editorial terracotta & slate visitor portal (`assets/css/style.css`) and a dark exhibition Smart TV display (`assets/css/slideshow.css`) distinct from the starter demo."* | Built responsive visitor check-in, drag-and-drop preview grid, personal gallery, and cinema-style TV display with fullscreen button and slide progress bar. | Checked responsive breakpoints (`820px`, `640px`, `520px`) and reduced-motion media query support. |
| 4 | *"Implement `visitor/register.php` and `visitor/upload.php` with returning-visitor photo counts, consent gating, random filenames, and transactional inserts with rollback cleanup."* | Returning visitors see their active photo count on check-in and upload pages; failed batches unlink temporary saved files. | Reviewed SQL queries for prepared statements and XSS escaping via `h()`. |
| 5 | *"Implement `assets/js/slideshow.js` to sync with `api/get_photos.php` every 3 seconds and rotate slides every 8 seconds without resetting the active slide."* | Added queue diffing so newly uploaded photos append smoothly and removed photos are pruned live. | Caught and fixed multiple timing/DOM bugs described in the mistake log below. |
| 6 | *"Write an automated PHP CLI test runner (`tests/run_tests.php`) and `TESTING.md` manual test checklist."* | Built automated checks covering PHP syntax, helpers, validation rules, SQL schema, and API structure. | Executed via `C:\xampp\php\php.exe tests/run_tests.php` and verified all assertions passed. |

## AI Mistakes Caught & Fixed

### Mistake 1: Slideshow Timing & Queue Desync in Reference Implementation
- **What went wrong:** The initial slideshow script pattern polled every `2000 ms` and switched slides every `4500 ms` instead of the documented `3000 ms` poll and `8000 ms` slide duration. In addition, it never removed `.empty-state` cleanly when the first photo arrived, and never removed slides from the DOM when a visitor deleted a photo in `my_photos.php` (it only added new IDs).
- **How it was noticed:** Side-by-side code review of `slideshow.js` against `README.md`, `ASSUMPTIONS.md`, and `my_photos.php`.
- **How it was fixed:** Standardized `SLIDE_DURATION_MS = 8000` and `POLL_INTERVAL_MS = 3000` in `assets/js/slideshow.js` (matching `api/get_photos.php` metadata), added `ensureEmptyState()` to toggle the empty placeholder accurately, and added `syncWithServer()` + `removeSlideById()` to remove deleted photos and adjust `activeIndex` safely.

### Mistake 2: Broken Navigation Anchor & PHP Version Mismatch
- **What went wrong:** The initial header navigation pointed to `index.php#how`, while the steps section in `index.php` had no `id` attribute (so clicking "How it works" did not scroll to the section). Also, documentation initially claimed PHP 8.2+ when the local XAMPP environment runs PHP 8.1.25.
- **How it was noticed:** Inspecting `includes/header.php` vs `index.php` and running `php -v` in the local environment (`PHP 8.1.25`).
- **How it was fixed:** Added `id="how-it-works"` to the steps `<section>` in `index.php`, updated `includes/header.php` to link to `index.php#how-it-works`, and ensured all PHP code and `README.md` target PHP 8.1+.
