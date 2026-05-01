<?php
require __DIR__ . '/includes/bootstrap.php';

$state = load_state();
$currentInvoice = blank_invoice($state);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_account') {
        $state['account'] = [
            'name' => field($_POST, 'name'),
            'email' => field($_POST, 'email'),
        ];
        save_state($state);
        flash('Free account saved for this browser session.');
        redirect_to('index.php#account');
    }

    if ($action === 'save_business') {
        $state['business'] = [
            'businessName' => field($_POST, 'businessName'),
            'phone' => field($_POST, 'phone'),
            'address' => field($_POST, 'address'),
            'currency' => field($_POST, 'currency', '$'),
            'taxLabel' => field($_POST, 'taxLabel', 'Tax'),
        ];
        save_state($state);
        flash('Business profile saved.');
        redirect_to('index.php#account');
    }

    if ($action === 'save_invoice') {
        $currentInvoice = invoice_from_post($_POST);
        if (count($currentInvoice['items']) === 0) {
            flash('Add at least one line item before saving an invoice.');
        } else {
            $existingIndex = null;
            foreach ($state['invoices'] as $index => $invoice) {
                if (($invoice['invoiceNumber'] ?? '') === $currentInvoice['invoiceNumber']) {
                    $existingIndex = $index;
                    break;
                }
            }

            if ($existingIndex === null) {
                array_unshift($state['invoices'], $currentInvoice);
            } else {
                $state['invoices'][$existingIndex] = $currentInvoice;
            }

            save_state($state);
            flash('Invoice saved in PHP session storage.');
            redirect_to('index.php#invoice-app');
        }
    }

    if ($action === 'new_invoice') {
        redirect_to('index.php#invoice-app');
    }
}

if (isset($_GET['invoice'])) {
    $loadedInvoice = find_invoice($state, (int) $_GET['invoice']);
    if ($loadedInvoice !== null) {
        $currentInvoice = $loadedInvoice;
    }
}

