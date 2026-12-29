"use strict";
/* StockLedger — interactive demo preview.
   In the full PHP/MySQL build this data comes from MySQL via PDO
   (see ../app). Here it is local sample data so the preview runs
   by simply opening index.html. */

let INVOICES = [
  { no: "INV-2026-0186", customer: "City Mart, Islamabad", issued: "28 Dec 2026", due: "11 Jan 2027", amount: 184500, status: "Pending" },
  { no: "INV-2026-0185", customer: "Fresh Foods Chain",    issued: "27 Dec 2026", due: "10 Jan 2027", amount: 96200,  status: "Paid" },
  { no: "INV-2026-0184", customer: "Al-Noor Traders",      issued: "24 Dec 2026", due: "07 Jan 2027", amount: 141750, status: "Paid" },
  { no: "INV-2026-0183", customer: "Metro Cash & Carry",   issued: "22 Dec 2026", due: "05 Jan 2027", amount: 228400, status: "Pending" },
  { no: "INV-2026-0179", customer: "Green Valley Stores",  issued: "15 Dec 2026", due: "29 Dec 2026", amount: 68400,  status: "Overdue" },
  { no: "INV-2026-0176", customer: "Punjab General Store", issued: "12 Dec 2026", due: "26 Dec 2026", amount: 46000,  status: "Overdue" },
  { no: "INV-2026-0172", customer: "City Mart, Islamabad", issued: "09 Dec 2026", due: "23 Dec 2026", amount: 157900, status: "Paid" }
];

const PRODUCTS = [
  { name: "Basmati Rice 25kg",        sku: "GRC-RICE-25",  price: 6850, stock: 142, capacity: 200, reorder: 40 },
  { name: "Cooking Oil 16L Tin",      sku: "GRC-OIL-16",   price: 8940, stock: 18,  capacity: 120, reorder: 30 },
  { name: "Sugar 50kg Bag",           sku: "GRC-SUG-50",   price: 7420, stock: 96,  capacity: 150, reorder: 35 },
  { name: "Wheat Flour 20kg",         sku: "GRC-FLR-20",   price: 3180, stock: 12,  capacity: 180, reorder: 45 },
  { name: "Tea Leaves 5kg Pack",      sku: "BEV-TEA-05",   price: 5650, stock: 64,  capacity: 100, reorder: 25 },
  { name: "Detergent Powder 9kg",     sku: "HCL-DET-09",   price: 4290, stock: 9,   capacity: 90,  reorder: 25 },
  { name: "Milk Powder 2.5kg",        sku: "DRY-MLK-25",   price: 3980, stock: 21,  capacity: 80,  reorder: 30 }
];

const SALES = [
  { label: "Jul", value: 8.4 }, { label: "Aug", value: 9.1 }, { label: "Sep", value: 8.7 },
  { label: "Oct", value: 10.6 }, { label: "Nov", value: 11.3 }, { label: "Dec", value: 12.8 }
];

const $ = (sel) => document.querySelector(sel);
const pkr = (n) => "PKR " + n.toLocaleString("en-US");
const STATUS_BADGE = { Paid: "badge-green", Pending: "badge-amber", Overdue: "badge-red" };

let activeStatus = "all";
let searchTerm = "";
let nextInvoice = 187;

function renderInvoices() {
  const rows = INVOICES.filter((inv) => {
    const matchesStatus = activeStatus === "all" || inv.status === activeStatus;
    const haystack = (inv.no + " " + inv.customer).toLowerCase();
    return matchesStatus && haystack.includes(searchTerm);
  });
  $("#invoiceRows").innerHTML = rows.map((inv) => `
    <tr>
      <td class="inv-no">${inv.no}</td>
      <td class="customer">${inv.customer}</td>
      <td class="muted">${inv.issued}</td>
      <td class="muted">${inv.due}</td>
      <td class="money">${pkr(inv.amount)}</td>
      <td><span class="badge ${STATUS_BADGE[inv.status]}">${inv.status}</span></td>
      <td>${inv.status === "Paid" ? "" :
        `<button type="button" class="btn btn-outline-teal" data-pay="${inv.no}">Mark Paid</button>`}</td>
    </tr>`).join("");
  $("#invoiceEmpty").hidden = rows.length > 0;
  $("#invoiceCount").textContent = `Showing ${rows.length} of 186 invoices (30 days)`;
  document.querySelectorAll("[data-pay]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const inv = INVOICES.find((i) => i.no === btn.dataset.pay);
      if (inv) {
        inv.status = "Paid";
        renderInvoices();
        toast(`${inv.no} marked as paid (${pkr(inv.amount)}).`);
      }
    });
  });
}

