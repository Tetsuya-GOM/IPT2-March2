# Fix "Download PDF" Button Errors

## Tasks

- [x] Step 1: Run `composer require barryvdh/laravel-dompdf` to install the missing package
- [x] Step 2: Add `set_time_limit(120)` in `downloadReportPdf()` to prevent timeout
- [x] Step 3: Clear config and view cache (`php artisan config:clear && php artisan view:clear`)
