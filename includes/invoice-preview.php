<?php
$previewInvoice = calculate_invoice($currentInvoice);
$previewBusiness = $business ?? [];
$previewCurrency = $previewBusiness['currency'] ?? '$';
$previewItems = $previewInvoice['items'] ?? [];
?>
            <section class="invoice-preview" id="invoice-preview" aria-live="polite">
              <div class="invoice-document">
                <div class="invoice-top">
                  <div>
                    <p class="eyebrow">Invoice</p>
                    <h2><?= h($previewInvoice['invoiceNumber'] ?? 'Draft invoice'); ?></h2>
                  </div>
                  <div class="business-block">
                    <strong><?= h($previewBusiness['businessName'] ?? 'Your business name'); ?></strong>
                    <span><?= h($previewBusiness['phone'] ?? 'Contact number'); ?></span>
                    <span><?= h($previewBusiness['address'] ?? 'Business address'); ?></span>
                  </div>
                </div>

                <div class="invoice-meta">
                  <div>
                    <span>Invoice date</span>
                    <strong><?= h($previewInvoice['invoiceDate'] ?? '-'); ?></strong>
                  </div>
                  <div>
                    <span>Due date</span>
                    <strong><?= h(($previewInvoice['dueDate'] ?? '') !== '' ? $previewInvoice['dueDate'] : ($previewInvoice['paymentTerms'] ?? '-')); ?></strong>
                  </div>
                  <div>
                    <span>Bill to</span>
                    <strong><?= h($previewInvoice['clientName'] ?? 'Client name'); ?></strong>
                  </div>
                </div>

                <p class="client-address"><?= h($previewInvoice['clientAddress'] ?? ''); ?></p>

                <table>
                  <thead>
                    <tr>
                      <th>Description</th>
                      <th>Qty</th>
                      <th>Rate</th>
                      <th>Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!$previewItems): ?>
                      <tr><td colspan="4">Add at least one item to build your invoice.</td></tr>
                    <?php else: ?>
                      <?php foreach ($previewItems as $item): ?>
                        <?php $amount = (float) ($item['quantity'] ?? 0) * (float) ($item['rate'] ?? 0); ?>
                        <tr>
                          <td><?= h($item['description'] ?? ''); ?></td>
                          <td><?= h((string) ($item['quantity'] ?? 0)); ?></td>
                          <td><?= h(money((float) ($item['rate'] ?? 0), $previewCurrency)); ?></td>
                          <td><?= h(money($amount, $previewCurrency)); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>

                <div class="totals">
                  <div>
                    <span>Subtotal</span>
                    <strong><?= h(money((float) ($previewInvoice['subtotal'] ?? 0), $previewCurrency)); ?></strong>
                  </div>
                  <div>
                    <span>Discount</span>
                    <strong>-<?= h(money((float) ($previewInvoice['discount'] ?? 0), $previewCurrency)); ?></strong>
                  </div>
                  <div>
                    <span><?= h($previewBusiness['taxLabel'] ?? 'Tax'); ?> (<?= h((string) ($previewInvoice['taxRate'] ?? 0)); ?>%)</span>
                    <strong><?= h(money((float) ($previewInvoice['tax'] ?? 0), $previewCurrency)); ?></strong>
                  </div>
                  <div class="grand-total">
                    <span>Total</span>
                    <strong><?= h(money((float) ($previewInvoice['total'] ?? 0), $previewCurrency)); ?></strong>
                  </div>
                </div>

                <div class="notes">
                  <strong>Notes</strong>
                  <p><?= h(($previewInvoice['notes'] ?? '') !== '' ? $previewInvoice['notes'] : 'Thank you for your business.'); ?></p>
                </div>
              </div>
            </section>