function stockState(p) {
  if (p.stock <= p.reorder * 0.5) return { label: "Critical", badge: "badge-red", color: "#b44a3c" };
  if (p.stock <= p.reorder) return { label: "Low", badge: "badge-amber", color: "#c47b2a" };
  return { label: "In Stock", badge: "badge-green", color: "#315c46" };
}

function renderProducts() {
  $("#productRows").innerHTML = PRODUCTS.map((p) => {
    const state = stockState(p);
    const pct = Math.min(Math.round((p.stock / p.capacity) * 100), 100);
    return `
    <tr>
      <td class="customer">${p.name}</td>
      <td class="sku">${p.sku}</td>
      <td class="money">${pkr(p.price)}</td>
      <td><div class="stock-cell">
        <div class="stock-track"><div class="stock-fill" style="width:${pct}%;background:${state.color}"></div></div>
        <span class="stock-num">${p.stock} <small>/ ${p.capacity}</small></span>
      </div></td>
      <td><span class="badge ${state.badge}">${state.label}</span></td>
    </tr>`;
  }).join("");

  const low = PRODUCTS.filter((p) => p.stock <= p.reorder);
  $("#lowStockBadge").textContent = `${low.length} low stock`;
  $("#alertList").innerHTML = low.map((p) => `
    <li class="alert-item">
      <span class="alert-dot ${p.stock <= p.reorder * 0.5 ? "red" : "amber"}"></span>
      <div>
        <div class="alert-name">${p.name}</div>
        <div class="alert-meta">Only ${p.stock} left · reorder level ${p.reorder} · ${p.sku}</div>
      </div>
    </li>`).join("");
}

function renderBars() {
  const max = Math.max(...SALES.map((s) => s.value));
  $("#salesBars").innerHTML = SALES.map((s, i) => `
    <div class="bar-col">
      <div class="bar-val">${s.value}</div>
      <div class="bar ${i === SALES.length - 1 ? "current" : ""}" style="height:${Math.round((s.value / max) * 118)}px"></div>
      <div class="bar-label">${s.label}</div>
    </div>`).join("");
}

function toast(message) {
  const el = $("#toast");
  el.textContent = message;
  el.hidden = false;
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => { el.hidden = true; }, 3400);
}

/* Interactions */
$("#invoiceSearch").addEventListener("input", (e) => {
  searchTerm = e.target.value.trim().toLowerCase();
  renderInvoices();
});
$("#invoiceFilters").addEventListener("click", (e) => {
  const btn = e.target.closest(".chip");
  if (!btn) return;
  document.querySelectorAll("#invoiceFilters .chip").forEach((c) => c.classList.remove("active"));
  btn.classList.add("active");
  activeStatus = btn.dataset.status;
  renderInvoices();
});
$("#viewLowStock").addEventListener("click", () => {
  document.getElementById("products").scrollIntoView({ behavior: "smooth" });
});

/* New invoice modal */
const backdrop = $("#modalBackdrop");
const productSelect = $("#productSelect");
productSelect.innerHTML = PRODUCTS.map(
  (p, i) => `<option value="${i}">${p.name} — ${pkr(p.price)}</option>`
).join("");

function updateTotal() {
  const product = PRODUCTS[Number(productSelect.value)];
  const qty = Number(document.querySelector('[name="qty"]').value) || 0;
  $("#invoiceTotal").value = (product.price * qty).toLocaleString("en-US");
}
productSelect.addEventListener("change", updateTotal);
document.querySelector('[name="qty"]').addEventListener("input", updateTotal);

const closeModal = () => { backdrop.hidden = true; };
$("#newInvoiceBtn").addEventListener("click", () => { backdrop.hidden = false; updateTotal(); });
$("#modalClose").addEventListener("click", closeModal);
$("#modalCancel").addEventListener("click", closeModal);
backdrop.addEventListener("click", (e) => { if (e.target === backdrop) closeModal(); });

$("#invoiceForm").addEventListener("submit", (e) => {
  e.preventDefault();
  const data = new FormData(e.target);
  const product = PRODUCTS[Number(data.get("product"))];
  const qty = Number(data.get("qty")) || 0;
  const due = new Date(Date.now() + Number(data.get("dueDays")) * 86400000);
  const fmt = (d) => d.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
  const no = `INV-2026-${String(nextInvoice).padStart(4, "0")}`;
  nextInvoice += 1;
  INVOICES.unshift({
    no,
    customer: data.get("customer").trim(),
    issued: fmt(new Date()),
    due: fmt(due),
    amount: product.price * qty,
    status: "Pending"
  });
  product.stock = Math.max(product.stock - qty, 0);
  closeModal();
  e.target.reset();
  renderInvoices();
  renderProducts();
  toast(`${no} created and stock updated (demo).`);
});

renderInvoices();
renderProducts();
renderBars();
