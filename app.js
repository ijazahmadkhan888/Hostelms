const itemsList = document.querySelector("#items-list");
const navToggle = document.querySelector(".nav-toggle");
const navLinks = document.querySelector("#site-menu");

function escapeHtml(value = "") {
  return String(value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function addItem(item = {}) {
  const row = document.createElement("div");
  row.className = "item-row";
  row.innerHTML = `
    <label>
      Description
      <input name="description[]" type="text" value="${escapeHtml(item.description || "")}" placeholder="Service or product" required>
    </label>
    <label>
      Qty
      <input name="quantity[]" type="number" min="0" step="0.01" value="${escapeHtml(item.quantity || 1)}" required>
    </label>
    <label>
      Rate
      <input name="rate[]" type="number" min="0" step="0.01" value="${escapeHtml(item.rate || 0)}" required>
    </label>
    <button class="button button-danger button-small remove-item" type="button" aria-label="Remove line item">Remove</button>
  `;

  row.querySelector("button").addEventListener("click", () => {
    if (itemsList.children.length > 1) {
      row.remove();
    }
  });

  itemsList.appendChild(row);
}

itemsList?.querySelectorAll(".remove-item").forEach((button) => {
  button.addEventListener("click", () => {
    if (itemsList.children.length > 1) {
      button.closest(".item-row").remove();
    }
  });
});

document.querySelector("#add-item")?.addEventListener("click", () => addItem());
document.querySelector("#print-invoice")?.addEventListener("click", () => window.print());

if (navToggle && navLinks) {
  navToggle.addEventListener("click", () => {
    const isOpen = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", String(!isOpen));
    navLinks.classList.toggle("is-open");
  });
}
