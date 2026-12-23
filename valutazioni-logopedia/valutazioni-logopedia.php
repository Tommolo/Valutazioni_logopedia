<?php
/**
 * Plugin Name:       Valutazioni Logopedia
 * Description:       DDE-2, Prove MT (anche superiori: Avanzate-3-Clinica e MT 16-19) e BDE-2, correzione clinica di lettura, scrittura e calcolo. Inserisce l'app nel sito con il shortcode <code>[valutazioni_logopedia]</code>.
 * Version:           1.7.2
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       valutazioni-logopedia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VALUTAZIONI_LOGOPEDIA_VERSION', '1.7.2' );

/**
 * Indirizzo dell'app web inclusa nel plugin (cartella app/).
 *
 * @return string URL assoluto di app/index.html.
 */
function valutazioni_logopedia_app_url() {
	return plugins_url( 'app/index.html', __FILE__ );
}

/**
 * Normalizza l'attributo height: accetta un numero (interpretato in px) o una
 * lunghezza CSS tra px, em, rem, vh, svh, dvh e %. Qualunque altro valore viene
 * scartato e si usa l'altezza predefinita del foglio di stile.
 *
 * @param string $height Valore dell'attributo height.
 * @return string Lunghezza CSS valida, oppure stringa vuota.
 */
function valutazioni_logopedia_sanitize_height( $height ) {
	$height = trim( (string) $height );
	if ( '' === $height ) {
		return '';
	}
	if ( preg_match( '/^\d{1,4}(\.\d{1,2})?$/', $height ) ) {
		$height .= 'px';
	}
	if ( ! preg_match( '/^\d{1,4}(\.\d{1,2})?(px|em|rem|vh|svh|dvh|%)$/', $height ) ) {
		return '';
	}
	return $height;
}

/**
 * Foglietto di stile dell'incorporamento: viene stampato una sola volta per
 * richiesta, accanto al primo shortcode.
 *
 * @return string
 */
