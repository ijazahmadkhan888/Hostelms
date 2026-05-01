# InvoiceMaker

A dependency-free invoice generation project for small businesses. Users can create a free local account, save their business name, contact number, and address, then create printable invoices in the browser.

## Features

- Free local account form stored in browser localStorage
- Business profile with name, phone, address, currency, and tax label
- Invoice builder with client details, dates, line items, discounts, taxes, notes, preview, save, and print/PDF support
- Saved invoice history in the browser
- Responsive marketing layout with About, Contact, Privacy Policy, and Terms pages for AdSense-readiness

## Run locally

Open `index.html` in a browser, or serve the folder with any static file server:

```bash
python3 -m http.server 8000
```

Then visit `http://localhost:8000`.

## AdSense approval checklist

This project includes basic pages and original invoice-help content commonly expected during review. Before applying, connect a real domain, replace placeholder contact details with real business information, publish additional useful articles, and ensure all navigation links work on the deployed site.
