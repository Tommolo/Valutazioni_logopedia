<?php
/**
 * Valutazioni Logopedia — Portale.
 *
 * Accesso e registrazione dei logopedisti davanti all'app. Il tema resta
 * autonomo (nessun plugin richiesto): usa gli utenti di WordPress (ruolo
 * Sottoscrittore) per l'accesso, la registrazione libera con email e password
 * e una barra account sopra l'app.
 *
 * L'archivio delle valutazioni è custodito nel database di WordPress tra i
 * dati dell'utente (API REST «valutazioni-logopedia-tema/v1/archivio»): lo
 * stesso account ritrova le schede da telefono, da PC o da qualsiasi browser.
 * Nel browser resta una copia aggiornata (localStorage) con le modifiche non
 * ancora inviate, separata per account dal parametro ?u= passato all'app.
 *
 * @package valutazioni-logopedia-tema
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Minuti di sospensione dopo troppi tentativi di accesso o registrazione. */
define( 'VL_TEMA_THROTTLE_MIN', 15 );

/** Lunghezza minima della password alla registrazione. */
define( 'VL_TEMA_PW_MIN', 8 );

/** Archivio nel database: numero massimo di valutazioni per account. */
define( 'VL_TEMA_ARCHIVIO_MAX', 400 );

/** Archivio nel database: dimensione massima (byte JSON) di una valutazione. */
define( 'VL_TEMA_ARCHIVIO_ITEM_MAX', 262144 );

/** Archivio nel database: dimensione massima (byte JSON) dell'intero archivio. */
define( 'VL_TEMA_ARCHIVIO_BYTES_MAX', 8388608 );

/** Archivio nel database: chiave del meta utente che lo custodisce. */
define( 'VL_TEMA_ARCHIVIO_META', 'vl_tema_archivio' );

/**
 * Codice anonimo che separa l'archivio locale per account (?u= nell'iframe).
 *
 * È un HMAC legato all'ID dell'utente e ai salti di WordPress: non rivela
 * l'ID né l'email e cambia da sito a sito.
 *
 * @param WP_User $user Utente collegato.
 * @return string Codice di 16 caratteri esadecimali.
 */
function vl_tema_scope_account( $user ) {
	return substr( hash_hmac( 'sha256', 'vl-tema-app|' . (int) $user->ID, wp_salt( 'auth' ) ), 0, 16 );
}

/**
 * Indirizzo del portale (home del sito) con la vista e l'eventuale errore.
 *
 * @param string $vista  'accedi' oppure 'registrati'.
 * @param string $errore Codice d'errore da mostrare.
 * @return string URL.
 */
function vl_tema_url_portale( $vista = 'accedi', $errore = '' ) {
	$args = array();
	if ( 'registrati' === $vista ) {
		$args['vl'] = 'registrati';
	}
	if ( '' !== $errore ) {
		$args['vl_err'] = $errore;
	}
	return add_query_arg( $args, home_url( '/' ) );
}

/**
 * Messaggi d'errore mostrati dal portale.
 *
 * @return array Codice => messaggio.
 */
function vl_tema_messaggi_errore() {
	return array(
		'sessione'    => 'La sessione è scaduta: riprova.',
		'campi'       => 'Compila tutti i campi.',
		'credenziali' => 'Email o password non corretti. Controlla e riprova.',
		'attendi'     => 'Troppi tentativi. Riprova tra qualche minuto.',
		'nome'        => 'Inserisci nome e cognome.',
		'email'       => 'Inserisci un indirizzo email valido.',
		'esiste'      => 'Questo indirizzo email è già registrato: accedi con la tua password.',
		'password'    => 'La password deve avere almeno ' . VL_TEMA_PW_MIN . ' caratteri.',
		'password2'   => 'Le due password non coincidono.',
		'consenso'    => 'Per creare l\'account devi accettare l\'informativa.',
		'generico'    => 'Non è stato possibile creare l\'account. Riprova.',
	);
}

