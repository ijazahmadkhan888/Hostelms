<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$title = 'About InvoiceMaker | PHP Free Invoice Generator';
$description = 'Learn about InvoiceMaker, a PHP invoice generator for freelancers and small businesses.';
$canonical = '/about.php';
$currentPage = 'about';

require __DIR__ . '/includes/header.php';
?>

    <main class="section">
      <article class="container readable page-card">
        <p class="eyebrow">About us</p>
        <h1>Helping small businesses create clear invoices</h1>
        <p>
          InvoiceMaker is a PHP invoice generation project designed for freelancers, service
          providers, students, and small business owners who need a simple billing document without
          complex accounting software.
        </p>
        <p>
          The tool lets users create a free account session, save business name, contact number, and
          address, then build invoices with client details, line items, discounts, taxes, and notes.
          Data is saved in a small JSON file for the current PHP session, making the project simple
          to deploy on shared hosting.
        </p>
        <h2>Our content approach</h2>
        <p>
          We publish practical invoice guidance for people who are learning how to bill clients
          professionally. Future articles can cover payment terms, invoice numbering, tax notes,
          freelance billing, and record keeping.
        </p>
      </article>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
