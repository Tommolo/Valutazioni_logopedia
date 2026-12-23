<?php
/**
 * Portale di accesso e registrazione (visitatori non collegati).
 *
 * Riceve da index.php: $vl_version, $vl_base, $vl_icon, $vl_css, $vl_title,
 * $vl_vista ('accedi' | 'registrati'), $vl_errore (testo o stringa vuota).
 *
 * @package valutazioni-logopedia-tema
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vl_acc       = ( 'accedi' === $vl_vista );
$vl_url_acc   = vl_tema_url_portale( 'accedi' );
$vl_url_reg   = vl_tema_url_portale( 'registrati' );
$vl_post_url  = admin_url( 'admin-post.php' );
$vl_icon_512  = $vl_base . 'icons/icon-512.png';
$vl_persa_url = wp_lostpassword_url( home_url( '/' ) );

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
<title>Accesso · <?php echo esc_html( $vl_title ); ?></title>
</head>
<body class="vl-portal">
<main class="vl-portal-grid">

	<header class="vl-brand">
		<img class="vl-brand-tile" src="<?php echo esc_url( $vl_icon_512 ); ?>" alt="" width="64" height="64">
		<p class="vl-brand-kicker">Valutazioni Logopedia</p>
		<h1 class="vl-brand-title">DDE-2 <span class="vl-brand-dot" aria-hidden="true">·</span> <mark class="vl-hl">MT</mark> <span class="vl-brand-dot" aria-hidden="true">·</span> <mark class="vl-hl">BDE-2</mark></h1>
		<p class="vl-brand-sub"><span class="vl-syl" aria-hidden="true">cor·ret·tez·za cli·ni·ca</span><span class="vl-sr">Correzione clinica</span></p>
		<p class="vl-brand-text">Lo spazio di lavoro riservato di ogni logopedista: velocità, accuratezza, punteggi z e fasce per <strong>DDE-2</strong> e <strong>Prove MT</strong>; fascia clinica, percentile, punteggio ponderato e quozienti per il <strong>BDE-2</strong>; punteggi z e distanza dalla media per la <strong>BVL 4-12</strong>; punteggio ponderato, classi di merito ed errori per le <strong>Rustioni</strong>, con archivio e report pronti da stampare.</p>
		<ul class="vl-brand-list">
			<li><span class="vl-tag vl-tag-dde">DDE-2</span><span>Lettura e scrittura, dalla II elementare alla III media</span></li>
			<li><span class="vl-tag vl-tag-mt">Prove MT</span><span>Rapidità e correttezza, fasce CPR · PS · RA · RII</span></li>
			<li><span class="vl-tag vl-tag-bde">BDE-2</span><span>Discalculia evolutiva, dalla 3ª primaria alla 3ª secondaria</span></li>
			<li><span class="vl-tag vl-tag-bvl">BVL 4-12</span><span>Linguaggio dai 4 ai 12 anni: punteggi z e distanza dalla media</span></li>
			<li><span class="vl-tag vl-tag-rust">Rustioni</span><span>Comprensione linguistica 3;6–8;0: punteggio P, classe di merito, errori</span></li>
			<li><span class="vl-tag vl-tag-priv">Privato</span><span>Le valutazioni sono salvate nel tuo account, su ogni dispositivo</span></li>
		</ul>
	</header>

	<section class="vl-sheet" aria-labelledby="vl-sheet-title">
		<div class="vl-sheet-head">
			<h2 id="vl-sheet-title"><?php echo $vl_acc ? 'Bentornato' : 'Crea il tuo account'; ?></h2>
			<p><?php echo $vl_acc ? 'Entra nella tua area privata con email e password.' : 'Un minuto e sei dentro la tua area privata.'; ?></p>
		</div>

		<nav class="vl-tabs" aria-label="Accedi o registrati">
			<a class="vl-tab<?php echo $vl_acc ? ' is-active' : ''; ?>" href="<?php echo esc_url( $vl_url_acc ); ?>"<?php echo $vl_acc ? ' aria-current="page"' : ''; ?>>Accedi</a>
			<a class="vl-tab<?php echo $vl_acc ? '' : ' is-active'; ?>" href="<?php echo esc_url( $vl_url_reg ); ?>"<?php echo $vl_acc ? '' : ' aria-current="page"'; ?>>Registrati</a>
		</nav>

		<?php if ( '' !== $vl_errore ) : ?>
		<div class="vl-alert" role="alert">
			<span class="vl-alert-mark" aria-hidden="true">!</span>
			<p><?php echo esc_html( $vl_errore ); ?></p>
		</div>
		<?php endif; ?>

		<?php if ( $vl_acc ) : ?>

		<form class="vl-form" method="post" action="<?php echo esc_url( $vl_post_url ); ?>">
			<input type="hidden" name="action" value="vl_tema_accedi">
			<?php wp_nonce_field( 'vl_tema_accedi', 'vl_nonce_a' ); ?>
			<p class="vl-esca" aria-hidden="true"><label for="vl-a-sito">Lascia vuoto questo campo</label><input id="vl-a-sito" type="text" name="vl_sito" tabindex="-1" autocomplete="off"></p>
			<div class="vl-field">
				<label for="vl-a-email">Email o nome utente</label>
				<input id="vl-a-email" name="vl_email" type="text" inputmode="email" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
			</div>
			<div class="vl-field">
				<label for="vl-a-password">Password</label>
				<input id="vl-a-password" name="vl_password" type="password" autocomplete="current-password" required>
			</div>
			<button class="vl-btn" type="submit">Accedi</button>
		</form>
		<p class="vl-alt">Password dimenticata? <a href="<?php echo esc_url( $vl_persa_url ); ?>">Reimpostala</a></p>

		<?php else : ?>

		<form class="vl-form" method="post" action="<?php echo esc_url( $vl_post_url ); ?>">
			<input type="hidden" name="action" value="vl_tema_registrati">
			<?php wp_nonce_field( 'vl_tema_registrati', 'vl_nonce_r' ); ?>
			<p class="vl-esca" aria-hidden="true"><label for="vl-r-sito">Lascia vuoto questo campo</label><input id="vl-r-sito" type="text" name="vl_sito" tabindex="-1" autocomplete="off"></p>
			<div class="vl-field">
				<label for="vl-r-nome">Nome e cognome</label>
				<input id="vl-r-nome" name="vl_nome" type="text" autocomplete="name" autocapitalize="words" required autofocus>
			</div>
			<div class="vl-field">
				<label for="vl-r-email">Email</label>
				<input id="vl-r-email" name="vl_email" type="email" inputmode="email" autocomplete="email" autocapitalize="none" spellcheck="false" required>
			</div>
			<div class="vl-field">
				<label for="vl-r-password">Password</label>
				<input id="vl-r-password" name="vl_password" type="password" autocomplete="new-password" minlength="<?php echo esc_attr( VL_TEMA_PW_MIN ); ?>" aria-describedby="vl-r-password-hint" required>
				<span class="vl-hint" id="vl-r-password-hint">Almeno <?php echo esc_html( VL_TEMA_PW_MIN ); ?> caratteri.</span>
			</div>
			<div class="vl-field">
				<label for="vl-r-password2">Conferma password</label>
				<input id="vl-r-password2" name="vl_password2" type="password" autocomplete="new-password" minlength="<?php echo esc_attr( VL_TEMA_PW_MIN ); ?>" required>
			</div>
			<label class="vl-check" for="vl-r-consenso">
				<input id="vl-r-consenso" name="vl_consenso" type="checkbox" value="1" required>
				<span>Accetto il trattamento dei miei dati (nome, email, password) e delle valutazioni salvate in archivio (paziente, date, punteggi) per la gestione dell'account, dell'accesso e dell'archivio sincronizzato.</span>
			</label>
			<button class="vl-btn" type="submit">Crea account</button>
		</form>
		<p class="vl-privacy">L'account custodisce il tuo archivio: le valutazioni salvate (paziente, date, punteggi) sono conservate nel database del sito, separate per account, e sincronizzate tra telefono e PC. Le bozze non ancora salvate restano nel browser del tuo dispositivo.</p>

		<?php endif; ?>
	</section>

</main>
</body>
</html>