/**
 * Impronta anonima del visitatore, per limitare i tentativi (nessun IP salvato).
 *
 * @return string
 */
function vl_tema_impronta_visitatore() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	return md5( $ip . '|' . wp_salt( 'nonce' ) );
}

/**
 * Reindirizza al portale con un codice d'errore e termina.
 *
 * @param string $vista   Vista del portale.
 * @param string $errore  Codice d'errore.
 */
function vl_tema_torna_al_portale( $vista, $errore ) {
	wp_safe_redirect( vl_tema_url_portale( $vista, $errore ) );
	exit;
}

/**
 * Verifica il nonce del modulo; se non valido torna al portale.
 *
 * @param string $azione Azione del nonce.
 * @param string $campo  Nome del campo nonce.
 * @param string $vista  Vista a cui tornare.
 * @return bool Sempre true se il nonce è valido.
 */
function vl_tema_verifica_nonce( $azione, $campo, $vista ) {
	if ( ! isset( $_POST[ $campo ] ) ) {
		vl_tema_torna_al_portale( $vista, 'sessione' );
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST[ $campo ] ) );
	if ( ! wp_verify_nonce( $nonce, $azione ) ) {
		vl_tema_torna_al_portale( $vista, 'sessione' );
	}
	return true;
}

/**
 * ACCESSO — modulo del portale (admin-post.php?action=vl_tema_accedi).
 */
function vl_tema_handle_accedi() {
	vl_tema_verifica_nonce( 'vl_tema_accedi', 'vl_nonce_a', 'accedi' );

	// Campo esca: se compilato è un robot. Si finge tutto normale.
	if ( ! empty( $_POST['vl_sito'] ) ) {
		wp_safe_redirect( vl_tema_url_portale( 'accedi' ) );
		exit;
	}

	$login = isset( $_POST['vl_email'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['vl_email'] ) ) ) : '';
	$pw    = isset( $_POST['vl_password'] ) ? (string) wp_unslash( $_POST['vl_password'] ) : '';
	if ( '' === $login || '' === $pw ) {
		vl_tema_torna_al_portale( 'accedi', 'campi' );
	}

	$chiave    = 'vl_t_' . vl_tema_impronta_visitatore();
	$tentativi = (int) get_transient( $chiave );
	if ( $tentativi >= 10 ) {
		vl_tema_torna_al_portale( 'accedi', 'attendi' );
	}

	$utente = wp_signon(
		array(
			'user_login'    => $login,
			'user_password' => $pw,
			'remember'      => true,
		),
		is_ssl()
	);
	if ( is_wp_error( $utente ) ) {
		set_transient( $chiave, $tentativi + 1, VL_TEMA_THROTTLE_MIN * MINUTE_IN_SECONDS );
		vl_tema_torna_al_portale( 'accedi', 'credenziali' );
	}

	delete_transient( $chiave );
	wp_safe_redirect( home_url( '/' ) );
	exit;
}
add_action( 'admin_post_nopriv_vl_tema_accedi', 'vl_tema_handle_accedi' );

/**
 * REGISTRAZIONE — modulo del portale (admin-post.php?action=vl_tema_registrati).
 *
 * Registrazione libera: email + password. L'account nasce come Sottoscrittore
 * (nessun accesso alla bacheca) e l'utente è collegato subito.
 */
