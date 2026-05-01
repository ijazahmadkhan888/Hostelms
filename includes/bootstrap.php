<?php
declare(strict_types=1);

session_start();

const APP_NAME = 'InvoiceMaker';
const DATA_DIR = __DIR__ . '/../data';

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0775, true);
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(float $amount, string $currency = '$'): string
{
    return ($currency !== '' ? $currency : '$') . number_format($amount, 2);
}

function storage_path(): string
{
    return DATA_DIR . '/' . session_id() . '.json';
}

function default_state(): array
{
    return [
        'account' => [],
        'business' => [
            'currency' => '$',
            'taxLabel' => 'Tax',
        ],
        'invoices' => [],
    ];
}

function load_state(): array
{
    $path = storage_path();
    if (!is_file($path)) {
        return default_state();
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        return default_state();
    }

    return array_replace_recursive(default_state(), $decoded);
}

function save_state(array $state): void
{
    file_put_contents(storage_path(), json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }

    $current = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $current;
}

function redirect_to(string $target): never
{
    header('Location: ' . $target);
    exit;
}

function field(array $source, string $key, string $fallback = ''): string
{
    return isset($source[$key]) ? trim((string) $source[$key]) : $fallback;
}

function posted_items(array $post): array
{
    $descriptions = $post['description'] ?? [];
    $quantities = $post['quantity'] ?? [];
    $rates = $post['rate'] ?? [];
    $items = [];

    foreach ($descriptions as $index => $description) {
        $description = trim((string) $description);
        $quantity = max(0, (float) ($quantities[$index] ?? 0));
        $rate = max(0, (float) ($rates[$index] ?? 0));

        if ($description === '' && $quantity <= 0 && $rate <= 0) {
            continue;
        }

        $items[] = [
            'description' => $description,
            'quantity' => $quantity,
            'rate' => $rate,
        ];
    }

    return $items;
}

function calculate_invoice(array $invoice): array
{
    $items = $invoice['items'] ?? [];
    $subtotal = 0.0;

    foreach ($items as $item) {
        $subtotal += (float) ($item['quantity'] ?? 0) * (float) ($item['rate'] ?? 0);
    }

    $discount = max(0, (float) ($invoice['discount'] ?? 0));
    $taxRate = max(0, (float) ($invoice['taxRate'] ?? 0));
    $taxable = max($subtotal - $discount, 0);
    $tax = $taxable * ($taxRate / 100);

    $invoice['subtotal'] = $subtotal;
    $invoice['discount'] = $discount;
    $invoice['taxRate'] = $taxRate;
    $invoice['tax'] = $tax;
    $invoice['total'] = $taxable + $tax;

    return $invoice;
}

function next_invoice_number(array $invoices): string
{
    return 'INV-' . date('Y') . '-' . str_pad((string) (count($invoices) + 1), 3, '0', STR_PAD_LEFT);
}

function blank_invoice(array $state): array
{
    return calculate_invoice([
        'invoiceNumber' => next_invoice_number($state['invoices'] ?? []),
        'invoiceDate' => date('Y-m-d'),
        'dueDate' => '',
        'paymentTerms' => 'Due on receipt',
        'clientName' => '',
        'clientAddress' => '',
        'items' => [
            [
                'description' => 'Consulting service',
                'quantity' => 1,
                'rate' => 100,
            ],
        ],
        'discount' => 0,
        'taxRate' => 0,
        'notes' => '',
    ]);
}

function invoice_from_post(array $post): array
{
    return calculate_invoice([
        'invoiceNumber' => field($post, 'invoiceNumber'),
        'invoiceDate' => field($post, 'invoiceDate', date('Y-m-d')),
        'dueDate' => field($post, 'dueDate'),
        'paymentTerms' => field($post, 'paymentTerms', 'Due on receipt'),
        'clientName' => field($post, 'clientName'),
        'clientAddress' => field($post, 'clientAddress'),
        'items' => posted_items($post),
        'discount' => (float) ($post['discount'] ?? 0),
        'taxRate' => (float) ($post['taxRate'] ?? 0),
        'notes' => field($post, 'notes'),
        'savedAt' => date(DATE_ATOM),
    ]);
}

function find_invoice(array $state, int $index): ?array
{
    $invoice = $state['invoices'][$index] ?? null;
    return is_array($invoice) ? calculate_invoice($invoice) : null;
}
