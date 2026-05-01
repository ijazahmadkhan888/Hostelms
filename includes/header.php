<?php
$currentPage = $currentPage ?? '';
$title = $title ?? 'InvoiceMaker';
$description = $description ?? 'Create a free account, save business details, and generate invoices with PHP.';
$canonical = $canonical ?? '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= h($title); ?></title>
    <meta name="description" content="<?= h($description); ?>" />
    <?php if ($canonical !== ''): ?>
      <link rel="canonical" href="<?= h($canonical); ?>" />
    <?php endif; ?>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header class="site-header">
      <nav class="nav container" aria-label="Main navigation">
        <a class="brand" href="index.php" aria-label="InvoiceMaker home">
          <span class="brand-mark">IM</span>
          <span>InvoiceMaker</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
          Menu
        </button>
        <div class="nav-links" id="site-menu">
          <a href="index.php#features">Features</a>
          <a href="index.php#invoice-app">Create Invoice</a>
          <a href="about.php"<?= $currentPage === 'about' ? ' aria-current="page"' : ''; ?>>About</a>
          <a href="contact.php"<?= $currentPage === 'contact' ? ' aria-current="page"' : ''; ?>>Contact</a>
          <a class="button button-small" href="index.php#account">Free account</a>
        </div>
      </nav>
    </header>