function vl_tema_handle_registrazione() {
	vl_tema_verifica_nonce( 'vl_tema_registrati', 'vl_nonce_r', 'registrati' );

	if ( ! empty( $_POST['vl_sito'] ) ) {
		wp_safe_redirect( vl_tema_url_portale( 'registrati' ) );
		exit;
	}

	$nome  = isset( $_POST['vl_nome'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['vl_nome'] ) ) ) : '';
	$email = isset( $_POST['vl_email'] ) ? strtolower( trim( sanitize_email( wp_unslash( $_POST['vl_email'] ) ) ) ) : '';
	$pw    = isset( $_POST['vl_password'] ) ? (string) wp_unslash( $_POST['vl_password'] ) : '';
	$pw2   = isset( $_POST['vl_password2'] ) ? (string) wp_unslash( $_POST['vl_password2'] ) : '';
	$cons  = ! empty( $_POST['vl_consenso'] );

	if ( mb_strlen( $nome ) < 2 ) {
		vl_tema_torna_al_portale( 'registrati', 'nome' );
	}
	if ( ! is_email( $email ) ) {
		vl_tema_torna_al_portale( 'registrati', 'email' );
	}
	if ( strlen( $pw ) < VL_TEMA_PW_MIN ) {
		vl_tema_torna_al_portale( 'registrati', 'password' );
	}
	if ( $pw !== $pw2 ) {
		vl_tema_torna_al_portale( 'registrati', 'password2' );
	}
	if ( ! $cons ) {
		vl_tema_torna_al_portale( 'registrati', 'consenso' );
	}

	$chiave = 'vl_r_' . vl_tema_impronta_visitatore();
	$quanti = (int) get_transient( $chiave );
	if ( $quanti >= 6 ) {
		vl_tema_torna_al_portale( 'registrati', 'attendi' );
	}

	if ( email_exists( $email ) ) {
		vl_tema_torna_al_portale( 'registrati', 'esiste' );
	}

	// Nome utente = email se WordPress lo accetta, altrimenti uno pseudonimo.
	$login = sanitize_user( $email, true );
	if ( '' === $login || username_exists( $login ) ) {
		$login = 'logo_' . wp_generate_password( 12, false, false );
	}

	$utente_id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_email'   => $email,
			'user_pass'    => $pw,
			'display_name' => $nome,
			'nickname'     => $nome,
			'role'         => 'subscriber',
		)
	);
	if ( is_wp_error( $utente_id ) ) {
		vl_tema_torna_al_portale( 'registrati', 'generico' );
	}

	set_transient( $chiave, $quanti + 1, HOUR_IN_SECONDS );

	wp_set_current_user( $utente_id );
	wp_set_auth_cookie( $utente_id, true, is_ssl() );
	$utente = get_userdata( $utente_id );
	do_action( 'wp_login', $utente->user_login, $utente );

	wp_safe_redirect( home_url( '/' ) );
	exit;
}
add_action( 'admin_post_nopriv_vl_tema_registrati', 'vl_tema_handle_registrazione' );

/**
 * Chi entra dal modulo standard di WordPress (es. dopo il recupero password) e
 * non ha permessi di redazione torna al portale invece che in bacheca.
 *
 * @param string  $redirect_to Indirizzo predefinito.
 * @param string  $requested   Indirizzo richiesto.
 * @param WP_User $user        Utente autenticato.
 * @return string
 */
function vl_tema_login_redirect( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User && ! user_can( $user, 'edit_posts' ) ) {
		return home_url( '/' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'vl_tema_login_redirect', 10, 3 );

/*
 * Se è attivo anche il plugin Valutazioni Logopedia con l'opzione «Mostra solo
 * l'app in tutto il sito», il tema-portale la neutralizza: l'accesso lo governa
 * il tema.
 */
add_filter(
	'pre_option_valutazioni_logopedia_sito_app',
	static function () {
		return '0';
	}
);

/**
 * Cache del proxy di Aruba (HiSpeed Cache).
 *
 * Quando il tema viene aggiornato, il proxy di Aruba può ancora servire per
 * qualche ora la pagina pubblicata dalla versione precedente (per esempio la
 * vecchia «Solo app»). Al primo caricamento di ogni nuova versione chiediamo
 * lo svuotamento all'endpoint locale che usa anche il plugin ufficiale Aruba
 * HiSpeed Cache (http://127.0.0.1:8889/purge/). Altrove la richiesta non ha
 * alcun effetto.
 */
function vl_tema_svuota_cache_aruba() {
	$versione = wp_get_theme()->get( 'Version' );
	if ( get_option( 'vl_tema_cache_versione' ) === $versione ) {
		return;
	}
	update_option( 'vl_tema_cache_versione', $versione, false );

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $host ) {
		return;
	}
	wp_remote_get(
		'http://127.0.0.1:8889/purge/',
		array(
			'timeout'  => 2,
			'blocking' => false,
			'headers'  => array( 'Host' => $host ),
		)
	);
}
add_action( 'init', 'vl_tema_svuota_cache_aruba' );

