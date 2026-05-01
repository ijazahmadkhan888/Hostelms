<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$title = 'Privacy Policy | InvoiceMaker';
$description = 'Read the InvoiceMaker privacy policy for account data, invoice records, analytics, and advertising.';
$canonical = '/privacy.php';
$currentPage = 'privacy';
require __DIR__ . '/includes/header.php';
?>

    <main class="section">
      <article class="container readable legal-page">
        <p class="eyebrow">Privacy Policy</p>
        <h1>How InvoiceMaker handles information</h1>
        <p><strong>Effective date:</strong> May 1, 2026</p>
        <p>
          InvoiceMaker is a PHP-based invoice generator. The current project saves account,
          business, and invoice information in server-side JSON files connected to your PHP
          session so your draft workspace can be restored while you use the site.
        </p>

        <h2>Information you enter</h2>
        <p>
          You may enter your name, email address, business name, phone number, business address,
          client details, invoice line items, payment notes, and related billing information. Use
          only information that you are allowed to process and share.
        </p>

        <h2>Storage</h2>
        <p>
          Demo data is saved in JSON files in the application data directory. A production launch
          should add account authentication, database storage, backups, and a data deletion process
          before collecting real customer information.
        </p>

        <h2>Analytics and advertising</h2>
        <p>
          If analytics or Google AdSense are added later, this policy should be updated to describe
          cookies, ad personalization choices, and any third-party processing. AdSense publishers
          must follow Google's consent and privacy requirements for their region.
        </p>

        <h2>Contact</h2>
        <p>
          For privacy questions, use the contact details on the
          <a href="contact.php">Contact page</a>.
        </p>
      </article>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
