# InvoiceMaker PHP

A PHP invoice generation project for small businesses. Users can create a free session account, save their business name, contact number, and address, then create printable invoices.

## Features

- PHP forms for free account and business profile setup
- Server-side JSON storage per PHP session in `data/`
- Invoice builder with client details, dates, line items, discounts, taxes, notes, preview, save, and print/PDF support
- Saved invoice history for the current session
- Responsive public pages: About, Contact, Privacy Policy, and Terms
- Original invoice guidance content to support AdSense review preparation

## Run locally

Use PHP's built-in server from the project root:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php`.

## Deployment notes

The `data/` directory must be writable by PHP. This demo stores data in JSON files keyed by PHP session ID. For production use, add real authentication, database storage, backups, CSRF protection, and a data deletion process.

## AdSense approval checklist

This project includes basic pages and original invoice-help content commonly expected during review. Before applying, connect a real domain, replace placeholder contact details with real business information, publish additional useful articles, and ensure all navigation links work on the deployed site.