/**
 * Avviso in bacheca se resta attivo il plugin «Valutazioni Logopedia»: con il
 * tema-portale non serve (l'app è nel tema) e lascia raggiungibile senza
 * accesso una copia pubblica dell'app.
 */
function vl_tema_avviso_plugin() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( 'valutazioni-logopedia/valutazioni-logopedia.php' ) ) {
		echo '<div class="notice notice-warning"><p>Valutazioni Logopedia — Portale: il plugin «Valutazioni Logopedia» non serve più (l\'app è inclusa nel tema) e con il tema attivo lascia raggiungibile senza accesso una copia dell\'app. Puoi disattivarlo dalla pagina Plugin.</p></div>';
	}
}
add_action( 'admin_notices', 'vl_tema_avviso_plugin' );

/*
 * ---------------------------------------------------------------------------
 * Archivio delle valutazioni nel database (per account)
 * ---------------------------------------------------------------------------
 * Le schede salvate nell'app del portale sono custodite nel database di
 * WordPress tra i dati dell'utente (meta «vl_tema_archivio»). L'app le legge
 * e le aggiorna con questa API REST (cookie di WordPress + nonce REST): lo
 * stesso account ritrova l'archivio da telefono, da PC o da un altro browser.
 * Ogni richiesta tocca solo l'archivio dell'utente collegato.
 */

/**
 * Legge l'archivio di un utente (schede valide, dalla più recente).
 *
 * @param int $user_id ID dell'utente.
 * @return array Lista di schede.
 */
function vl_tema_archivio_leggi( $user_id ) {
	$items = get_user_meta( (int) $user_id, VL_TEMA_ARCHIVIO_META, true );
	if ( ! is_array( $items ) ) {
		return array();
	}
	$out = array();
	foreach ( $items as $item ) {
		if ( is_array( $item ) && isset( $item['id'] ) && is_string( $item['id'] ) ) {
			$out[] = $item;
		}
	}
	return vl_tema_archivio_ordina( $out );
}

/**
 * Ordina le schede dalla più recente alla più vecchia (createdAt ISO 8601).
 *
 * @param array $items Schede.
 * @return array Schede ordinate.
 */
function vl_tema_archivio_ordina( $items ) {
	usort(
		$items,
		static function ( $a, $b ) {
			$ta = isset( $a['createdAt'] ) ? (string) $a['createdAt'] : '';
			$tb = isset( $b['createdAt'] ) ? (string) $b['createdAt'] : '';
			return strcmp( $tb, $ta );
		}
	);
	return $items;
}

/**
 * Controlla una scheda inviata dall'app prima di salvarla.
 *
 * @param mixed $item Scheda decodificata dal JSON.
 * @return array|WP_Error Scheda ripulita (id, type, createdAt + dati) o errore.
 */
