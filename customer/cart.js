const CART_KEY = "yi-cakes-cart";

const getCart = () => JSON.parse(localStorage.getItem(CART_KEY) || "[]");
const saveCart = cart => localStorage.setItem(CART_KEY, JSON.stringify(cart));

// Format angka ke Rupiah
const formatRp = value =>
  new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(value);

function countCart() {
  const n = getCart().reduce((s, i) => s + i.quantity, 0);
  document.querySelectorAll(".cart-count").forEach(el => (el.textContent = n));
}

/* ===== Halaman keranjang ===== */

function renderCart() {
  const list = document.querySelector("#cart-list");
  const summary = document.querySelector("#cart-summary");
  if (!list) return;

  const cart = getCart();
  countCart();

  if (!cart.length) {
    list.innerHTML = '<div class="empty">Keranjang masih kosong. <a href="katalog.html">Lihat katalog →</a></div>';
    summary.innerHTML = "";
    return;
  }

  list.innerHTML = cart
    .map(
      (item, index) => `
        <article class="cart-item">
          <div>
            <h3>${item.name}</h3>
            <p>${formatRp(item.price)} per produk</p>
          </div>
          <div class="cart-controls">
            <button class="qty" data-index="${index}" data-change="-1">−</button>
            <strong>${item.quantity}</strong>
            <button class="qty" data-index="${index}" data-change="1">+</button>
            <button class="remove" data-index="${index}">Hapus</button>
          </div>
          <strong class="cart-subtotal">${formatRp(item.price * item.quantity)}</strong>
        </article>
      `
    )
    .join("");

  const total = cart.reduce((s, i) => s + i.price * i.quantity, 0);

  summary.innerHTML = `
    <div>
      <span>Total Pesanan</span>
      <strong>${formatRp(total)}</strong>
    </div>
    <a class="btn" href="checkout.html">Lanjut Checkout →</a>
  `;

  // Tombol tambah dan kurang
  list.querySelectorAll(".qty").forEach(btn =>
    btn.addEventListener("click", () => {
      const i = Number(btn.dataset.index);
      const next = cart[i].quantity + Number(btn.dataset.change);

      if (next < 1) cart.splice(i, 1);
      else cart[i].quantity = next;

      saveCart(cart);
      renderCart();
    })
  );

  // Tombol hapus
  list.querySelectorAll(".remove").forEach(btn =>
    btn.addEventListener("click", () => {
      cart.splice(Number(btn.dataset.index), 1);
      saveCart(cart);
      renderCart();
    })
  );
}

/* ===== Halaman checkout ===== */

async function renderCheckout() {
  const form = document.querySelector("#checkout-form");
  if (!form) return;

  const cart = getCart();
  const summary = document.querySelector("#checkout-summary");
  const error = document.querySelector("#checkout-error");
  countCart();

  if (!cart.length) {
    location.href = "keranjang.html";
    return;
  }

  summary.innerHTML = `
    <h3>Ringkasan Pesanan</h3>
    ${cart
      .map(i => `<p>${i.name} × ${i.quantity}<strong>${formatRp(i.price * i.quantity)}</strong></p>`)
      .join("")}
    <hr>
    <p>
      <strong>Total</strong>
      <strong>${formatRp(cart.reduce((s, i) => s + i.price * i.quantity, 0))}</strong>
    </p>
  `;

  // Cek login
  const session = await fetch("../api/auth.php?action=me")
    .then(r => r.json())
    .catch(() => ({ authenticated: false }));

  if (!session.authenticated) {
    location.href = "login.html?redirect=checkout.html";
    return;
  }

  // Kirim pesanan
  form.addEventListener("submit", async e => {
    e.preventDefault();
    error.textContent = "";

    const data = Object.fromEntries(new FormData(form));
    data.items = cart;

    try {
      const response = await fetch("../api/orders.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      });
      const result = await response.json();

      if (!response.ok) throw new Error(result.error || "Checkout gagal.");

      const lines = result.items
        .map(i => `- ${i.name} x${i.quantity}: ${formatRp(i.subtotal)}`)
        .join("%0A");

      const message = `Halo Admin YI Cakes,%0ASaya ingin memesan:%0A${lines}%0A%0AKode pesanan: ${result.order_code}%0ATotal: ${formatRp(result.total)}%0A%0ANama: ${data.customer_name}%0ANo. WhatsApp: ${data.customer_phone}%0AAlamat: ${data.delivery_address}%0ACatatan: ${data.order_notes || "-"}`;

      saveCart([]);
      location.href = `https://wa.me/6283187637205?text=${message}`;
    } catch (err) {
      error.textContent = err.message;
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderCart();
  renderCheckout();
});