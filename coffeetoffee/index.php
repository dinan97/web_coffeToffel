<?php
$pageTitle = 'Beranda - Coffee Toffee';
include __DIR__ . '/includes/header.php';
?>
<section class="hero" style="background-image: url('assets/images/hero.svg')">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <h1>Rasakan Kopi & Toffee Terbaik</h1>
    <p class="lead">Dari biji pilihan menuju rasa yang hangat dan penuh cerita.</p>
    <div class="hero-ctas">
      <a href="#produk" class="btn btn-primary">Lihat Produk</a>
      <a href="#kontak" class="btn btn-outline">Hubungi Kami</a>
    </div>
  </div>
</section>

<section id="produk" class="products container">
  <h2>Produk Unggulan</h2>
  <div class="product-grid">
    <article class="product">
      <img src="assets/images/kopi-arabika-blend-v2.jpeg" alt="Kopi Arabika Blend" loading="lazy">
      <div class="product-body">
        <h3>Kopi Arabika Blend</h3>
        <p class="muted">200g - Rp 85.000</p>
        <p>Rasa seimbang, aroma cokelat & karamel.</p>
        <a href="#" class="btn btn-icon" aria-label="Beli Kopi Arabika Blend" title="Beli Kopi Arabika Blend">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="9" cy="20" r="1"></circle><circle cx="20" cy="20" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h8.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
          <span class="sr-only">Beli</span>
        </a>
      </div>
    </article>
    <article class="product">
      <img src="assets/images/toffee-handmade-v1.jpg" alt="Toffee Handmade" loading="lazy">
      <div class="product-body">
        <h3>Toffee Handmade</h3>
        <p class="muted">150g - Rp 45.000</p>
        <p>Manis lembut dengan tekstur kenyal.</p>
        <a href="#" class="btn btn-icon" aria-label="Beli Toffee Handmade" title="Beli Toffee Handmade">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="9" cy="20" r="1"></circle><circle cx="20" cy="20" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h8.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
          <span class="sr-only">Beli</span>
        </a>
      </div>
    </article>
  </div>
</section>

<section id="tentang" class="about container">
  <h2>Tentang Coffee Toffee</h2>
  <p>Kami adalah produsen kopi dan toffee lokal yang mengutamakan kualitas dan cerita di balik setiap produk. Dibuat dengan bahan pilihan dan proses yang teliti.</p>
</section>

<section id="kontak" class="contact container">
  <h2>Kontak</h2>
  <p>Untuk pemesanan, hubungi kami di <a href="mailto:info@coffeetoffee.co.id">info@coffeetoffee.co.id</a>.</p>
</section>

<?php include __DIR__ . '/includes/footer.php';
