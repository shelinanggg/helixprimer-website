# HelixPrimer WordPress Theme v1.1

## Struktur File
```
helixprimer-theme/
├── style.css          ← Theme header + semua CSS + @import Google Fonts
├── functions.php      ← Setup, enqueue CSS & JS, AJAX handler
├── header.php         ← Navbar (termasuk wp_head — WAJIB untuk load CSS)
├── footer.php         ← CTA strip + footer (termasuk wp_footer — WAJIB untuk load JS)
├── front-page.php     ← Template homepage utama
├── index.php          ← Template fallback
├── js/
│   └── main.js        ← Scroll reveal, nav mobile, AJAX contact form
└── assets/
    └── images/
        ├── logo.png          ← Taruh logo HelixPrimer PNG di sini
        ├── hero-image.jpg    ← Foto hero section (rasio 4:3)
        └── about-image.jpg   ← Foto about section (rasio 5:4)
```

## Cara Install

1. Upload ZIP via **WP Admin → Appearance → Themes → Add New → Upload Theme**
2. Aktifkan tema "HelixPrimer"
3. **Settings → Reading → Homepage displays: A static page**
   - Buat halaman baru bernama "Home"
   - Set sebagai "Homepage"
4. Taruh gambar di: `wp-content/themes/helixprimer-theme/assets/images/`
   - `logo.png` (logo HelixPrimer yang sudah ada)
   - `hero-image.png`
   - `about-image.gif`

## Kenapa CSS Tidak Muncul Sebelumnya?

Masalah umum WordPress theme:
- `wp_head()` di header.php **wajib ada** agar style.css ter-enqueue
- `wp_footer()` di footer.php **wajib ada** agar JS ter-load
- Semua class CSS menggunakan prefix `hp-` untuk menghindari konflik dengan plugin

## Color Palette

| Nama       | Hex       |
|------------|-----------|
| Primary    | #1f3a5f   |
| Secondary  | #2ca6a4   |
| Teal       | #6cc2aa   |
| Green      | #6cc24a   |
| Orange     | #f28c28   |
| Light Blue | #5bc0eb   |
