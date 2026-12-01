# Architecture

## Stack Choice & Rationale
- **PHP 8.1+ (PDO + Sessions):** Runs natively on XAMPP/Apache with zero build step, strong file inspection (`finfo`, `getimagesize`), built-in session management, and prepared statements via PDO to prevent SQL injection.
- **MySQL 8+ / MariaDB (InnoDB):** Provides relational integrity between `visitors` and `photos`, `UNIQUE` email constraints for returning-visitor lookup, and transactional batch inserts.
- **Apache + `.htaccess`:** Serves PHP and static assets while blocking directory listings and disallowing script execution inside `uploads/photos/`.
- **HTML5 / CSS3 / Vanilla JavaScript (Fetch API):** Keeps the Smart TV display lightweight with no external JS framework overhead, enabling reliable long-running unattended playback.

## System Flow Diagram
```mermaid
flowchart TD
  V[Visitor Browser] -->|1. Name & Email| R[visitor/register.php]
  R -->|2. Lookup/Upsert| DB[(MySQL: visitors & photos)]
  R -->|3. Store visitor_id| S[PHP Session]
  S --> U[visitor/upload.php]
  U -->|4. Consent + File Validation| VAL{Valid JPG/PNG/WEBP <= 5MB?}
  VAL -->|No| ERR[Reject & Cleanup Temp Files]
  VAL -->|Yes| DISK[uploads/photos/<random>.ext]
  VAL -->|Yes| DB
  TV[Smart TV / Display Browser] --> DISP[slideshow/display.php]
  DISP -->|5. Poll every 3s| API[api/get_photos.php]
  API -->|6. Approved & Consented JSON| DB
  API -->|7. Append New / Prune Deleted| DISP
```

## Data Model
```mermaid
erDiagram
  VISITORS ||--o{ PHOTOS : uploads
  VISITORS {
    BIGINT id PK
    VARCHAR full_name
    VARCHAR email UK
    TIMESTAMP created_at
    TIMESTAMP last_seen_at
  }
  PHOTOS {
    BIGINT id PK
    BIGINT visitor_id FK
    VARCHAR filename UK
    VARCHAR original_name
    TINYINT consent_status
    ENUM display_status
    TIMESTAMP created_at
  }
```

### Tables
- **`visitors`**: One row per unique normalized email (`email VARCHAR(190) UNIQUE`). Tracks `full_name`, `created_at`, and `last_seen_at`.
- **`photos`**: References `visitors(id)` with `ON DELETE CASCADE`. Stores randomized disk `filename`, `original_name`, explicit `consent_status` (`0` or `1`), and `display_status` (`approved`, `hidden`, `deleted`). Composite index `idx_photos_display (display_status, consent_status, created_at)` optimizes slideshow polling queries.

## Concurrency & Security Controls
- **Concurrent Uploads:** Isolated PHP sessions per browser, cryptographically random filenames (`bin2hex(random_bytes(16))`), and InnoDB transactions ensure simultaneous visitors cannot overwrite files or mix photo ownership.
- **CSRF Protection:** All state-changing POST forms (`register.php`, `upload.php`, `my_photos.php`) validate a session-bound `csrf_token` via `hash_equals()`.
- **Upload Hardening:** `uploads/photos/.htaccess` blocks PHP execution, and `api/get_photos.php` never returns visitor emails.
