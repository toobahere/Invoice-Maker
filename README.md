# Invoice Generator (PHP + HTML/CSS + JS)

A lightweight, file-based invoice tool tailored for freelancers and small teams. No database required.

## Features
- Create invoices with multiple items
- Tax and discount (flat or %) support
- Live preview
- Client-side PDF download (html2canvas + jsPDF)
- Save to `/data/invoices.json`
- History list (view & delete)
- Email invoice (via PHP `mail()`), includes a link to online view

## Files
- `index.php` – main form + live preview + PDF button
- `save_invoice.php` – saves invoice to JSON and redirects to `view_invoice.php`
- `history.php` – list of saved invoices
- `view_invoice.php` – print-and-PDF-friendly invoice page
- `remove_invoice.php` – delete an invoice entry
- `email_invoice.php` – email form (uses `mail()`)
- `assets/style.css`, `assets/app.js`

## Setup
1. Copy the folder to your PHP server (XAMPP/Laragon/host).
2. Ensure the server user can write to `/data`:
   - On Linux/Mac: `chmod -R 777 data` (for dev) or adjust to your web user.
3. Open `index.php` in the browser to create invoices.

## Upgrades (next steps)
- Add authentication (PHP sessions + password hashing)
- Multi-currency templates
- Multiple invoice templates (premium)
- Recurring billing (CRON to generate monthly invoices)
- Attach generated PDF to email (requires server-side PDF lib like dompdf/mpdf)
- Export to CSV/Excel