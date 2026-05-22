<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="HelixPrimer – Trusted Molecular Solutions for Research, Diagnostics, and Biotechnology. Layanan desain primer berbasis In-Silico yang akurat dan spesifik.">
<?php wp_head(); /* WAJIB — ini yang load style.css */ ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="hp-header">
  <nav class="hp-nav" aria-label="Navigasi Utama">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hp-logo">
      <?php
      $logo_path = get_template_directory_uri() . '/assets/images/logo.png';
      ?>
      <img src="<?php echo esc_url( $logo_path ); ?>"
           alt="<?php bloginfo( 'name' ); ?>"
           class="hp-logo-img"
           onerror="this.style.display='none'"
      />
      <span class="hp-logo-text">Helix<em>Primer</em></span>
    </a>

    <!-- Nav links -->
    <ul class="hp-nav-links" id="hp-nav-links">
      <li><a href="#hp-about">Tentang Kami</a></li>
      <li><a href="#hp-services">Layanan</a></li>
      <li><a href="#hp-commitment">Komitmen</a></li>
      <li><a href="#hp-clients">Klien</a></li>
      <li><a href="#hp-contact">Kontak</a></li>
    </ul>

    <!-- CTA -->
    <a href="https://wa.me/6285121110872" target="_blank" rel="noopener noreferrer" class="hp-nav-cta">
      Konsultasi Gratis
    </a>

    <!-- Mobile toggle -->
    <button class="hp-nav-toggle" id="hp-nav-toggle" aria-label="Buka Menu" aria-expanded="false">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
           stroke="#1f3a5f" stroke-width="2.2" stroke-linecap="round">
        <line x1="3" y1="6"  x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>

  </nav>
</header>
