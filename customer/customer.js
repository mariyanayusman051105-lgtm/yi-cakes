const CART_KEY = "yi-cakes-cart";

// Produk cadangan, dipakai kalau API gagal diakses
const FALLBACK_PRODUCTS = [
  {
    id: 4,
    product_name: "Vanilla Cake",
    description: "Vanilla cake dengan tekstur sponge yang ringan dan lembut, dilengkapi buttercream lembut.",
    price: 90000,
    stock: 10,
    image: "",
    category_name: "Custom Cake"
  }
];

// Format angka ke Rupiah
const rupiah = value =>
  new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(value);

/* ===== Keranjang ===== */

const getCart = () => JSON.parse(localStorage.getItem(CART_KEY) || "[]");

function updateCartCount() {
  const total = getCart().reduce((sum, item) => sum + item.quantity, 0);
  document.querySelectorAll(".cart-count").forEach(el => (el.textContent = total));
}

function addToCart(product) {
  const cart = getCart();
  const existing = cart.find(item => item.id === product.id);

  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({
      id: product.id,
      name: product.product_name,
      price: Number(product.price),
      quantity: 1
    });
  }

  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartCount();
  alert(`${product.product_name} ditambahkan ke keranjang.`);
}

/* ===== Produk ===== */

function productCard(product) {
  const image = product.image
    ?`../assets/images/products/${product.image}`
    : "images/image.png";
  const stock = Number(product.stock || 0);

  return `
    <article class="product" data-category="${String(product.category_name || "Custom Cake").toLowerCase()}">
      <img class="product-image" src="${image}" alt="${product.product_name}" onerror="this.src='images/image.png'">
      <div class="product-body">
        <h3>${product.product_name}</h3>
        <p class="description">${product.description || "Kue pilihan YI Cakes yang dibuat dengan bahan berkualitas."}</p>
        <div class="product-meta">
          <span class="price">${rupiah(Number(product.price))}</span>
          <span class="stock">${stock > 0 ? `Stok ${stock}` : "Habis"}</span>
        </div>
        <button class="btn-small add-cart" data-id="${product.id}" ${stock < 1 ? "disabled" : ""}>
          Tambah ke Keranjang
        </button>
      </div>
    </article>
  `;
}

async function loadProducts() {
  const container = document.querySelector("[data-products]");
  if (!container) return;

  let products = FALLBACK_PRODUCTS;

  try {
    const response = await fetch("../api/products.php");
    if (response.ok) products = await response.json();
  } catch (_) {}

  container.innerHTML = products.length
    ? products.map(productCard).join("")
    : '<div class="empty">Belum ada produk yang tersedia.</div>';

  container.querySelectorAll(".add-cart").forEach(button =>
    button.addEventListener("click", async () => {
      // Cek login sebelum menambah ke keranjang
      const session = await fetch("../api/auth.php?action=me")
        .then(response => response.json())
        .catch(() => ({ authenticated: false }));

      if (!session.authenticated) {
        location.href = `login.html?redirect=${encodeURIComponent(location.pathname + location.search)}`;
        return;
      }

      addToCart(products.find(item => String(item.id) === button.dataset.id));
    })
  );

  window.yiProducts = products;
}

/* ===== Filter dan pencarian ===== */

function setupCatalog() {
  const search = document.querySelector("#product-search");
  const buttons = document.querySelectorAll(".filter");

  const apply = () => {
    const query = (search?.value || "").toLowerCase();
    const category = document.querySelector(".filter.active")?.dataset.category || "semua";

    document.querySelectorAll(".product").forEach(card => {
      const visible =
        (category === "semua" || card.dataset.category.includes(category)) &&
        card.textContent.toLowerCase().includes(query);
      card.style.display = visible ? "" : "none";
    });
  };

  search?.addEventListener("input", apply);

  buttons.forEach(button =>
    button.addEventListener("click", () => {
      buttons.forEach(item => item.classList.remove("active"));
      button.classList.add("active");
      apply();
    })
  );
}

document.addEventListener("DOMContentLoaded", () => {
  updateCartCount();
  loadProducts().then(setupCatalog);
});