function vl_tema_archivio_valida( $item ) {
	if ( ! is_array( $item ) ) {
		return new WP_Error( 'vl_archivio_scheda', 'Scheda non valida.', array( 'status' => 400 ) );
	}
	$id = isset( $item['id'] ) && is_string( $item['id'] ) ? $item['id'] : '';
	if ( ! preg_match( '/^[A-Za-z0-9_-]{6,40}$/', $id ) ) {
		return new WP_Error( 'vl_archivio_id', 'Identificativo della scheda non valido.', array( 'status' => 400 ) );
	}
	$tipo = isset( $item['type'] ) && is_string( $item['type'] ) ? $item['type'] : '';
	if ( ! in_array( $tipo, array( 'dde', 'mt', 'sup', 'bde', 'bvl', 'rust' ), true ) ) {
		return new WP_Error( 'vl_archivio_tipo', 'Tipo di valutazione non riconosciuto.', array( 'status' => 400 ) );
	}
	$creata = isset( $item['createdAt'] ) && is_string( $item['createdAt'] ) ? substr( $item['createdAt'], 0, 40 ) : '';
	if ( '' === $creata ) {
		$creata = gmdate( 'c' );
	}
	$item['id']        = $id;
	$item['type']      = $tipo;
	$item['createdAt'] = $creata;
	if ( isset( $item['patient'] ) && is_string( $item['patient'] ) ) {
		$item['patient'] = mb_substr( $item['patient'], 0, 120 );
	}
	if ( isset( $item['date'] ) && is_string( $item['date'] ) ) {
		$item['date'] = mb_substr( $item['date'], 0, 20 );
	}
	return $item;
}

/**
 * Risposta JSON dell'archivio: sempre la lista completa aggiornata.
 *
 * @param array $items Schede.
 * @return WP_REST_Response
 */
function vl_tema_archivio_risposta( $items ) {
	$res = rest_ensure_response(
		array(
			'items' => array_values( $items ),
			'count' => count( $items ),
		)
	);
	$res->header( 'Cache-Control', 'no-store, private' );
	return $res;
}

/**
 * Permesso delle rotte dell'archivio: solo utenti collegati. Il nonce REST
 * (intestazione X-WP-Nonce) è verificato da WordPress per l'autenticazione a cookie.
 *
 * @return bool
 */
function vl_tema_archivio_permesso() {
	return is_user_logged_in();
}

/**
 * GET /archivio — l'archivio dell'utente collegato.
 *
 * @return WP_REST_Response
 */
function vl_tema_archivio_get() {
	return vl_tema_archivio_risposta( vl_tema_archivio_leggi( get_current_user_id() ) );
}

/**
 * POST /archivio — inserisce o aggiorna (per id) le schede inviate.
 *
 * Corpo JSON: { "items": [ { "id": "...", ... }, ... ] }.
 *
 * @param WP_REST_Request $request Richiesta.
 * @return WP_REST_Response|WP_Error
 */
function vl_tema_archivio_post( WP_REST_Request $request ) {
	$user_id = get_current_user_id();
	$body    = $request->get_json_params();
	if ( ! is_array( $body ) || ! isset( $body['items'] ) || ! is_array( $body['items'] ) ) {
		return new WP_Error( 'vl_archivio_formato', 'Formato della richiesta non valido.', array( 'status' => 400 ) );
	}
	$inviate = array_values( $body['items'] );
	if ( count( $inviate ) < 1 || count( $inviate ) > 100 ) {
		return new WP_Error( 'vl_archivio_formato', 'Invia da 1 a 100 schede per volta.', array( 'status' => 400 ) );
	}

	$items = vl_tema_archivio_leggi( $user_id );
	$pos   = array();
	foreach ( $items as $i => $it ) {
		$pos[ $it['id'] ] = $i;
	}

	foreach ( $inviate as $grezza ) {
		$item = vl_tema_archivio_valida( $grezza );
		if ( is_wp_error( $item ) ) {
			return $item;
		}
		$json = wp_json_encode( $item );
		if ( false === $json || strlen( $json ) > VL_TEMA_ARCHIVIO_ITEM_MAX ) {
			return new WP_Error( 'vl_archivio_grande', 'La valutazione supera la dimensione massima consentita.', array( 'status' => 413 ) );
		}
		if ( isset( $pos[ $item['id'] ] ) ) {
			$items[ $pos[ $item['id'] ] ] = $item;
		} else {
			$pos[ $item['id'] ] = count( $items );
			$items[]            = $item;
		}
	}

	if ( count( $items ) > VL_TEMA_ARCHIVIO_MAX ) {
		return new WP_Error( 'vl_archivio_pieno', 'L\'archivio ha raggiunto il numero massimo di valutazioni (' . VL_TEMA_ARCHIVIO_MAX . ').', array( 'status' => 409 ) );
	}

	$items = vl_tema_archivio_ordina( $items );
	if ( strlen( (string) wp_json_encode( $items ) ) > VL_TEMA_ARCHIVIO_BYTES_MAX ) {
		return new WP_Error( 'vl_archivio_grande', 'L\'archivio supera la dimensione massima consentita.', array( 'status' => 413 ) );
	}

	update_user_meta( $user_id, VL_TEMA_ARCHIVIO_META, $items );
	return vl_tema_archivio_risposta( $items );
}

