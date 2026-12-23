<?php
/**
 * Valutazioni Logopedia — Portale.
 *
 * WordPress usa questo file per ogni richiesta pubblica del tema (homepage,
 * pagine, articoli, ricerche, archivi, indirizzi non trovati):
 *
 * - visitatore non collegato: mostra il portale di accesso (portale.php) con
 *   i moduli Accedi / Registrati;
 * - logopedista collegato: mostra la sua area privata, cioè l'app DDE-2 · MT · BDE-2
 *   (cartella app/ del tema) a tutto schermo sotto una barra con il nome
 *   dell'account e il collegamento «Esci».
 *
 * Feed, robots.txt, mappa del sito, API REST, pagina di accesso di WordPress
 * e bacheca non passano da questo file e restano quelli di WordPress.
 *
 * @package valutazioni-logopedia-tema
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

nocache_headers();
header( 'Content-Type: text/html; charset=utf-8' );
header( 'X-Robots-Tag: noindex, nofollow' );

$vl_theme   = wp_get_theme();
$vl_version = $vl_theme->get( 'Version' );
$vl_base    = get_template_directory_uri() . '/app/';
$vl_icon    = $vl_base . 'icons/icon-192.png';
$vl_css     = get_template_directory_uri() . '/portale.css?v=' . rawurlencode( $vl_version );
$vl_title   = 'DDE-2, Prove MT e BDE-2, correzione clinica';

if ( ! is_user_logged_in() ) {
	// ---------------- Portale di accesso (ospiti) ----------------
	$vl_vista  = ( isset( $_GET['vl'] ) && 'registrati' === $_GET['vl'] ) ? 'registrati' : 'accedi';
	$vl_errore = '';
	if ( isset( $_GET['vl_err'] ) ) {
		$vl_codice = sanitize_key( wp_unslash( $_GET['vl_err'] ) );
		$vl_testo  = vl_tema_messaggi_errore();
		if ( isset( $vl_testo[ $vl_codice ] ) ) {
			$vl_errore = $vl_testo[ $vl_codice ];
		}
	}
	include __DIR__ . '/portale.php';
	return;
}

// ---------------- Area privata (logopedista collegato) ----------------
$vl_user  = wp_get_current_user();
$vl_scope = vl_tema_scope_account( $vl_user );
$vl_app   = add_query_arg(
	array(
		'v' => $vl_version,
		'u' => $vl_scope,
	),
	$vl_base . 'index.php'
);
status_header( 200 );
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#131F3B">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?php echo esc_url( $vl_icon ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( $vl_css ); ?>">
<title>Area privata · <?php echo esc_html( $vl_title ); ?></title>
</head>
<body class="vl-app-page">
<div class="vl-shell">
	<div class="vl-account">
		<span class="vl-account-name">
			<span class="vl-account-tile" aria-hidden="true">Aa</span>
			<span class="vl-account-text">Area privata di <strong><?php echo esc_html( $vl_user->display_name ); ?></strong></span>
		</span>
		<a class="vl-logout" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">Esci</a>
	</div>
	<div class="vl-site-app">
		<iframe src="<?php echo esc_url( $vl_app ); ?>" title="<?php echo esc_attr( $vl_title ); ?>" allowfullscreen></iframe>
	</div>
</div>
</body>
</html>