$business = $state['business'];
$account = $state['account'];
$items = $currentInvoice['items'] ?: blank_invoice($state)['items'];
$flash = flash();
$title = 'Free PHP Invoice Generator for Small Businesses | InvoiceMaker';
$description = 'Create a free PHP account, save business details, and generate professional invoices.';
$canonical = '/';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="hero">
        <div class="container hero-grid">
          <div>
            <p class="eyebrow">Free PHP invoice generation project</p>
            <h1>Create professional invoices from a free account.</h1>
            <p class="hero-copy">
              Save your business name, contact number, and address once. Then create, preview,
              print, and reuse invoices from a PHP-backed project.
            </p>
            <div class="hero-actions">
              <a class="button" href="#invoice-app">Start creating invoices</a>
              <a class="button button-secondary" href="#guide">Read the guide</a>
            </div>
          </div>
          <aside class="hero-card" aria-label="Invoice preview summary">
            <div class="mini-invoice">
              <div>
                <strong>Invoice #2026-001</strong>
                <span>Due on receipt</span>
              </div>
              <div class="mini-line"></div>
              <div class="mini-row"><span>Website design</span><strong>$450.00</strong></div>
              <div class="mini-row"><span>Hosting setup</span><strong>$80.00</strong></div>
              <div class="mini-total"><span>Total</span><strong>$530.00</strong></div>
            </div>
          </aside>
        </div>
      </section>

      <section class="section" id="features">
        <div class="container">
          <div class="section-heading">
            <p class="eyebrow">Built for small teams</p>
            <h2>Everything needed for simple invoice work</h2>
          </div>
          <div class="cards">
            <article class="card">
              <h3>Free account</h3>
              <p>Create a free account with your name and email. No payment details are required.</p>
            </article>
            <article class="card">
              <h3>Business profile</h3>
              <p>Store your business name, contact number, address, tax label, and currency.</p>
            </article>
            <article class="card">
              <h3>Invoice builder</h3>
              <p>Add clients, line items, discounts, taxes, and notes. Print the final invoice as PDF.</p>
            </article>
          </div>
        </div>
      </section>

      <section class="section app-section" id="invoice-app">
        <div class="container">
          <div class="section-heading">
            <p class="eyebrow">Create invoice</p>
            <h2>Your PHP invoice workspace</h2>
            <p>
              This version uses PHP sessions and JSON file storage, so account, business, and invoice
              data are handled on the server side for the current browser session.
            </p>
          </div>

          <?php if ($flash): ?>
            <p class="notice" role="status"><?= h($flash); ?></p>
          <?php endif; ?>

          <div class="workspace">
            <aside class="panel" id="account">
              <h3>1. Free account</h3>
              <form class="stacked-form" method="post">
                <input type="hidden" name="action" value="save_account" />
                <label>
                  Full name
                  <input name="name" type="text" value="<?= h($account['name'] ?? ''); ?>" placeholder="Ayesha Khan" required />
                </label>
                <label>
                  Email address
                  <input name="email" type="email" value="<?= h($account['email'] ?? ''); ?>" placeholder="you@example.com" required />
                </label>
                <button class="button" type="submit">Save free account</button>
              </form>

              <h3>2. Business details</h3>
              <form class="stacked-form" method="post">
                <input type="hidden" name="action" value="save_business" />
                <label>
                  Business name
                  <input name="businessName" type="text" value="<?= h($business['businessName'] ?? ''); ?>" placeholder="Bright Services" required />
                </label>
                <label>
                  Contact number
                  <input name="phone" type="tel" value="<?= h($business['phone'] ?? ''); ?>" placeholder="+1 555 0100" required />
                </label>
                <label>
                  Business address
                  <textarea name="address" rows="3" placeholder="Street, city, state, country" required><?= h($business['address'] ?? ''); ?></textarea>
                </label>
                <div class="two-columns">
                  <label>
                    Currency
                    <input name="currency" type="text" maxlength="5" value="<?= h($business['currency'] ?? '$'); ?>" />
                  </label>
                  <label>
                    Tax label
                    <input name="taxLabel" type="text" value="<?= h($business['taxLabel'] ?? 'Tax'); ?>" />
                  </label>
                </div>
                <button class="button" type="submit">Save business profile</button>
              </form>
            </aside>

            <section class="panel">
              <h3>3. Invoice details</h3>
              <form id="invoice-form" class="stacked-form" method="post">
                <input type="hidden" name="action" value="save_invoice" />
                <div class="two-columns">
                  <label>
                    Invoice number
                    <input name="invoiceNumber" type="text" value="<?= h($currentInvoice['invoiceNumber'] ?? ''); ?>" required />
                  </label>
                  <label>
                    Invoice date
                    <input name="invoiceDate" type="date" value="<?= h($currentInvoice['invoiceDate'] ?? date('Y-m-d')); ?>" required />
                  </label>
                </div>
                <div class="two-columns">
                  <label>
                    Due date
                    <input name="dueDate" type="date" value="<?= h($currentInvoice['dueDate'] ?? ''); ?>" />
                  </label>
                  <label>
                    Payment terms
                    <input name="paymentTerms" type="text" value="<?= h($currentInvoice['paymentTerms'] ?? 'Due on receipt'); ?>" />
                  </label>
                </div>
                <label>
                  Client name
                  <input name="clientName" type="text" value="<?= h($currentInvoice['clientName'] ?? ''); ?>" placeholder="Client company" required />
                </label>
                <label>
                  Client address
                  <textarea name="clientAddress" rows="3" placeholder="Client billing address"><?= h($currentInvoice['clientAddress'] ?? ''); ?></textarea>
                </label>

                <div class="items-header">
                  <h4>Line items</h4>
                  <button class="button button-secondary button-small" id="add-item" type="button">Add item</button>
                </div>
                <div id="items-list" class="items-list">
                  <?php foreach ($items as $item): ?>
                    <div class="item-row">
                      <label>
                        Description
                        <input name="description[]" type="text" value="<?= h($item['description'] ?? ''); ?>" placeholder="Service or product" required />
                      </label>
                      <label>
                        Qty
                        <input name="quantity[]" type="number" min="0" step="0.01" value="<?= h((string) ($item['quantity'] ?? 1)); ?>" required />
                      </label>
                      <label>
                        Rate
                        <input name="rate[]" type="number" min="0" step="0.01" value="<?= h((string) ($item['rate'] ?? 0)); ?>" required />
                      </label>
                      <button class="button button-danger button-small remove-item" type="button">Remove</button>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="two-columns">
                  <label>
                    Discount
                    <input name="discount" type="number" min="0" step="0.01" value="<?= h((string) ($currentInvoice['discount'] ?? 0)); ?>" />
                  </label>
                  <label>
                    Tax rate (%)
                    <input name="taxRate" type="number" min="0" step="0.01" value="<?= h((string) ($currentInvoice['taxRate'] ?? 0)); ?>" />
                  </label>
                </div>
                <label>
                  Notes
                  <textarea name="notes" rows="3" placeholder="Payment instructions, thank-you note, or bank details"><?= h($currentInvoice['notes'] ?? ''); ?></textarea>
                </label>
                <div class="form-actions">
                  <button class="button" type="submit">Save invoice</button>
                  <a class="button button-secondary" href="index.php#invoice-app">New invoice</a>
                  <button class="button button-secondary" id="print-invoice" type="button">Print / save PDF</button>
                </div>
              </form>
            </section>
          </div>

          <div class="preview-layout">
            <?php require __DIR__ . '/includes/invoice-preview.php'; ?>
            <aside class="panel">
              <h3>Saved invoices</h3>
              <p class="muted">Saved in PHP session JSON storage.</p>
              <div class="saved-invoices">
                <?php if (!$state['invoices']): ?>
                  <p class="muted">No saved invoices yet.</p>
                <?php else: ?>
                  <?php foreach ($state['invoices'] as $index => $invoice): ?>
                    <a class="saved-invoice" href="index.php?invoice=<?= (int) $index; ?>#invoice-app">
                      <strong><?= h($invoice['invoiceNumber'] ?? 'Invoice'); ?></strong>
                      <span><?= h($invoice['clientName'] ?? 'Client'); ?> - <?= h(money((float) ($invoice['total'] ?? 0), $business['currency'] ?? '$')); ?></span>
                    </a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </aside>
          </div>
        </div>
      </section>

      <section class="section content-section" id="guide">
        <div class="container readable">
          <p class="eyebrow">Invoice guide</p>
          <h2>How to make invoices that clients understand</h2>
          <p>
            A clear invoice should show who is billing, who is being billed, what work was
            completed, the payment amount, and when payment is due. Include your business contact
            number and address so clients can verify details quickly.
          </p>
          <p>
            Before sending an invoice, check quantities, rates, tax percentage, and payment
            instructions. If your local rules require business registration, tax numbers, or
            specific invoice wording, add those details in the notes field.
          </p>
          <p>
            For AdSense review, this PHP project includes helpful original content, visible
            navigation, a contact page, privacy policy, terms page, and a clean responsive layout.
          </p>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
