# Testing Plan & Results

## 1. Automated CLI Tests (`tests/run_tests.php`)
Run locally using XAMPP's PHP CLI:
```bash
C:\xampp\php\php.exe tests/run_tests.php
```

**Observed result (PHP 8.1.25 CLI, 2026-12-01):**
- `php -l` across all 13 `.php` files: **No syntax errors detected**
- `php tests/run_tests.php`: **26 passed, 0 failed** (covers email normalization, visitor validation, XSS escaping, PNG MIME/dimension check, disguised non-image rejection, >5 MB rejection, upload error code handling, required Assignment 1 files, and SQL schema checks).

## 2. Manual End-to-End Test Plan (XAMPP + Browser)
Record actual execution date, browser, and observed outcomes when testing on Apache + MySQL.

| # | Test Case | Steps | Expected Result | Status |
|---|---|---|---|---|
| 1 | New visitor check-in | Open `visitor/register.php`, submit a new name & email | Row inserted into `visitors`, session created, redirects to `visitor/upload.php` | Pending browser run |
| 2 | Returning visitor lookup | Re-enter same email on `visitor/register.php` | Existing `visitor_id` reused, `last_seen_at` updated, welcome-back count shown | Pending browser run |
| 3 | Valid photo upload | Select 1–3 valid JPG/PNG/WEBP images (< 5 MB), check consent, submit | Files saved in `uploads/photos/` with random names; rows inserted with `consent_status=1` | Pending browser run |
| 4 | Missing consent block | Select valid photo, leave consent unchecked, submit | Blocked by browser/server validation; no file saved | Pending browser run |
| 5 | Disguised non-image upload | Rename a `.txt` or `.pdf` to `.jpg` and submit | Rejected by `finfo` + `getimagesize()` validation | Pending browser run |
| 6 | Oversized file (> 5 MB) | Select an image larger than 5 MB | Rejected client-side and server-side with clear message | Pending browser run |
| 7 | Slideshow playback | Open `slideshow/display.php` with uploaded photos | Plays each photo for 8 seconds with progress bar and `SHARED BY` label | Pending browser run |
| 8 | Live upload append | Keep `display.php` open, upload a new photo in another tab | New photo joins queue within 3 seconds without resetting active slide | Pending browser run |
| 9 | Returning visitor previous photos | Re-check-in with returning email and upload 1 more photo | Both earlier photos and new photo stay in slideshow rotation | Pending browser run |
| 10 | Concurrent visitors | Upload simultaneously from two different browsers/incognito sessions | Both visitors' photos save under separate `visitor_id`s without filename collisions | Pending browser run |
| 11 | Photo removal sync | Delete a photo in `visitor/my_photos.php` while `display.php` is open | File removed from disk, DB row marked `deleted`, slide pruned on next poll | Pending browser run |