function valutazioni_logopedia_inline_css() {
	return <<<'CSS'
.vl-embed{position:relative;margin:1.5em 0}
.vl-embed iframe.vl-embed__frame{display:block;width:100%;height:88vh;min-height:640px;border:0;border-radius:18px;background:#EFF2F7;box-shadow:0 1px 2px rgba(19,31,59,.10),0 22px 48px -24px rgba(19,31,59,.45)}
.vl-embed.vl-embed--fullscreen{position:fixed;top:0;right:0;bottom:0;left:0;z-index:99990;margin:0 !important;max-width:none !important;border-radius:0}
.vl-embed.vl-embed--fullscreen iframe.vl-embed__frame{width:100%;height:100%;min-height:0;border-radius:0;box-shadow:none}
body.admin-bar .vl-embed--fullscreen{top:32px}
body:has(.vl-embed--fullscreen){overflow:hidden}
@media screen and (max-width:782px){body.admin-bar .vl-embed--fullscreen{top:46px}}
@media (max-width:760px){.vl-embed iframe.vl-embed__frame{height:86vh;min-height:560px;border-radius:14px}}
CSS;
}

/**
 * Shortcode [valutazioni_logopedia].
 *
 * Attributi:
 *   height      altezza del riquadro (es. 900px, 80vh); predefinita 88vh, minimo 640px.
 *   align       "wide" o "full": chiede al tema la larghezza larga o piena, come i
 *               blocchi con allineamento largo / a tutta larghezza.
 *   fullscreen  "si" per far occupare all'app tutto lo schermo, sopra intestazione
 *               e piè di pagina del tema (per usarla come homepage del sito).
 *   title       titolo del riquadro per l'accessibilità.
 *
 * @param array  $atts    Attributi del shortcode.
 * @param string $content Contenuto racchiuso (non usato).
 * @param string $tag     Nome del shortcode.
 * @return string HTML.
 */
function valutazioni_logopedia_shortcode( $atts, $content = null, $tag = '' ) {
	$atts = shortcode_atts(
		array(
			'height'     => '',
			'title'      => 'DDE-2, Prove MT e BDE-2, correzione clinica',
			'align'      => '',
			'fullscreen' => 'no',
		),
		$atts,
		'valutazioni_logopedia'
	);

	static $style_stampato = false;

	$url        = add_query_arg( 'v', VALUTAZIONI_LOGOPEDIA_VERSION, valutazioni_logopedia_app_url() );
	$height     = valutazioni_logopedia_sanitize_height( $atts['height'] );
	$align      = strtolower( trim( (string) $atts['align'] ) );
	$fullscreen = in_array( strtolower( trim( (string) $atts['fullscreen'] ) ), array( '1', 'on', 'si', 'sì', 'yes', 'true' ), true );
	$classi     = 'vl-embed';
	if ( in_array( $align, array( 'full', 'wide' ), true ) ) {
		$classi .= ' align' . $align;
	}
	if ( $fullscreen ) {
		$classi .= ' vl-embed--fullscreen';
	}

	$title = trim( wp_strip_all_tags( (string) $atts['title'] ) );
	if ( '' === $title ) {
		$title = 'DDE-2, Prove MT e BDE-2, correzione clinica';
	}

	$style_attr = '';
	if ( '' !== $height && ! $fullscreen ) {
		$style_attr = ' style="height:' . esc_attr( $height ) . ';min-height:0"';
	}

	$html = '';
	if ( ! $style_stampato ) {
		$html          .= '<style id="valutazioni-logopedia-css">' . valutazioni_logopedia_inline_css() . "</style>\n";
		$style_stampato = true;
	}

	$html .= '<div class="' . esc_attr( $classi ) . '">';
	$html .= '<iframe class="vl-embed__frame" src="' . esc_url( $url ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allowfullscreen' . $style_attr . '></iframe>';
	$html .= '</div>';

	return $html;
}
add_shortcode( 'valutazioni_logopedia', 'valutazioni_logopedia_shortcode' );

/**
 * Indica se è attiva la modalità «solo app» (tutto il sito mostra l'app) per
 * la richiesta corrente.
 *
 * @return bool
 */
function valutazioni_logopedia_site_mode() {
	if ( '1' !== (string) get_option( 'valutazioni_logopedia_sito_app', '0' ) ) {
		return false;
	}
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() || is_favicon() || is_trackback() || is_preview() || is_customize_preview() ) {
		return false;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return false;
	}
	if ( '' !== (string) get_query_var( 'sitemap' ) ) {
		return false;
	}
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
	return ( 'GET' === $method || 'HEAD' === $method );
}

/**
 * Modalità «solo app»: qualunque indirizzo pubblico del sito mostra soltanto
 * l'app a tutto schermo, senza il tema (bacheca, login, REST, feed, robots e
 * sitemap restano quelli di WordPress).
 */
function valutazioni_logopedia_render_site_app() {
	if ( ! valutazioni_logopedia_site_mode() ) {
		return;
	}
	$app_url = add_query_arg( 'v', VALUTAZIONI_LOGOPEDIA_VERSION, valutazioni_logopedia_app_url() );
	$icon    = plugins_url( 'app/icons/icon-192.png', __FILE__ );
	$title   = 'DDE-2, Prove MT e BDE-2, correzione clinica';
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#131F3B">
<link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">
<link rel="icon" href="<?php echo esc_url( $icon ); ?>">
<title><?php echo esc_html( $title ); ?></title>
<style>html,body{height:100%;margin:0;background:#EFF2F7;overflow:hidden}.vl-site-app{position:fixed;top:0;right:0;bottom:0;left:0}.vl-site-app iframe{display:block;width:100%;height:100%;border:0;background:#EFF2F7}</style>
</head>
<body>
<div class="vl-site-app"><iframe src="<?php echo esc_url( $app_url ); ?>" title="<?php echo esc_attr( $title ); ?>" allowfullscreen></iframe></div>
</body>
</html>
	<?php
	exit;
}
add_action( 'template_redirect', 'valutazioni_logopedia_render_site_app', 1 );

/**
 * Salva l'impostazione «solo app» inviata dal modulo della pagina Istruzioni.
 */
function valutazioni_logopedia_salva_impostazioni() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Non hai i permessi per modificare questa impostazione.', 'valutazioni-logopedia' ) );
	}
	check_admin_referer( 'valutazioni_logopedia_salva' );
	update_option( 'valutazioni_logopedia_sito_app', empty( $_POST['sito_app'] ) ? '0' : '1' );
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'          => 'valutazioni-logopedia',
				'vl-aggiornato' => '1',
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_valutazioni_logopedia_salva', 'valutazioni_logopedia_salva_impostazioni' );

/**
 * Voce di menu in Impostazioni → Valutazioni Logopedia.
 */
function valutazioni_logopedia_admin_menu() {
	add_options_page(
		'Valutazioni Logopedia',
		'Valutazioni Logopedia',
		'manage_options',
		'valutazioni-logopedia',
		'valutazioni_logopedia_admin_page'
	);
}
add_action( 'admin_menu', 'valutazioni_logopedia_admin_menu' );

/**
 * Pagina con le istruzioni d'uso del shortcode.
 */
function valutazioni_logopedia_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$app_url = valutazioni_logopedia_app_url();
	?>
	<div class="wrap">
		<h1>Valutazioni Logopedia</h1>
		<p>Questo plugin rende disponibile nel sito l'app <strong>DDE-2, Prove MT e BDE-2, correzione clinica</strong>: calcolo di velocità, accuratezza, punteggi z e fasce di prestazione per la lettura e la scrittura (DDE-2, Prove MT) e per le scuole superiori (Prove MT Avanzate-3-Clinica e MT 16-19, con percentile e fasce di prestazione); fascia clinica, percentile, punteggio ponderato e quozienti per il calcolo (BDE-2); archivio e report stampabile.</p>

		<?php if ( isset( $_GET['vl-aggiornato'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>Impostazione salvata.</p></div>
		<?php endif; ?>

		<h2>Usare l'app per tutto il sito</h2>
		<p>Se il sito esiste per questo servizio, con l'opzione qui sotto <strong>qualunque indirizzo pubblico del sito mostra soltanto l'app</strong>, a tutto schermo, senza intestazione, menu e piè di pagina del tema. Non serve creare pagine né inserire shortcode: funzionano anche gli indirizzi delle pagine già esistenti e quelli non trovati.</p>
		<p>La bacheca di WordPress (per esempio <code>/wp-admin</code>) e la pagina di accesso restano normali per gestire il sito; feed, mappa del sito e API restano quelli di WordPress. Togliendo la spunta si torna al sito normale.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="valutazioni_logopedia_salva" />
			<?php wp_nonce_field( 'valutazioni_logopedia_salva' ); ?>
			<p>
				<label for="vl-sito-app"><input type="checkbox" id="vl-sito-app" name="sito_app" value="1" <?php checked( '1', (string) get_option( 'valutazioni_logopedia_sito_app', '0' ) ); ?> /> <strong>Mostra solo l'app in tutto il sito</strong></label>
			</p>
			<?php submit_button( 'Salva', 'primary', 'submit', false ); ?>
		</form>

		<h2>Come inserire l'app in una pagina</h2>
		<p>Scrivi lo shortcode in una pagina, in un articolo o in un blocco «Shortcode». Per avere il riquadro a tutta larghezza, come sul computer:</p>
		<p><code>[valutazioni_logopedia align="full"]</code></p>
		<p>Senza attributi (<code>[valutazioni_logopedia]</code>) il riquadro resta largo quanto la colonna del tema: in molti temi sono circa 640 px, quindi l'app si dispone come su un telefono. Va bene per un uso prevalentemente mobile; per il computer è meglio <code>align="full"</code>.</p>
		<table class="widefat striped" style="max-width:820px">
			<thead>
				<tr>
					<th style="width:340px">Shortcode</th>
					<th>Effetto</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>[valutazioni_logopedia align="full"]</code></td>
					<td><strong>Consigliato.</strong> Riquadro a tutta larghezza, come i blocchi «a tutta larghezza». Nei temi che non gestiscono questi allineamenti resta largo quanto il contenuto.</td>
				</tr>
				<tr>
					<td><code>[valutazioni_logopedia]</code></td>
					<td>Riquadro largo quanto il contenuto della pagina, alto l'88% della finestra (minimo 640 px).</td>
				</tr>
				<tr>
					<td><code>[valutazioni_logopedia height="900px"]</code></td>
					<td>Altezza su misura: numero (in px) oppure lunghezza CSS tra px, em, rem, vh, svh, dvh e %.</td>
				</tr>
				<tr>
					<td><code>[valutazioni_logopedia align="wide"]</code></td>
					<td>Larghezza «larga» del tema, come i blocchi con allineamento largo (di solito meno di «full»).</td>
				</tr>
				<tr>
					<td><code>[valutazioni_logopedia fullscreen="si"]</code></td>
					<td>L'app occupa tutto lo schermo, sopra intestazione e piè di pagina del tema: è il modo per usarla come homepage (vedi sotto).</td>
				</tr>
				<tr>
					<td><code>[valutazioni_logopedia title="Correzione DDE-2"]</code></td>
					<td>Titolo del riquadro per gli screen reader e per chi non vede l'app.</td>
				</tr>
			</tbody>
		</table>

		<h2>Usarla come homepage del sito</h2>
		<ol>
			<li>Crea una pagina (per esempio «Home»), inserisci lo shortcode <code>[valutazioni_logopedia fullscreen="si"]</code> e pubblicala.</li>
			<li>Vai in <a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>">Impostazioni → Lettura</a>, scegli «Una pagina statica» come homepage e indica la pagina appena creata; salva.</li>
		</ol>
		<p>Con <code>fullscreen="si"</code> l'app copre intestazione e piè di pagina del tema e riempie la finestra; la barra di amministrazione di WordPress, per chi è collegato, resta visibile. Le altre pagine del sito restano raggiungibili dai loro indirizzi o dalla bacheca.</p>
		<p>In alternativa, più semplice e senza pagine da creare, c'è l'opzione <strong>«Mostra solo l'app in tutto il sito»</strong> qui sopra: quando è attiva, anche la homepage mostra solo l'app.</p>

		<h2>Collegamento diretto</h2>
		<p>L'app è anche raggiungibile da sola, senza shortcode: <a href="<?php echo esc_url( $app_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $app_url ); ?></a></p>

		<h2>Dove restano i dati</h2>
		<p>Paziente, data, bozze e archivio sono salvati nel <code>localStorage</code> del browser del dispositivo: non vengono inviati al sito né a servizi esterni. Cambiando browser o dispositivo l'archivio non si porta dietro; per conservare un esito si usa il report stampabile in PDF.</p>

		<h2>Funzionamento offline</h2>
		<p>L'app registra un service worker dal proprio indirizzo (cartella <code>app/</code> del plugin): dopo la prima apertura da un sito in HTTPS funziona anche senza connessione. Il service worker agisce solo su quella cartella e non interferisce con il resto del sito.</p>
	</div>
	<?php
}

/**
 * Collegamento «Istruzioni» nella riga del plugin, elenco Plugin installati.
 *
 * @param array $links Collegamenti esistenti.
 * @return array
 */
function valutazioni_logopedia_action_links( $links ) {
	$links = (array) $links;
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'options-general.php?page=valutazioni-logopedia' ) ) . '">' . esc_html__( 'Istruzioni', 'valutazioni-logopedia' ) . '</a>'
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'valutazioni_logopedia_action_links' );
