<!-- ══════════════════════════════════════
     CTA STRIP
══════════════════════════════════════ -->
<section id="hp-cta">
  <div class="hp-container">
    <h2>Siap Memulai Proyek Riset Anda?</h2>
    <p>Konsultasikan kebutuhan desain primer Anda bersama tim ahli HelixPrimer secara gratis.</p>
    <a href="https://wa.me/6285121110872"
       target="_blank" rel="noopener noreferrer"
       class="hp-btn-white">
      Konsultasi via WhatsApp
    </a>
  </div>
</section>

<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer id="hp-footer">
  <div class="hp-container">
    <div class="hp-footer-top">

      <!-- Brand -->
      <div class="hp-footer-brand">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo.png"
             alt="<?php bloginfo( 'name' ); ?>"
             onerror="this.style.display='none'" />
        <div class="hp-footer-brand-name">Helix<em>Primer</em></div>
        <p>Trusted Molecular Solutions for Research, Diagnostics, and Biotechnology.</p>
      </div>

      <!-- Layanan -->
      <div class="hp-footer-col">
        <h4>Layanan</h4>
        <ul>
          <li><a href="#hp-services">PCR Conventional</a></li>
          <li><a href="#hp-services">qPCR / Real-Time PCR</a></li>
          <li><a href="#hp-services">Sanger Sequencing</a></li>
          <li><a href="#hp-services">Kontrol Positif Sintetik</a></li>
        </ul>
      </div>

      <!-- Perusahaan -->
      <div class="hp-footer-col">
        <h4>Perusahaan</h4>
        <ul>
          <li><a href="#hp-about">Tentang Kami</a></li>
          <li><a href="#hp-vismis">Visi &amp; Misi</a></li>
          <li><a href="#hp-commitment">Komitmen</a></li>
          <li><a href="#hp-clients">Klien</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div class="hp-footer-col">
        <h4>Kontak</h4>
        <ul>
          <li><a href="https://wa.me/6285121110872">+62 851-2111-0872</a></li>
          <li><a href="mailto:support@helixprimer.com">support@helixprimer.com</a></li>
          <li><a href="#hp-contact">Jl. Green Lake City Boulevard, Tangerang</a></li>
        </ul>
      </div>

    </div><!-- .hp-footer-top -->

    <div class="hp-footer-bottom">
      <span>&copy; <?php echo date( 'Y' ); ?> HelixPrimer. All rights reserved.</span>
      <span>Layanan berbasis In-Silico &middot; Tidak ada pengujian wet-lab</span>
    </div>
  </div>
</footer>

<?php wp_footer(); /* WAJIB — ini yang load main.js */ ?>
</body>
</html>
