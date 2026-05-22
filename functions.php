<?php
/**
 * HelixPrimer Theme — functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ──────────────────────────────────────────
   THEME SETUP
────────────────────────────────────────── */
function helixprimer_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'helixprimer' ),
    ) );
}
add_action( 'after_setup_theme', 'helixprimer_setup' );

/* ──────────────────────────────────────────
   ENQUEUE ASSETS
────────────────────────────────────────── */
function helixprimer_enqueue_assets() {

    wp_enqueue_style(
        'helixprimer-style',
        get_stylesheet_uri(),
        array(),
        '1.0.4'
    );

    wp_enqueue_script(
        'helixprimer-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0.4',
        true
    );

    wp_localize_script(
        'helixprimer-main',
        'helixprimerAjax',
        array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'helixprimer_contact_nonce' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'helixprimer_enqueue_assets' );

/* ──────────────────────────────────────────
   CONTACT FORM AJAX HANDLER
────────────────────────────────────────── */
function helixprimer_contact_handler() {

    check_ajax_referer( 'helixprimer_contact_nonce', 'nonce' );

    $name      = sanitize_text_field( isset( $_POST['contact_name'] ) ? $_POST['contact_name'] : '' );
    $institusi = sanitize_text_field( isset( $_POST['institusi'] ) ? $_POST['institusi'] : '' );
    $email     = sanitize_email( isset( $_POST['contact_email'] ) ? $_POST['contact_email'] : '' );
    $layanan   = sanitize_text_field( isset( $_POST['layanan'] ) ? $_POST['layanan'] : '' );
    $pesan     = sanitize_textarea_field( isset( $_POST['pesan'] ) ? $_POST['pesan'] : '' );

    if ( empty( $name ) || empty( $email ) || empty( $pesan ) ) {

        wp_send_json_error( array(
            'message' => 'Harap lengkapi semua field yang diperlukan.'
        ) );

        return;
    }

    if ( ! is_email( $email ) ) {

        wp_send_json_error( array(
            'message' => 'Format email tidak valid.'
        ) );

        return;
    }

    /*
     * GANTI EMAIL TUJUAN DI SINI
     */
    $to = 'support@helixprimer.com';

    $subject = 'Pesan Baru dari Website HelixPrimer';

    $body = "
Nama Lengkap:
{$name}

Institusi:
{$institusi}

Email:
{$email}

Jenis Layanan:
{$layanan}

Pesan:
{$pesan}
";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {

        wp_send_json_success( array(
            'message' => 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda.'
        ) );

    } else {

        wp_send_json_error( array(
            'message' => 'Gagal mengirim pesan. Silakan coba lagi.'
        ) );
    }

    wp_die();
}

add_action( 'wp_ajax_helixprimer_contact', 'helixprimer_contact_handler' );
add_action( 'wp_ajax_nopriv_helixprimer_contact', 'helixprimer_contact_handler' );