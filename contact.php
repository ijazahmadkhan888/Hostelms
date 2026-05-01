<?php
require __DIR__ . '/includes/bootstrap.php';

$title = 'Contact | InvoiceMaker';
$description = 'Contact InvoiceMaker for questions about the free PHP invoice generator project.';
$currentPage = 'contact';
include __DIR__ . '/includes/header.php';
?>

    <main class="section">
      <div class="container readable page-card">
        <p class="eyebrow">Contact</p>
        <h1>We welcome product questions and feedback.</h1>
        <p>
          InvoiceMaker is a PHP demo project for invoice generation. If you publish this site,
          replace the sample email address below with your real support inbox before applying for
          advertising programs.
        </p>
        <div class="contact-card">
          <strong>Email</strong>
          <a href="mailto:support@example.com">support@example.com</a>
        </div>
        <h2>What to include in your message</h2>
        <ul>
          <li>The browser and device you are using.</li>
          <li>The invoice step where you need help.</li>
          <li>Any business requirements you want the generator to support.</li>
        </ul>
      </div>
    </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
