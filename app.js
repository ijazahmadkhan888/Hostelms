const STORAGE_KEYS = {
  account: "invoiceMaker.account",
  business: "invoiceMaker.business",
  invoices: "invoiceMaker.invoices",
};

const state = {
  account: loadJson(STORAGE_KEYS.account, {}),
  business: loadJson(STORAGE_KEYS.business, {}),
  invoices: loadJson(STORAGE_KEYS.invoices, []),
};

const accountForm = document.querySelector("#account-form");
const businessForm = document.querySelector("#business-form");
const invoiceForm = document.querySelector("#invoice-form");
const itemsList = document.querySelector("#items-list");
const preview = document.querySelector("#invoice-preview");
const savedInvoices = document.querySelector("#saved-invoices");
const navToggle = document.querySelector(".nav-toggle");
const navLinks = document.querySelector("#site-menu");

function loadJson(key, fallback) {
  try {
    return JSON.parse(localStorage.getItem(key)) || fallback;
  } catch (error) {
    return fallback;
  }
}

function saveJson(key, value) {
  localStorage.setItem(key, JSON.stringify(value));
}

function formatMoney(amount, currency = "$") {
  return `${currency || "$"}${Number(amount || 0).toFixed(2)}`;
}

function escapeHtml(value = "") {
  return String(value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function getFormValues(form) {
  return Object.fromEntries(new FormData(form).entries());
}

function setStatus(id, message) {
  const element = document.querySelector(id);
  if (!element) return;

  element.textContent = message;
  window.setTimeout(() => {
    element.textContent = "";
  }, 3500);
}

function nextInvoiceNumber() {
  const count = state.invoices.length + 1;
  return `INV-${new Date().getFullYear()}-${String(count).padStart(3, "0")}`;
}

function today() {
  return new Date().toISOString().slice(0, 10);
}

function addItem(item = {}) {
  const row = document.createElement("div");
  row.className = "item-row";
  row.innerHTML = `
    <label>
      Description
      <input name="description" type="text" value="${escapeHtml(item.description || "")}" placeholder="Service or product" required>
    </label>
    <label>
      Qty
      <input name="quantity" type="number" min="0" step="0.01" value="${escapeHtml(item.quantity || 1)}" required>
    </label>
    <label>
      Rate
      <input name="rate" type="number" min="0" step="0.01" value="${escapeHtml(item.rate || 0)}" required>
    </label>
    <button class="button button-danger button-small" type="button" aria-label="Remove line item">Remove</button>
  `;

  row.querySelector("button").addEventListener("click", () => {
    if (itemsList.children.length > 1) {
      row.remove();
      renderPreview();
    }
  });

  row.querySelectorAll("input").forEach((input) => input.addEventListener("input", renderPreview));
  itemsList.appendChild(row);
}

function getItems() {
  return [...itemsList.querySelectorAll(".item-row")]
    .map((row) => ({
      description: row.querySelector('[name="description"]').value.trim(),
      quantity: Number(row.querySelector('[name="quantity"]').value || 0),
      rate: Number(row.querySelector('[name="rate"]').value || 0),
    }))
    .filter((item) => item.description || item.quantity || item.rate);
}

function getCurrentInvoice() {
  const values = getFormValues(invoiceForm);
  const items = getItems();
  const subtotal = items.reduce((total, item) => total + item.quantity * item.rate, 0);
  const discount = Number(values.discount || 0);
  const taxRate = Number(values.taxRate || 0);
  const taxable = Math.max(subtotal - discount, 0);
  const tax = taxable * (taxRate / 100);

  return {
    ...values,
    items,
    subtotal,
    discount,
    taxRate,
    tax,
    total: taxable + tax,
    savedAt: new Date().toISOString(),
  };
}

function renderPreview(invoice = getCurrentInvoice()) {
  const business = state.business;
  const currency = business.currency || "$";
  const itemRows =
    invoice.items.length > 0
      ? invoice.items
          .map(
            (item) => `
              <tr>
                <td>${escapeHtml(item.description)}</td>
                <td>${escapeHtml(item.quantity)}</td>
                <td>${formatMoney(item.rate, currency)}</td>
                <td>${formatMoney(item.quantity * item.rate, currency)}</td>
              </tr>
            `,
          )
          .join("")
      : `<tr><td colspan="4">Add at least one item to build your invoice.</td></tr>`;

  preview.innerHTML = `
    <div class="invoice-document">
      <div class="invoice-top">
        <div>
          <p class="eyebrow">Invoice</p>
          <h2>${escapeHtml(invoice.invoiceNumber || "Draft invoice")}</h2>
        </div>
        <div class="business-block">
          <strong>${escapeHtml(business.businessName || "Your business name")}</strong>
          <span>${escapeHtml(business.phone || "Contact number")}</span>
          <span>${escapeHtml(business.address || "Business address")}</span>
        </div>
      </div>
      <div class="invoice-meta">
        <div><span>Invoice date</span><strong>${escapeHtml(invoice.invoiceDate || "-")}</strong></div>
        <div><span>Due date</span><strong>${escapeHtml(invoice.dueDate || invoice.paymentTerms || "-")}</strong></div>
        <div><span>Bill to</span><strong>${escapeHtml(invoice.clientName || "Client name")}</strong></div>
      </div>
      <p class="client-address">${escapeHtml(invoice.clientAddress || "")}</p>
      <table>
        <thead>
          <tr>
            <th>Description</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>${itemRows}</tbody>
      </table>
      <div class="totals">
        <div><span>Subtotal</span><strong>${formatMoney(invoice.subtotal, currency)}</strong></div>
        <div><span>Discount</span><strong>-${formatMoney(invoice.discount, currency)}</strong></div>
        <div><span>${escapeHtml(business.taxLabel || "Tax")} (${invoice.taxRate || 0}%)</span><strong>${formatMoney(invoice.tax, currency)}</strong></div>
        <div class="grand-total"><span>Total</span><strong>${formatMoney(invoice.total, currency)}</strong></div>
      </div>
      <div class="notes">
        <strong>Notes</strong>
        <p>${escapeHtml(invoice.notes || "Thank you for your business.")}</p>
      </div>
    </div>
  `;
}

function renderSavedInvoices() {
  if (!state.invoices.length) {
    savedInvoices.innerHTML = `<p class="muted">No saved invoices yet.</p>`;
    return;
  }

  savedInvoices.innerHTML = state.invoices
    .map(
      (invoice, index) => `
        <button class="saved-invoice" type="button" data-index="${index}">
          <strong>${escapeHtml(invoice.invoiceNumber)}</strong>
          <span>${escapeHtml(invoice.clientName)} - ${formatMoney(invoice.total, state.business.currency)}</span>
        </button>
      `,
    )
    .join("");

  savedInvoices.querySelectorAll("button").forEach((button) => {
    button.addEventListener("click", () => loadInvoice(Number(button.dataset.index)));
  });
}

function loadInvoice(index) {
  const invoice = state.invoices[index];
  if (!invoice) return;

  document.querySelector("#invoice-number").value = invoice.invoiceNumber || nextInvoiceNumber();
  document.querySelector("#invoice-date").value = invoice.invoiceDate || today();
  document.querySelector("#due-date").value = invoice.dueDate || "";
  document.querySelector("#payment-terms").value = invoice.paymentTerms || "Due on receipt";
  document.querySelector("#client-name").value = invoice.clientName || "";
  document.querySelector("#client-address").value = invoice.clientAddress || "";
  document.querySelector("#discount").value = invoice.discount || 0;
  document.querySelector("#tax-rate").value = invoice.taxRate || 0;
  document.querySelector("#invoice-notes").value = invoice.notes || "";
  itemsList.innerHTML = "";
  (invoice.items || []).forEach(addItem);
  if (!itemsList.children.length) addItem();
  renderPreview(invoice);
}

function resetInvoice() {
  invoiceForm.reset();
  document.querySelector("#invoice-number").value = nextInvoiceNumber();
  document.querySelector("#invoice-date").value = today();
  document.querySelector("#payment-terms").value = "Due on receipt";
  document.querySelector("#discount").value = 0;
  document.querySelector("#tax-rate").value = 0;
  itemsList.innerHTML = "";
  addItem({ description: "Consulting service", quantity: 1, rate: 100 });
  renderPreview();
}

function hydrateForms() {
  document.querySelector("#account-name").value = state.account.name || "";
  document.querySelector("#account-email").value = state.account.email || "";
  document.querySelector("#business-name").value = state.business.businessName || "";
  document.querySelector("#business-phone").value = state.business.phone || "";
  document.querySelector("#business-address").value = state.business.address || "";
  document.querySelector("#business-currency").value = state.business.currency || "$";
  document.querySelector("#business-tax-label").value = state.business.taxLabel || "Tax";
  resetInvoice();
  renderSavedInvoices();
}

accountForm.addEventListener("submit", (event) => {
  event.preventDefault();
  state.account = getFormValues(accountForm);
  saveJson(STORAGE_KEYS.account, state.account);
  setStatus("#account-status", "Free account saved on this device.");
});

businessForm.addEventListener("submit", (event) => {
  event.preventDefault();
  state.business = getFormValues(businessForm);
  saveJson(STORAGE_KEYS.business, state.business);
  setStatus("#business-status", "Business profile saved.");
  renderPreview();
  renderSavedInvoices();
});

invoiceForm.addEventListener("submit", (event) => {
  event.preventDefault();
  const invoice = getCurrentInvoice();
  if (!invoice.items.length) {
    setStatus("#invoice-status", "Add at least one line item before saving.");
    return;
  }

  const existingIndex = state.invoices.findIndex((item) => item.invoiceNumber === invoice.invoiceNumber);
  if (existingIndex >= 0) {
    state.invoices[existingIndex] = invoice;
  } else {
    state.invoices.unshift(invoice);
  }

  saveJson(STORAGE_KEYS.invoices, state.invoices);
  renderSavedInvoices();
  setStatus("#invoice-status", "Invoice saved locally.");
});

invoiceForm.addEventListener("input", renderPreview);

document.querySelector("#add-item").addEventListener("click", () => {
  addItem();
  renderPreview();
});

document.querySelector("#new-invoice").addEventListener("click", resetInvoice);

document.querySelector("#print-invoice").addEventListener("click", () => {
  renderPreview();
  window.print();
});

if (navToggle && navLinks) {
  navToggle.addEventListener("click", () => {
    const isOpen = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", String(!isOpen));
    navLinks.classList.toggle("is-open");
  });
}

hydrateForms();