/**
 * DELETE /archivio/<id> — elimina una scheda.
 *
 * @param WP_REST_Request $request Richiesta.
 * @return WP_REST_Response
 */
function vl_tema_archivio_elimina( WP_REST_Request $request ) {
	$user_id = get_current_user_id();
	$id      = (string) $request['id'];
	$items   = vl_tema_archivio_leggi( $user_id );
	$restano = array();
	foreach ( $items as $it ) {
		if ( ! isset( $it['id'] ) || $it['id'] !== $id ) {
			$restano[] = $it;
		}
	}
	if ( count( $restano ) !== count( $items ) ) {
		update_user_meta( $user_id, VL_TEMA_ARCHIVIO_META, $restano );
	}
	return vl_tema_archivio_risposta( $restano );
}

/**
 * DELETE /archivio — svuota l'archivio.
 *
 * @return WP_REST_Response
 */
function vl_tema_archivio_svuota() {
	delete_user_meta( get_current_user_id(), VL_TEMA_ARCHIVIO_META );
	return vl_tema_archivio_risposta( array() );
}

/**
 * Registra le rotte REST dell'archivio.
 */
function vl_tema_archivio_registra_rotte() {
	register_rest_route(
		'valutazioni-logopedia-tema/v1',
		'/archivio',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => 'vl_tema_archivio_get',
				'permission_callback' => 'vl_tema_archivio_permesso',
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => 'vl_tema_archivio_post',
				'permission_callback' => 'vl_tema_archivio_permesso',
			),
			array(
				'methods'             => WP_REST_Server::DELETABLE,
				'callback'            => 'vl_tema_archivio_svuota',
				'permission_callback' => 'vl_tema_archivio_permesso',
			),
		)
	);
	register_rest_route(
		'valutazioni-logopedia-tema/v1',
		'/archivio/(?P<id>[A-Za-z0-9_-]{6,40})',
		array(
			'methods'             => WP_REST_Server::DELETABLE,
			'callback'            => 'vl_tema_archivio_elimina',
			'permission_callback' => 'vl_tema_archivio_permesso',
		)
	);
}
add_action( 'rest_api_init', 'vl_tema_archivio_registra_rotte' );

/**
 * Configurazione per l'app: indirizzo, nonce e codice dell'account per
 * l'archivio nel database. Iniettata nella pagina dell'app solo per chi è
 * collegato (app/index.php la richiama subito dopo <head>): l'app senza
 * questa configurazione (file statico, plugin, APK) continua a salvare solo
 * sul dispositivo.
 */
function vl_tema_db_script() {
	if ( ! is_user_logged_in() ) {
		return;
	}
	$config = array(
		'url'   => esc_url_raw( rest_url( 'valutazioni-logopedia-tema/v1/archivio' ) ),
		'nonce' => wp_create_nonce( 'wp_rest' ),
		'scope' => vl_tema_scope_account( wp_get_current_user() ),
		'max'   => VL_TEMA_ARCHIVIO_MAX,
	);
	echo '<script>window.VL_TEMA_DB=' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>' . "\n";
}
