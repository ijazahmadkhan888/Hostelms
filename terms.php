<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
$title = 'Terms of Use | InvoiceMaker';
$description = "Read the terms for using InvoiceMaker's free PHP invoice generator.";
$currentPage = 'terms';
require __DIR__ . '/includes/header.php';
?>

    <main class="section">
      <article class="container readable legal-page">
        <p class="eyebrow">Terms</p>
        <h1>Terms of use</h1>
        <p>
          By using InvoiceMaker, you agree to use the tool responsibly and verify every invoice
          before sharing it with a customer or client.
        </p>
        <h2>Free PHP invoice tool</h2>
        <p>
          InvoiceMaker is provided as a free invoice generation project. It runs on PHP and stores
          entered account, business, and invoice details in JSON files associated with your session.
        </p>
        <h2>No professional advice</h2>
        <p>
          The templates and guides are educational. They are not legal, tax, accounting, or
          financial advice. Consult a qualified professional for rules that apply to your location
          or business type.
        </p>
        <h2>Your responsibility</h2>
        <p>
          You are responsible for the accuracy of business details, client details, tax rates,
          invoice numbers, payment instructions, and any legal disclosures included on your
          invoices.
        </p>
        <h2>Availability</h2>
        <p>
          We may improve, update, or remove features over time. Session storage and JSON files can
          be cleared by site maintenance or hosting changes, so keep your own invoice records.
        </p>
        <h2>Contact</h2>
        <p>
          For terms questions, email
          <a href="mailto:hello@invoicemaker.example">hello@invoicemaker.example</a>.
        </p>
      </article>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
