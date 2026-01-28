# Spenden — Development Instructions

Quick setup for local development and generating PDFs.

1) Install dependencies (recommended inside your Nextcloud dev environment):

```bash
composer require dompdf/dompdf --dev
```

2) Enable the app and run migrations:

```bash
occ app:enable spenden
occ migrations:execute --all
```

3) PDF generation:
- If `dompdf/dompdf` is installed the app will use it to generate PDFs.
- Otherwise the app writes a temporary HTML file as a fallback (see `PdfService`).

4) Basic checks:

```bash
php -l spenden/lib/Service/PdfService.php
php -l spenden/lib/Controller/DonationController.php
```

5) Notes:
- For production, integrate a proper file storage for PDFs (Nextcloud File API) and persist `pdf_file_id` in `spenden_receipt`.
- Run full static analysis with phpstan/psalm in your environment to validate types.
