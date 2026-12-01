# Assumptions & Design Decisions

Every requirement gap in Assignment 1 was resolved explicitly as documented below.

1. **Returning Visitor Identification (`email` as unique identifier):**
   - *Gap:* The prompt requires recognizing returning visitors without specifying login credentials, OTPs, or QR badges.
   - *Choice:* Normalized lowercase `email` (`VARCHAR(190) UNIQUE`) serves as the visitor identifier. Returning visitors who enter the same email reuse their existing `visitor_id`, update `last_seen_at`, and optionally refresh their display name.
   - *Trade-off:* Frictionless check-in for event kiosks without password fatigue, though email ownership is not cryptographically verified in this starter build.

2. **Slideshow Duration (8 seconds per slide):**
   - *Gap:* The prompt asks for photos to play for a "specific duration" without prescribing a value.
   - *Choice:* `8000 ms` (8 seconds) per photo with a live bottom progress bar. Long enough for guests to read the photographer attribution and admire details, short enough to keep group queues moving.

3. **Live Update Cadence (3-second Fetch polling):**
   - *Gap:* "As soon as an upload completes" could be implemented via WebSockets, SSE, or polling.
   - *Choice:* Polling `api/get_photos.php` every `3000 ms` via Fetch API. Works natively on standard Apache/PHP XAMPP stacks without requiring a persistent WebSocket daemon. Newly discovered photos append to the queue without resetting the currently displayed slide; deleted photos are pruned on the next poll.

4. **Privacy & Explicit Consent:**
   - *Gap:* Photos of people are displayed publicly on a shared screen.
   - *Choice:* Uploads are rejected both client-side and server-side unless the consent checkbox is checked (`consent_status = 1`). The checkbox explicitly requires confirmation that the visitor has permission from everyone pictured. Visitors' email addresses are never exposed in `api/get_photos.php` or on `slideshow/display.php`—only the visitor's chosen display name is shown.

5. **Self-Service Deletion & Moderation Model:**
   - *Gap:* Handling consent withdrawal or accidental uploads.
   - *Choice:* Uploaded consented photos are marked `approved` immediately for live event responsiveness, and visitors can remove any of their own photos via `visitor/my_photos.php` (soft-marked `deleted` in MySQL and unlinked from disk). A production public deployment should add an organizer moderation queue (`pending` -> `approved`).

6. **File Validation & Upload Limits:**
   - *Gap:* Specific formats, max sizes, and batch caps were left open.
   - *Choice:* Accepts JPG/JPEG, PNG, and WEBP only; enforces a 5 MB per-file cap, 10 photos per upload batch, and 40 megapixel maximum resolution (`width * height <= 40,000,000`) to prevent memory exhaustion. Validation uses `finfo(FILEINFO_MIME_TYPE)` and `getimagesize()`, never trusting browser-supplied extensions or `$_FILES['type']`.

7. **Concurrent Uploads from Multiple Visitors:**
   - *Gap:* Behavior when multiple guests upload simultaneously.
   - *Choice:* Each visitor gets an isolated PHP session, uploaded files are renamed using `bin2hex(random_bytes(16))` (eliminating filename collisions), and database inserts execute inside an InnoDB transaction (`$pdo->beginTransaction()` / `commit()`) with automatic file cleanup if any validation or DB error occurs.

8. **Playback Order & Persistence:**
   - *Gap:* Ordering of past vs. new photos for returning visitors.
   - *Choice:* Photos play in chronological upload order (`ORDER BY created_at ASC, id ASC`) in a continuous loop, ensuring queue indices remain stable as new uploads append to the tail and earlier photos from returning visitors stay in rotation.

9. **Upload Directory Hardening:**
   - *Choice:* `uploads/photos/.htaccess` denies execution of `.php`, `.phtml`, and `.phar` files and disables directory indexing (`Options -Indexes`).
