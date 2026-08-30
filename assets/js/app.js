/* ============================================================
   VIBE BAKER — APP.JS
   Vanilla JS: loader, nav, cart, checkout -> WhatsApp, gallery,
   testimonials, accordion, theme, search/filter, scroll effects

   NOTE: PRODUCTS, GALLERY, TESTIMONIALS, and SITE_SETTINGS are
   injected as global consts by index.php (pulled from MySQL via
   the Admin Panel models). This file just consumes them — no
   product data is hardcoded here anymore.
   ============================================================ */

(function () {
  "use strict";

  /* ---------------- CONFIG ---------------- */
  // WhatsApp number is admin-editable (Admin Panel → Contact Info)
  // and injected via SITE_SETTINGS from the database — never hardcoded.
  const WHATSAPP_NUMBER = (typeof SITE_SETTINGS !== "undefined" && SITE_SETTINGS.whatsapp_number)
    ? SITE_SETTINGS.whatsapp_number
    : "923001234567"; // fallback only if settings failed to load

  /* ---------------- STATE ---------------- */
  let cart = []; // { id, name, image, weight, price, qty, category }
  let currentFilter = "all";
  let searchQuery = "";
  let testimonialIndex = 0;
  let galleryIndex = 0;

  /* ---------------- UTILITIES ---------------- */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  function formatPKR(amount) {
    return "Rs. " + Math.round(amount).toLocaleString("en-PK");
  }

  function showToast(message, icon = "fa-solid fa-circle-check") {
    const toast = $("#toast");
    toast.innerHTML = `<i class="${icon}"></i> ${message}`;
    toast.classList.add("is-open");
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.classList.remove("is-open"), 2600);
  }

  /* ============================================================
     1. LOADING SCREEN
     ============================================================ */
  function hideLoader() {
    const loaderEl = $("#loader");
    if (!loaderEl || loaderEl.classList.contains("is-hidden")) return;
    loaderEl.classList.add("is-hidden");
    document.body.style.overflow = "";
    revealOnScroll();
  }

  // Primary: hide shortly after DOM is ready (reliable even in sandboxed/iframe previews)
  document.addEventListener("DOMContentLoaded", () => {
    setTimeout(hideLoader, 1200);
  });

  // Fallback: also try on full window load (images etc.)
  window.addEventListener("load", () => {
    setTimeout(hideLoader, 300);
  });

  // Safety net: never let the loader stay stuck no matter what
  setTimeout(hideLoader, 3500);

  document.body.style.overflow = "hidden";

  /* ============================================================
     2. NAVIGATION — sticky, hamburger, smooth scroll, active link
     ============================================================ */
  const nav = $("#nav");
  const hamburger = $("#hamburger");
  const mobileMenu = $("#mobileMenu");

  window.addEventListener("scroll", () => {
    nav.classList.toggle("is-scrolled", window.scrollY > 40);
    toggleScrollTopBtn();
    highlightActiveLink();
  });

  hamburger.addEventListener("click", () => {
    hamburger.classList.toggle("is-active");
    mobileMenu.classList.toggle("is-open");
  });

  $$(".mobile-menu__links a").forEach((link) => {
    link.addEventListener("click", () => {
      hamburger.classList.remove("is-active");
      mobileMenu.classList.remove("is-open");
    });
  });

  function highlightActiveLink() {
    const sections = $$("section[id]");
    let current = "home";
    sections.forEach((sec) => {
      const top = sec.offsetTop - 120;
      if (window.scrollY >= top) current = sec.id;
    });
    $$(".nav__link").forEach((link) => {
      link.classList.toggle("active", link.getAttribute("href") === `#${current}`);
    });
  }

  /* Search bar toggle */
  const searchBar = $("#searchBar");
  $("#searchToggle").addEventListener("click", () => {
    searchBar.classList.toggle("is-open");
    if (searchBar.classList.contains("is-open")) $("#searchInput").focus();
  });
  $("#searchClose").addEventListener("click", () => searchBar.classList.remove("is-open"));
  $("#searchInput").addEventListener("input", (e) => {
    searchQuery = e.target.value.trim().toLowerCase();
    renderProducts();
  });

  /* View Menu button scrolls smoothly (native smooth-scroll handles href, this just closes search) */
  $("#viewMenuBtn").addEventListener("click", () => searchBar.classList.remove("is-open"));

  /* ============================================================
     3. THEME TOGGLE (Dark / Light)
     ============================================================ */
  const themeToggle = $("#themeToggle");
  const savedTheme = getStoredTheme();
  applyTheme(savedTheme);

  themeToggle.addEventListener("click", () => {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    applyTheme(isDark ? "light" : "dark");
  });

  function applyTheme(theme) {
    if (theme === "dark") {
      document.documentElement.setAttribute("data-theme", "dark");
      themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
    } else {
      document.documentElement.removeAttribute("data-theme");
      themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
    }
    storeTheme(theme);
  }

  // In-memory fallback since localStorage may be restricted in some sandboxes;
  // still attempt localStorage first for persistence across visits.
  function getStoredTheme() {
    try {
      return localStorage.getItem("vibeBakerTheme") || "light";
    } catch (e) {
      return window.__vibeBakerTheme || "light";
    }
  }
  function storeTheme(theme) {
    try {
      localStorage.setItem("vibeBakerTheme", theme);
    } catch (e) {
      window.__vibeBakerTheme = theme;
    }
  }

  /* ============================================================
     4. PRODUCT RENDERING + FILTER + SEARCH
     ============================================================ */
  const productsGrid = $("#productsGrid");
  const productsEmpty = $("#productsEmpty");

  // Track selected weight index & quantity per product id
  const productUiState = {};
  PRODUCTS.forEach((p) => (productUiState[p.id] = { weightIndex: 0, qty: 1 }));

  function getFilteredProducts() {
    return PRODUCTS.filter((p) => {
      const matchesFilter = currentFilter === "all" || p.category === currentFilter;
      const matchesSearch =
        !searchQuery ||
        p.name.toLowerCase().includes(searchQuery) ||
        p.categoryLabel.toLowerCase().includes(searchQuery) ||
        p.description.toLowerCase().includes(searchQuery);
      return matchesFilter && matchesSearch;
    });
  }

  function renderProducts() {
    const list = getFilteredProducts();
    productsEmpty.hidden = list.length !== 0;
    productsGrid.innerHTML = list.map((p, i) => productCardHTML(p, i)).join("");
    bindProductCardEvents();
  }

  function productCardHTML(p, index) {
    const state = productUiState[p.id];
    const weightChips = p.weights
      .map(
        (w, i) =>
          `<button class="weight-chip ${i === state.weightIndex ? "active" : ""}" data-id="${p.id}" data-windex="${i}">${w}</button>`
      )
      .join("");
    const unitPrice = p.price; // admin-set price is exact, weight is just a label
    const outOfStock = !!p.outOfStock;
    return `
    <article class="product-card reveal ${outOfStock ? "product-card--disabled" : ""}" style="transition-delay:${(index % 4) * 0.06}s">
      <div class="product-card__image">
        <img src="${p.image}" alt="${p.name}" loading="lazy">
        ${p.badge ? `<span class="product-card__badge">${p.badge}</span>` : ""}
      </div>
      <div class="product-card__body">
        <span class="product-card__cat">${p.categoryLabel}</span>
        <h3 class="product-card__name">${p.name}</h3>
        <p class="product-card__desc">${p.description}</p>
        <div class="product-card__price" data-price-display="${p.id}">${formatPKR(unitPrice)} <small>/ ${p.weights[state.weightIndex]}</small></div>
        <div class="product-card__options">${weightChips}</div>
        <div class="product-card__qty">
          <div class="qty-control">
            <button data-qty-action="dec" data-id="${p.id}" aria-label="Decrease quantity" ${outOfStock ? "disabled" : ""}><i class="fa-solid fa-minus"></i></button>
            <span data-qty-display="${p.id}">${state.qty}</span>
            <button data-qty-action="inc" data-id="${p.id}" aria-label="Increase quantity" ${outOfStock ? "disabled" : ""}><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>
        <div class="product-card__actions">
          ${outOfStock
            ? `<button class="btn btn--outline" disabled style="flex:1;opacity:0.5;cursor:not-allowed;">Currently Unavailable</button>`
            : `<button class="btn btn--outline" data-action="add" data-id="${p.id}"><i class="fa-solid fa-bag-shopping"></i> Add</button>
               <button class="btn btn--primary" data-action="buy" data-id="${p.id}"><i class="fa-brands fa-whatsapp"></i> Buy Now</button>`
          }
        </div>
      </div>
    </article>`;
  }

  function bindProductCardEvents() {
    // Weight chip selection
    $$(".weight-chip").forEach((chip) => {
      chip.addEventListener("click", () => {
        const id = chip.dataset.id;
        const wIndex = parseInt(chip.dataset.windex, 10);
        productUiState[id].weightIndex = wIndex;
        updateCardDisplay(id);
      });
    });

    // Quantity controls
    $$("[data-qty-action]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.dataset.id;
        const state = productUiState[id];
        if (btn.dataset.qtyAction === "inc") state.qty = Math.min(state.qty + 1, 20);
        else state.qty = Math.max(state.qty - 1, 1);
        $(`[data-qty-display="${id}"]`).textContent = state.qty;
      });
    });

    // Add to cart / Buy now
    $$('[data-action="add"]').forEach((btn) =>
      btn.addEventListener("click", () => handleAddToCart(btn.dataset.id, false))
    );
    $$('[data-action="buy"]').forEach((btn) =>
      btn.addEventListener("click", () => handleAddToCart(btn.dataset.id, true))
    );
  }

  function updateCardDisplay(id) {
    const p = PRODUCTS.find((pr) => pr.id === id);
    const state = productUiState[id];
    const unitPrice = p.price; // admin-set price is exact, weight is just a label
    $(`[data-price-display="${id}"]`).innerHTML = `${formatPKR(unitPrice)} <small>/ ${p.weights[state.weightIndex]}</small>`;
    $$(`.weight-chip[data-id="${id}"]`).forEach((chip, i) => chip.classList.toggle("active", i === state.weightIndex));
  }

  function handleAddToCart(id, buyNow) {
    const p = PRODUCTS.find((pr) => pr.id === id);
    const state = productUiState[id];
    const weight = p.weights[state.weightIndex];
    const unitPrice = Math.round(p.price); // admin-set price is exact

    const existing = cart.find((item) => item.id === id && item.weight === weight);
    if (existing) {
      existing.qty += state.qty;
    } else {
      cart.push({
        id: p.id,
        name: p.name,
        image: p.image,
        weight,
        price: unitPrice,
        qty: state.qty,
        category: p.categoryLabel
      });
    }

    renderCart();
    bumpCartBadge();
    showToast(`${p.name} added to cart`, "fa-solid fa-bag-shopping");

    if (buyNow) {
      openCart();
      setTimeout(() => openCheckout(), 400);
    }
  }

  /* Filter tabs */
  $$(".filter-tab").forEach((tab) => {
    tab.addEventListener("click", () => {
      $$(".filter-tab").forEach((t) => t.classList.remove("active"));
      tab.classList.add("active");
      currentFilter = tab.dataset.filter;
      renderProducts();
    });
  });

  /* ============================================================
     5. CART DRAWER
     ============================================================ */
  const cartDrawer = $("#cartDrawer");
  const cartOverlay = $("#cartOverlay");
  const cartItemsEl = $("#cartItems");
  const cartBadge = $("#cartBadge");

  function openCart() {
    cartDrawer.classList.add("is-open");
    cartOverlay.classList.add("is-open");
    document.body.style.overflow = "hidden";
  }
  function closeCart() {
    cartDrawer.classList.remove("is-open");
    cartOverlay.classList.remove("is-open");
    if (!$(".checkout-modal").classList.contains("is-open")) document.body.style.overflow = "";
  }

  $("#cartToggle").addEventListener("click", openCart);
  $("#cartClose").addEventListener("click", closeCart);
  cartOverlay.addEventListener("click", closeCart);
  $("#cartEmptyBtn").addEventListener("click", closeCart);

  function renderCart() {
    cartDrawer.classList.toggle("is-empty", cart.length === 0);
    cartItemsEl.innerHTML = cart
      .map(
        (item, idx) => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}">
        <div class="cart-item__info">
          <h5>${item.name}</h5>
          <div class="cart-item__meta">${item.weight}</div>
          <div class="cart-item__row">
            <div class="qty-control">
              <button data-cart-action="dec" data-idx="${idx}" aria-label="Decrease"><i class="fa-solid fa-minus"></i></button>
              <span>${item.qty}</span>
              <button data-cart-action="inc" data-idx="${idx}" aria-label="Increase"><i class="fa-solid fa-plus"></i></button>
            </div>
            <span class="cart-item__price">${formatPKR(item.price * item.qty)}</span>
          </div>
        </div>
        <button class="cart-item__remove" data-cart-action="remove" data-idx="${idx}" aria-label="Remove item">
          <i class="fa-solid fa-trash"></i>
        </button>
      </div>`
      )
      .join("");

    $$('[data-cart-action="inc"]').forEach((btn) =>
      btn.addEventListener("click", () => {
        cart[btn.dataset.idx].qty++;
        renderCart();
        updateCartTotals();
      })
    );
    $$('[data-cart-action="dec"]').forEach((btn) =>
      btn.addEventListener("click", () => {
        const item = cart[btn.dataset.idx];
        item.qty--;
        if (item.qty <= 0) cart.splice(btn.dataset.idx, 1);
        renderCart();
        updateCartTotals();
      })
    );
    $$('[data-cart-action="remove"]').forEach((btn) =>
      btn.addEventListener("click", () => {
        cart.splice(btn.dataset.idx, 1);
        renderCart();
        updateCartTotals();
        showToast("Item removed from cart", "fa-solid fa-trash");
      })
    );

    updateCartTotals();
    cartBadge.textContent = cart.reduce((sum, i) => sum + i.qty, 0);
  }

  function updateCartTotals() {
    const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
    $("#cartSubtotal").textContent = formatPKR(subtotal);
    $("#cartTotal").textContent = formatPKR(subtotal); // delivery fee confirmed via WhatsApp
  }

  function bumpCartBadge() {
    cartBadge.classList.remove("bump");
    void cartBadge.offsetWidth; // reflow to restart animation
    cartBadge.classList.add("bump");
  }

  /* ============================================================
     6. CHECKOUT MODAL + WHATSAPP ORDER
     ============================================================ */
  const checkoutModal = $("#checkoutModal");
  const checkoutOverlay = $("#checkoutOverlay");
  const checkoutForm = $("#checkoutForm");

  function openCheckout() {
    if (cart.length === 0) {
      showToast("Your cart is empty", "fa-solid fa-circle-exclamation");
      return;
    }
    renderCheckoutSummary();
    checkoutModal.classList.add("is-open");
    checkoutOverlay.classList.add("is-open");
    document.body.style.overflow = "hidden";
    // Set min delivery date to today
    const dateInput = $("#deliveryDate");
    const today = new Date().toISOString().split("T")[0];
    dateInput.min = today;
  }
  function closeCheckout() {
    checkoutModal.classList.remove("is-open");
    checkoutOverlay.classList.remove("is-open");
    document.body.style.overflow = "";
  }

  $("#checkoutBtn").addEventListener("click", openCheckout);
  $("#checkoutClose").addEventListener("click", closeCheckout);
  checkoutOverlay.addEventListener("click", closeCheckout);

  function renderCheckoutSummary() {
    const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
    const itemsHTML = cart
      .map((i) => `<div>${i.qty} × ${i.name} (${i.weight}) — <strong>${formatPKR(i.price * i.qty)}</strong></div>`)
      .join("");
    $("#checkoutSummary").innerHTML = `
      ${itemsHTML}
      <div class="checkout-summary__total"><span>Total</span><span>${formatPKR(subtotal)}</span></div>
    `;
  }

  checkoutForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const name = $("#custName").value.trim();
    const phone = $("#custPhone").value.trim();
    const email = $("#custEmail").value.trim();
    const address = $("#custAddress").value.trim();
    const date = $("#deliveryDate").value;
    const time = $("#deliveryTime").value;
    const cakeMessage = $("#cakeMessage").value.trim();
    const instructions = $("#specialInstructions").value.trim();

    if (!name || !phone || !address || !date || !time) {
      showToast("Please fill all required fields", "fa-solid fa-circle-exclamation");
      return;
    }

    sendOrderToWhatsApp({ name, phone, email, address, date, time, cakeMessage, instructions });
  });

  function sendOrderToWhatsApp(customer) {
    const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
    const siteName = (typeof SITE_SETTINGS !== "undefined" && SITE_SETTINGS.site_name) ? SITE_SETTINGS.site_name : "Vibe Baker";

    const productsLines = cart.map((i) => `- ${i.name} (${i.weight}) x${i.qty} = ${formatPKR(i.price * i.qty)}`).join("\n");
    const weightLines = cart.map((i) => i.weight).join(", ");
    const qtyLines = cart.map((i) => i.qty).join(", ");

    const message =
`🍰 *New Cake Order — ${siteName}*

👤 *Name:* ${customer.name}
📞 *Phone:* ${customer.phone}
${customer.email ? `📧 *Email:* ${customer.email}\n` : ""}📍 *Address:* ${customer.address}

🎂 *Products:*
${productsLines}

⚖ *Weight/Options:* ${weightLines}
🔢 *Quantity:* ${qtyLines}

📅 *Delivery Date:* ${formatDate(customer.date)}
🕒 *Preferred Time:* ${customer.time}

💌 *Cake Message:* ${customer.cakeMessage || "N/A"}
📝 *Special Instructions:* ${customer.instructions || "N/A"}

💰 *Total Price:* ${formatPKR(subtotal)}

Sent via ${siteName} website 🌸`;

    const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
    window.open(url, "_blank");

    // Reset everything after order is sent
    cart = [];
    renderCart();
    checkoutForm.reset();
    closeCheckout();
    closeCart();
    showToast("Order sent to WhatsApp!", "fa-brands fa-whatsapp");
  }

  function formatDate(isoDate) {
    if (!isoDate) return "";
    const d = new Date(isoDate + "T00:00:00");
    return d.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
  }

  /* ============================================================
     7. GALLERY (Pinterest grid + Lightbox)
     ============================================================ */
  const galleryGrid = $("#galleryGrid");

  function renderGallery() {
    galleryGrid.innerHTML = GALLERY.map(
      (g, i) => `
      <div class="gallery__item reveal" style="transition-delay:${(i % 4) * 0.05}s" data-index="${i}">
        <img src="${g.img}" alt="${g.caption}" loading="lazy">
        <div class="gallery__overlay"><span>${g.caption}</span></div>
      </div>`
    ).join("");

    $$(".gallery__item").forEach((item) => {
      item.addEventListener("click", () => openLightbox(parseInt(item.dataset.index, 10)));
    });
  }

  const lightbox = $("#lightbox");
  const lightboxImg = $("#lightboxImg");

  function openLightbox(index) {
    galleryIndex = index;
    updateLightboxImage();
    lightbox.classList.add("is-open");
    document.body.style.overflow = "hidden";
  }
  function closeLightbox() {
    lightbox.classList.remove("is-open");
    document.body.style.overflow = "";
  }
  function updateLightboxImage() {
    const item = GALLERY[galleryIndex];
    lightboxImg.src = item.img;
    lightboxImg.alt = item.caption;
  }
  $("#lightboxClose").addEventListener("click", closeLightbox);
  lightbox.addEventListener("click", (e) => { if (e.target === lightbox) closeLightbox(); });
  $("#lightboxPrev").addEventListener("click", () => {
    galleryIndex = (galleryIndex - 1 + GALLERY.length) % GALLERY.length;
    updateLightboxImage();
  });
  $("#lightboxNext").addEventListener("click", () => {
    galleryIndex = (galleryIndex + 1) % GALLERY.length;
    updateLightboxImage();
  });
  document.addEventListener("keydown", (e) => {
    if (!lightbox.classList.contains("is-open")) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowLeft") $("#lightboxPrev").click();
    if (e.key === "ArrowRight") $("#lightboxNext").click();
  });

  /* ============================================================
     8. TESTIMONIALS CAROUSEL (auto-sliding)
     ============================================================ */
  const testimonialTrack = $("#testimonialTrack");
  const testimonialDots = $("#testimonialDots");
  let testimonialTimer;

  function renderTestimonials() {
    testimonialTrack.innerHTML = TESTIMONIALS.map(
      (t) => `
      <div class="testimonial-card">
        <img src="${t.photo}" alt="${t.name}" loading="lazy">
        <div class="testimonial-card__stars">${"★".repeat(t.rating)}${"☆".repeat(5 - t.rating)}</div>
        <p>"${t.text}"</p>
        <strong>${t.name}</strong>
      </div>`
    ).join("");

    testimonialDots.innerHTML = TESTIMONIALS.map(
      (_, i) => `<button data-dot="${i}" class="${i === 0 ? "active" : ""}" aria-label="Go to testimonial ${i + 1}"></button>`
    ).join("");

    $$("[data-dot]").forEach((dot) =>
      dot.addEventListener("click", () => goToTestimonial(parseInt(dot.dataset.dot, 10)))
    );

    startTestimonialAutoplay();
  }

  function goToTestimonial(index) {
    testimonialIndex = index;
    testimonialTrack.style.transform = `translateX(-${index * 100}%)`;
    $$("[data-dot]").forEach((dot, i) => dot.classList.toggle("active", i === index));
  }

  function startTestimonialAutoplay() {
    clearInterval(testimonialTimer);
    testimonialTimer = setInterval(() => {
      goToTestimonial((testimonialIndex + 1) % TESTIMONIALS.length);
    }, 4500);
  }

  /* ============================================================
     9. FAQ ACCORDION
     ============================================================ */
  $$(".accordion__item").forEach((item) => {
    const head = $(".accordion__head", item);
    const body = $(".accordion__body", item);
    head.addEventListener("click", () => {
      const isOpen = item.classList.contains("is-open");
      $$(".accordion__item").forEach((other) => {
        other.classList.remove("is-open");
        $(".accordion__body", other).style.maxHeight = null;
      });
      if (!isOpen) {
        item.classList.add("is-open");
        body.style.maxHeight = body.scrollHeight + "px";
      }
    });
  });

  /* ============================================================
     10. POLICY MODAL (Privacy / Refund / Terms)
     ============================================================ */
  const policyModal = $("#policyModal");
  const policyContent = {
    privacy: {
      title: "Privacy Policy",
      body: `<p>Vibe Baker respects your privacy. Any information you share with us during checkout — name, phone number, address — is used solely to process and deliver your order.</p>
             <p>We never sell or share your personal information with third parties. Order details are sent directly to our WhatsApp business number for processing.</p>`
    },
    refund: {
      title: "Refund Policy",
      body: `<p>Due to the perishable nature of our products, we do not offer refunds once an order has been prepared or delivered.</p>
             <p>If there is an issue with your order — wrong item, damaged delivery, or quality concern — please contact us on WhatsApp within 24 hours and we'll make it right.</p>`
    },
    terms: {
      title: "Terms of Service",
      body: `<p>By placing an order with Vibe Baker, you agree to provide accurate delivery details and be available to receive your order at the scheduled time.</p>
             <p>Prices are subject to change without prior notice. Delivery charges, where applicable, will be confirmed with you directly over WhatsApp before order confirmation.</p>`
    }
  };

  function openPolicyModal(key) {
    const content = policyContent[key];
    $("#policyModalTitle").textContent = content.title;
    $("#policyModalBody").innerHTML = content.body;
    policyModal.classList.add("is-open");
  }
  $("#privacyLink").addEventListener("click", (e) => { e.preventDefault(); openPolicyModal("privacy"); });
  $("#refundLink").addEventListener("click", (e) => { e.preventDefault(); openPolicyModal("refund"); });
  $("#termsLink").addEventListener("click", (e) => { e.preventDefault(); openPolicyModal("terms"); });
  $("#policyModalClose").addEventListener("click", () => policyModal.classList.remove("is-open"));
  policyModal.addEventListener("click", (e) => { if (e.target === policyModal) policyModal.classList.remove("is-open"); });

  /* ============================================================
     11. NEWSLETTER FORM (front-end only, no backend)
     ============================================================ */
  $("#newsletterForm").addEventListener("submit", (e) => {
    e.preventDefault();
    showToast("Subscribed! Sweet updates coming your way 🍰");
    e.target.reset();
  });

  /* ============================================================
     12. SCROLL TO TOP
     ============================================================ */
  const scrollTopBtn = $("#scrollTop");
  function toggleScrollTopBtn() {
    scrollTopBtn.classList.toggle("is-visible", window.scrollY > 600);
  }
  scrollTopBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

  /* ============================================================
     13. REVEAL ON SCROLL (Intersection Observer)
     ============================================================ */
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 }
  );

  function revealOnScroll() {
    $$(".reveal, .love-card, .why__card").forEach((el) => {
      el.classList.add("reveal");
      revealObserver.observe(el);
    });
  }

  /* ============================================================
     14. INIT
     ============================================================ */
  function init() {
    renderProducts();
    renderCart();
    renderGallery();
    renderTestimonials();
    $("#year").textContent = new Date().getFullYear();
    highlightActiveLink();

    // Note: WhatsApp number, phone, email, address etc. in the Contact
    // section are rendered server-side by index.php from the database —
    // no JS injection needed here.

    // Re-observe newly rendered elements (products/gallery load after this point)
    setTimeout(revealOnScroll, 100);
  }

  document.addEventListener("DOMContentLoaded", init);
})();
