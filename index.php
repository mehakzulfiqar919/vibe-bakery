<?php
/**
 * ============================================================
 * VIBE BAKER — PUBLIC HOMEPAGE (DYNAMIC)
 * ============================================================
 * Renders the full bakery site using content pulled from MySQL
 * via the Admin Panel's models. Customer checkout still sends
 * orders directly to WhatsApp — no order data touches this DB.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$siteName = setting($settings, 'site_name', 'Vibe Baker');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $siteName ?> — Premium Custom Cakes &amp; Desserts</title>
<meta name="description" content="<?= $siteName ?> — handcrafted birthday cakes, wedding cakes, cupcakes, brownies, donuts & cookies. Order online, delivered fresh, straight to your door.">
<meta name="theme-color" content="#c9184a">

<?php if (!empty($settings['favicon'])): ?>
<link rel="icon" href="uploads/logo/<?= e($settings['favicon']) ?>">
<?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;0,9..144,700;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ================= LOADING SCREEN ================= -->
<div id="loader" class="loader" aria-hidden="true">
  <div class="loader__ring"><span class="loader__cupcake">🧁</span></div>
  <h1 class="loader__title"><?= $siteName ?></h1>
  <p class="loader__subtitle">Loading delicious treats...</p>
  <div class="loader__dots"><span></span><span></span><span></span></div>
</div>

<!-- ================= NAVIGATION ================= -->
<header class="nav" id="nav">
  <div class="nav__inner">
    <a href="#home" class="nav__logo">
      <?php if (!empty($settings['logo'])): ?>
        <img src="uploads/logo/<?= e($settings['logo']) ?>" alt="<?= $siteName ?>" style="height:32px;width:auto;border-radius:8px;">
      <?php else: ?>
        <span class="nav__logo-icon">🍰</span>
      <?php endif; ?>
      <span class="nav__logo-text"><?= $siteName ?></span>
    </a>

    <nav class="nav__menu" id="navMenu">
      <a href="#home" class="nav__link active">Home</a>
      <a href="#about" class="nav__link">About</a>
      <a href="#gallery" class="nav__link">Gallery</a>
      <a href="#products" class="nav__link">Products</a>
      <a href="#faq" class="nav__link">FAQ</a>
      <a href="#contact" class="nav__link">Contact</a>
    </nav>

    <div class="nav__actions">
      <button class="icon-btn" id="searchToggle" aria-label="Search products"><i class="fa-solid fa-magnifying-glass"></i></button>
      <button class="icon-btn" id="themeToggle" aria-label="Toggle dark mode"><i class="fa-solid fa-moon"></i></button>
      <button class="icon-btn cart-btn" id="cartToggle" aria-label="Open cart">
        <i class="fa-solid fa-bag-shopping"></i>
        <span class="cart-badge" id="cartBadge">0</span>
      </button>
      <a href="#products" class="btn btn--primary btn--sm nav__cta">Order Now</a>
      <button class="hamburger" id="hamburger" aria-label="Open menu"><span></span><span></span><span></span></button>
    </div>
  </div>

  <div class="search-bar" id="searchBar">
    <div class="search-bar__inner">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" id="searchInput" placeholder="Search for cakes, cupcakes, brownies...">
      <button id="searchClose" aria-label="Close search"><i class="fa-solid fa-xmark"></i></button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <nav class="mobile-menu__links">
    <a href="#home">Home</a><a href="#about">About</a><a href="#gallery">Gallery</a>
    <a href="#products">Products</a><a href="#faq">FAQ</a><a href="#contact">Contact</a>
  </nav>
  <div class="mobile-menu__social">
    <a href="<?= setting($settings, 'instagram_url', '#') ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
    <a href="<?= setting($settings, 'facebook_url', '#') ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
    <a href="<?= setting($settings, 'tiktok_url', '#') ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
  </div>
</div>

<!-- ================= HERO ================= -->
<section class="hero" id="home">
  <div class="hero__decor" aria-hidden="true">
    <span class="floaty floaty--1">🍓</span><span class="floaty floaty--2">🍒</span><span class="floaty floaty--3">✨</span>
    <span class="floaty floaty--4">🧁</span><span class="floaty floaty--5">🍰</span><span class="floaty floaty--6">✨</span>
  </div>

  <div class="hero__inner">
    <p class="hero__eyebrow"><i class="fa-solid fa-seedling"></i> Baked fresh, daily</p>
    <h1 class="hero__title"><?= setting($settings, 'hero_title', 'Cakes worth the celebration.') ?></h1>
    <p class="hero__desc"><?= setting($settings, 'hero_subtitle') ?></p>
    <div class="hero__actions">
      <a href="<?= setting($settings, 'hero_cta1_link', '#products') ?>" class="btn btn--primary btn--lg">
        <i class="fa-solid fa-cake-candles"></i> <?= setting($settings, 'hero_cta1_text', 'Order Now') ?>
      </a>
      <a href="<?= setting($settings, 'hero_cta2_link', '#menu') ?>" class="btn btn--outline btn--lg" id="viewMenuBtn">
        <i class="fa-solid fa-book-open"></i> <?= setting($settings, 'hero_cta2_text', 'View Menu') ?>
      </a>
    </div>
    <div class="hero__stats">
      <div class="hero__stat"><strong>5000+</strong><span>Cakes Delivered</span></div>
      <div class="hero__stat"><strong>4.9<i class="fa-solid fa-star"></i></strong><span>Customer Rating</span></div>
      <div class="hero__stat"><strong>100%</strong><span>Fresh Ingredients</span></div>
    </div>
  </div>

  <div class="hero__image">
    <div class="hero__image-glow"></div>
    <?php if (!empty($settings['hero_image'])): ?>
      <img src="uploads/hero/<?= e($settings['hero_image']) ?>" alt="Signature cake from <?= $siteName ?>" loading="eager">
    <?php else: ?>
      <img src="https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=900&q=80" alt="Signature cake" loading="eager">
    <?php endif; ?>
    <div class="hero__badge">
      <span class="hero__badge-ring"><i class="fa-solid fa-leaf"></i></span>
      <div><strong>Fresh Daily</strong><small>No preservatives</small></div>
    </div>
  </div>
</section>

<!-- ================= MARQUEE ================= -->
<div class="marquee">
  <div class="marquee__track">
    <?php
      $marqueeItems = $categories ?: [];
      $marqueeNames = array_map(fn($c) => $c['name'], $marqueeItems);
      $marqueeLoop  = array_merge($marqueeNames, $marqueeNames); // duplicate for seamless scroll
      foreach ($marqueeLoop as $name): ?>
        <span><?= e($name) ?></span><span>•</span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ================= ABOUT ================= -->
<section class="about" id="about">
  <div class="section-inner">
    <div class="about__grid">
      <div class="about__images">
        <img class="about__img about__img--1" src="uploads/about/customize cake.jpg" alt="Baker decorating a cake" loading="lazy">
        <?php if (!empty($settings['about_owner_image'])): ?>
          <img class="about__img about__img--2" src="uploads/about/<?= e($settings['about_owner_image']) ?>" alt="<?= setting($settings, 'about_owner_name', 'Owner') ?>" loading="lazy">
        <?php else: ?>
          <img class="about__img about__img--2" src="uploads/about/cookies.jpg" alt="Fresh pastries" loading="lazy">
        <?php endif; ?>
        <div class="about__exp-badge"><strong>6+</strong><span>Years of<br>Sweetness</span></div>
      </div>

      <div class="about__content">
        <p class="eyebrow">Our Story</p>
        <h2 class="section-title"><?= setting($settings, 'about_title', 'From one kitchen, to your celebrations.') ?></h2>
        <p class="about__text"><?= setting($settings, 'about_story') ?></p>

        <div class="about__timeline">
          <?php if (!empty($settings['about_owner_name'])): ?>
          <div class="timeline__item">
            <span class="timeline__dot"></span>
            <div><h4>Meet the Owner</h4><p><?= setting($settings, 'about_owner_name') ?></p></div>
          </div>
          <?php endif; ?>
          <div class="timeline__item">
            <span class="timeline__dot"></span>
            <div><h4>Our Mission</h4><p><?= setting($settings, 'about_mission') ?></p></div>
          </div>
          <div class="timeline__item">
            <span class="timeline__dot"></span>
            <div><h4>Our Vision</h4><p><?= setting($settings, 'about_vision') ?></p></div>
          </div>
        </div>

        <a href="#products" class="btn btn--primary">Explore Our Menu <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>

    <div class="love-grid">
      <div class="love-card glass"><i class="fa-solid fa-heart"></i><h4>Made With Love</h4><p>Every order handled personally, from batter to box.</p></div>
      <div class="love-card glass"><i class="fa-solid fa-wheat-awn"></i><h4>Real Ingredients</h4><p>Real butter, real cream — nothing artificial, ever.</p></div>
      <div class="love-card glass"><i class="fa-solid fa-palette"></i><h4>Fully Customizable</h4><p>Your flavor, your theme, your message — your cake.</p></div>
      <div class="love-card glass"><i class="fa-solid fa-truck-fast"></i><h4>On-Time, Every Time</h4><p>Delivered fresh, right when you need it most.</p></div>
    </div>
  </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="why" id="why">
  <div class="section-inner">
    <p class="eyebrow eyebrow--center">The <?= $siteName ?> Difference</p>
    <h2 class="section-title section-title--center">Why customers keep coming back</h2>
    <div class="why__grid">
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-leaf"></i></div><h4>Fresh Ingredients</h4><p>Sourced daily — nothing sits in storage waiting to go stale.</p></div>
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-gem"></i></div><h4>Premium Quality</h4><p>Belgian chocolate, real dairy, zero shortcuts.</p></div>
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-pen-ruler"></i></div><h4>Custom Designs</h4><p>From simple elegance to full themed showstoppers.</p></div>
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-truck-fast"></i></div><h4>Fast Delivery</h4><p>Same-day options available across the city.</p></div>
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-tags"></i></div><h4>Affordable Prices</h4><p>Premium taste, honest pricing — no hidden costs.</p></div>
      <div class="why__card"><div class="why__icon"><i class="fa-solid fa-thumbs-up"></i></div><h4>Customer Satisfaction</h4><p>Thousands of happy celebrations and counting.</p></div>
    </div>
  </div>
</section>

<!-- ================= GALLERY ================= -->
<section class="gallery" id="gallery">
  <div class="section-inner">
    <p class="eyebrow eyebrow--center">Sweet Moments</p>
    <h2 class="section-title section-title--center">Our Gallery</h2>
    <p class="section-desc section-desc--center">A little taste of what leaves our kitchen every day.</p>
    <div class="gallery__grid" id="galleryGrid">
      <?php foreach ($gallery as $i => $g): ?>
        <div class="gallery__item reveal" style="transition-delay:<?= ($i % 4) * 0.05 ?>s" data-index="<?= $i ?>">
          <img src="uploads/gallery/<?= e($g['image']) ?>" alt="<?= e($g['caption']) ?>" loading="lazy">
          <div class="gallery__overlay"><span><?= e($g['caption']) ?></span></div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($gallery)): ?>
        <p style="color:var(--color-text-soft);">No gallery images yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox">
  <button class="lightbox__close" id="lightboxClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <button class="lightbox__nav lightbox__nav--prev" id="lightboxPrev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
  <img src="" alt="" id="lightboxImg">
  <button class="lightbox__nav lightbox__nav--next" id="lightboxNext" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
</div>

<!-- ================= PRODUCTS ================= -->
<section class="products" id="products">
  <div class="section-inner" id="menu">
    <p class="eyebrow eyebrow--center">Our Menu</p>
    <h2 class="section-title section-title--center">Handpicked, Handmade Favorites</h2>
    <p class="section-desc section-desc--center">Every category, freshly baked to order.</p>

    <div class="filter-tabs" id="filterTabs">
      <button class="filter-tab active" data-filter="all">All</button>
      <?php foreach ($categories as $cat): ?>
        <button class="filter-tab" data-filter="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="products__grid" id="productsGrid"><!-- Populated by JS from PRODUCTS_DATA --></div>
    <p class="products__empty" id="productsEmpty" hidden>No treats match your search — try another keyword 🍰</p>
  </div>
</section>

<!-- ================= TESTIMONIALS (static — see note) ================= -->
<section class="testimonials" id="testimonials">
  <div class="section-inner">
    <p class="eyebrow eyebrow--center">Kind Words</p>
    <h2 class="section-title section-title--center">Loved by our customers</h2>
    <div class="testimonial-carousel">
      <div class="testimonial-track" id="testimonialTrack"></div>
      <div class="testimonial-dots" id="testimonialDots"></div>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="faq" id="faq">
  <div class="section-inner section-inner--narrow">
    <p class="eyebrow eyebrow--center">Good to Know</p>
    <h2 class="section-title section-title--center">Frequently Asked Questions</h2>
    <div class="accordion" id="accordion">
      <?php foreach ($faqs as $faq): ?>
        <div class="accordion__item">
          <button class="accordion__head"><span><?= e($faq['question']) ?></span><i class="fa-solid fa-plus"></i></button>
          <div class="accordion__body"><p><?= e($faq['answer']) ?></p></div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($faqs)): ?><p style="color:var(--color-text-soft);text-align:center;">No FAQs yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section class="contact" id="contact">
  <div class="section-inner">
    <p class="eyebrow eyebrow--center">Get In Touch</p>
    <h2 class="section-title section-title--center">We'd Love to Hear From You</h2>
    <div class="contact__grid">
      <div class="contact__info glass">
        <div class="contact__row"><i class="fa-brands fa-whatsapp"></i><div><strong>WhatsApp</strong><span>+<?= setting($settings, 'whatsapp_number') ?></span></div></div>
        <div class="contact__row"><i class="fa-solid fa-phone"></i><div><strong>Phone</strong><span><?= setting($settings, 'phone_number') ?></span></div></div>
        <div class="contact__row"><i class="fa-solid fa-envelope"></i><div><strong>Email</strong><span><?= setting($settings, 'email') ?></span></div></div>
        <div class="contact__row"><i class="fa-solid fa-location-dot"></i><div><strong>Address</strong><span><?= setting($settings, 'address') ?></span></div></div>
        <div class="contact__row"><i class="fa-solid fa-clock"></i><div><strong>Business Hours</strong><span><?= setting($settings, 'business_hours') ?></span></div></div>
        <div class="contact__socials">
          <a href="<?= setting($settings, 'instagram_url', '#') ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="<?= setting($settings, 'facebook_url', '#') ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
          <a href="<?= setting($settings, 'tiktok_url', '#') ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
        </div>
      </div>
      <div class="contact__map glass">
        <?php if (!empty($settings['google_maps_link'])): ?>
          <iframe src="<?= e($settings['google_maps_link']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?= $siteName ?> Location"></iframe>
        <?php else: ?>
          <div style="display:flex;align-items:center;justify-content:center;height:100%;min-height:380px;color:var(--color-text-faint);">Map not configured yet</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="section-inner footer__grid">
    <div class="footer__brand">
      <a href="#home" class="nav__logo">
        <span class="nav__logo-icon">🍰</span>
        <span class="nav__logo-text" style="color:#fff;"><?= $siteName ?></span>
      </a>
      <p><?= setting($settings, 'footer_text') ?></p>
      <div class="footer__socials">
        <a href="<?= setting($settings, 'instagram_url', '#') ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="<?= setting($settings, 'facebook_url', '#') ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
        <a href="<?= setting($settings, 'tiktok_url', '#') ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
      </div>
    </div>
    <div class="footer__col"><h4>Quick Links</h4><a href="#about">About</a><a href="#gallery">Gallery</a><a href="#products">Products</a><a href="#faq">FAQ</a><a href="#contact">Contact</a></div>
    <div class="footer__col"><h4>Legal</h4><a href="#" id="privacyLink">Privacy Policy</a><a href="#" id="refundLink">Refund Policy</a><a href="#" id="termsLink">Terms of Service</a></div>
    <div class="footer__col footer__newsletter">
      <h4>Newsletter</h4><p>Get sweet updates & offers.</p>
      <form class="newsletter-form" id="newsletterForm"><input type="email" placeholder="Your email" required><button type="submit" aria-label="Subscribe"><i class="fa-solid fa-paper-plane"></i></button></form>
    </div>
  </div>
  <div class="footer__bottom">
    <p>&copy; <span id="year"></span> <?= setting($settings, 'copyright_text', $siteName . '. All rights reserved.') ?></p>
    <p class="footer__credit">Crafted with <i class="fa-solid fa-heart"></i> for cake lovers everywhere.</p>
  </div>
</footer>

<div class="policy-modal" id="policyModal">
  <div class="policy-modal__box glass">
    <button class="policy-modal__close" id="policyModalClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <h3 id="policyModalTitle">Title</h3>
    <div id="policyModalBody"></div>
  </div>
</div>

<!-- ================= CART DRAWER ================= -->
<div class="cart-overlay" id="cartOverlay"></div>
<aside class="cart-drawer" id="cartDrawer">
  <div class="cart-drawer__header"><h3><i class="fa-solid fa-bag-shopping"></i> Your Cart</h3><button id="cartClose" aria-label="Close cart"><i class="fa-solid fa-xmark"></i></button></div>
  <div class="cart-drawer__items" id="cartItems"></div>
  <div class="cart-drawer__empty" id="cartEmpty"><span>🧁</span><p>Your cart is empty</p><a href="#products" class="btn btn--primary btn--sm" id="cartEmptyBtn">Browse Menu</a></div>
  <div class="cart-drawer__footer" id="cartFooter">
    <div class="cart-drawer__row"><span>Subtotal</span><strong id="cartSubtotal">Rs. 0</strong></div>
    <div class="cart-drawer__row cart-drawer__row--total"><span>Total</span><strong id="cartTotal">Rs. 0</strong></div>
    <button class="btn btn--primary btn--block" id="checkoutBtn">Proceed to Checkout <i class="fa-solid fa-arrow-right"></i></button>
  </div>
</aside>

<!-- ================= CHECKOUT MODAL ================= -->
<div class="checkout-overlay" id="checkoutOverlay"></div>
<div class="checkout-modal" id="checkoutModal">
  <div class="checkout-modal__header"><h3><i class="fa-solid fa-cake-candles"></i> Complete Your Order</h3><button id="checkoutClose" aria-label="Close checkout"><i class="fa-solid fa-xmark"></i></button></div>
  <form class="checkout-form" id="checkoutForm">
    <div class="form-group"><label for="custName">Full Name *</label><input type="text" id="custName" required placeholder="e.g. Ayesha Khan"></div>
    <div class="form-row">
      <div class="form-group"><label for="custPhone">Phone Number *</label><input type="tel" id="custPhone" required placeholder="03XX-XXXXXXX"></div>
      <div class="form-group"><label for="custEmail">Email (Optional)</label><input type="email" id="custEmail" placeholder="you@email.com"></div>
    </div>
    <div class="form-group"><label for="custAddress">Delivery Address *</label><textarea id="custAddress" required rows="2" placeholder="House #, Street, Area, City"></textarea></div>
    <div class="form-row">
      <div class="form-group"><label for="deliveryDate">Delivery Date *</label><input type="date" id="deliveryDate" required></div>
      <div class="form-group">
        <label for="deliveryTime">Preferred Time *</label>
        <select id="deliveryTime" required>
          <option value="">Select time</option>
          <option value="Morning (9AM - 12PM)">Morning (9AM – 12PM)</option>
          <option value="Afternoon (12PM - 4PM)">Afternoon (12PM – 4PM)</option>
          <option value="Evening (4PM - 8PM)">Evening (4PM – 8PM)</option>
          <option value="Night (8PM - 11PM)">Night (8PM – 11PM)</option>
        </select>
      </div>
    </div>
    <div class="form-group"><label for="cakeMessage">Cake Message</label><input type="text" id="cakeMessage" placeholder="e.g. Happy Birthday Sara!"></div>
    <div class="form-group"><label for="specialInstructions">Special Instructions</label><textarea id="specialInstructions" rows="2" placeholder="Allergies, theme colors, design notes..."></textarea></div>
    <div class="checkout-summary" id="checkoutSummary"></div>
    <button type="submit" class="btn btn--primary btn--block btn--lg"><i class="fa-brands fa-whatsapp"></i> Send Order via WhatsApp</button>
  </form>
</div>

<div class="toast" id="toast"></div>

<a href="https://wa.me/<?= setting($settings, 'whatsapp_number', '923001234567') ?>" target="_blank" rel="noopener" class="float-btn float-btn--whatsapp" id="floatWhatsapp" aria-label="Chat on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
<button class="float-btn float-btn--top" id="scrollTop" aria-label="Scroll to top"><i class="fa-solid fa-arrow-up"></i></button>

<script>
  /* ============================================================
     DYNAMIC DATA INJECTED FROM DATABASE (via PHP)
     These replace the old static data/products.js — same shape,
     so assets/js/app.js works unchanged.
     ============================================================ */
  const SITE_SETTINGS = <?= json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS) ?>;

  const PRODUCTS = <?php
    $jsProducts = array_map(function ($p) {
        return [
            'id'            => (string) $p['id'],
            'name'          => $p['name'],
            'category'      => '', // filled below using slug lookup
            'category_id'   => (int) $p['category_id'],
            'categoryLabel' => $p['category_name'],
            'price'         => (float) $p['price'],
            'image'         => 'uploads/products/' . $p['image'],
            'description'   => $p['description'],
            'weights'       => $p['weights'] ? array_map('trim', explode(',', $p['weights'])) : ['Standard'],
            'badge'         => $p['stock_status'] === 'out_of_stock' ? 'Out of Stock' : ($p['badge'] ?: null),
            'outOfStock'    => $p['stock_status'] === 'out_of_stock',
        ];
    }, $products);

    // Attach category slug (used by the filter tabs' data-filter attribute)
    $slugById = [];
    foreach ($categories as $c) { $slugById[$c['id']] = $c['slug']; }
    foreach ($jsProducts as &$jp) { $jp['category'] = $slugById[$jp['category_id']] ?? ''; }
    unset($jp);

    echo json_encode($jsProducts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS);
  ?>;

  const GALLERY = <?php
    echo json_encode(array_map(fn($g) => [
        'img'     => 'uploads/gallery/' . $g['image'],
        'caption' => $g['caption'],
    ], $gallery), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS);
  ?>;

  /* Testimonials remain curated content (not admin-managed in this version) */
  const TESTIMONIALS = [
    { name: "Ayesha Raza", photo: "https://randomuser.me/api/portraits/women/32.jpg", rating: 5, text: "The birthday cake for my daughter was absolutely stunning — tasted even better than it looked." },
    { name: "Bilal Ahmed", photo: "https://randomuser.me/api/portraits/men/45.jpg", rating: 5, text: "Ordered a custom themed cake for my son's birthday. The design matched exactly what I asked for." },
    { name: "Sana Malik", photo: "https://randomuser.me/api/portraits/women/68.jpg", rating: 5, text: "Our wedding cake was the centerpiece of the whole event. Elegant, delicious, and on time." }
  ];
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
