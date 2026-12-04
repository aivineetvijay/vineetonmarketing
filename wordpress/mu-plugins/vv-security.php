<?php
/**
 * Plugin Name: VV Security
 * Description: WordPress hardening against common automated attacks.
 *              1. Security headers on every page, wp-login and wp-admin: X-Content-Type-Options, X-Frame-Options,
 *                 Referrer-Policy, Permissions-Policy and a Content-Security-Policy limited to directives that cannot
 *                 break scripts, styles or GTM (frame-ancestors, base-uri, object-src). HSTS stays in vv-https.php.
 *              2. XML-RPC off (the usual brute-force and pingback-DDoS entry point); /xmlrpc.php answers 403.
 *                 Skipped when Jetpack is active, which needs it.
 *              3. User enumeration blocked for visitors who are not logged in: /?author=N, the REST users
 *                 endpoints (/wp-json/wp/v2/users) and the core users sitemap. Logged-in requests and
 *                 application-password clients (the Novamira MCP connection) are unaffected.
 *              4. Login brute-force limit: 5 failed logins from one IP within 15 minutes locks that IP out of
 *                 logging in for 15 minutes. Login errors no longer say whether the username or the password was wrong.
 *              5. WordPress version removed from the page head, feeds and asset URLs; X-Pingback header removed.
 *              6. Theme and plugin file editor in wp-admin disabled (DISALLOW_FILE_EDIT), so a stolen admin
 *                 session cannot write PHP from the browser.
 *              7. Origin lock: requests that reach the server directly instead of through Cloudflare get 403, so
 *                 Cloudflare's firewall cannot be bypassed. Stands down by itself when DNS no longer points at
 *                 Cloudflare; define( 'VV_ORIGIN_LOCK', false ) in wp-config.php turns it off.
 * Version:     1.2.0
 *
 * Install: copy to wp-content/mu-plugins/vv-security.php (must-use plugins load automatically).
 *          LiteSpeed serves cached pages without running PHP, so also add wordpress/security/htaccess-hardening.conf
 *          to the site's .htaccess: it sends the same headers at the server and blocks readme.html, xmlrpc.php
 *          and similar files before WordPress loads.
 *
 * Locked out? Wait 15 minutes, or delete the transient vv_sec_fail_<md5 of your IP> (wp transient delete).
 */

defined( 'ABSPATH' ) || exit;

/* ---------- 6. No file editing from wp-admin ---------- */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/* ---------- 1. Security headers ---------- */
function vv_sec_headers() {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()' );
	header( "Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'" );
	header_remove( 'X-Powered-By' );
}
add_action( 'send_headers', 'vv_sec_headers' );
add_action( 'login_init', 'vv_sec_headers' );
add_action( 'admin_init', 'vv_sec_headers' );

/* ---------- 2. XML-RPC off ---------- */
if ( ! defined( 'JETPACK__VERSION' ) ) {
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter( 'xmlrpc_methods', '__return_empty_array' );
	add_filter( 'pings_open', '__return_false', 99 );
	if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
		status_header( 403 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		exit( 'XML-RPC is disabled on this site.' );
	}
}
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );

/* ---------- 3. User enumeration ---------- */
// /?author=1 redirects to /author/<login>/, which exposes login names.
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// REST: /wp/v2/users and /wp/v2/users/<id> need a logged-in or application-password user.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// Core sitemap: drop /wp-sitemap-users-1.xml.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// oEmbed responses carry the author's display name and archive URL.
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/* ---------- 4. Login brute-force limit ---------- */
const VV_SEC_MAX_FAILS = 5;
const VV_SEC_WINDOW    = 15 * MINUTE_IN_SECONDS;

/**
 * Cloudflare's published edge ranges (https://www.cloudflare.com/ips/). Behind Cloudflare every request arrives
 * from one of these, so the visitor's own address is taken from CF-Connecting-IP, but only when the request
 * really came from Cloudflare: anyone else could send that header with any address in it.
 */
const VV_SEC_CLOUDFLARE = array(
	'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18',
	'190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
	'104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
	'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
);

function vv_sec_ip_in_cidr( $ip, $cidr ) {
	list( $net, $bits ) = explode( '/', $cidr );
	$ip  = @inet_pton( $ip );
	$net = @inet_pton( $net );
	if ( false === $ip || false === $net || strlen( $ip ) !== strlen( $net ) ) {
		return false;
	}
	$bytes = intdiv( (int) $bits, 8 );
	$rest  = (int) $bits % 8;
	if ( substr( $ip, 0, $bytes ) !== substr( $net, 0, $bytes ) ) {
		return false;
	}
	if ( 0 === $rest ) {
		return true;
	}
	$mask = ( 0xFF << ( 8 - $rest ) ) & 0xFF;
	return ( ord( $ip[ $bytes ] ) & $mask ) === ( ord( $net[ $bytes ] ) & $mask );
}

function vv_sec_is_cloudflare( $ip ) {
	foreach ( VV_SEC_CLOUDFLARE as $cidr ) {
		if ( vv_sec_ip_in_cidr( $ip, $cidr ) ) {
			return true;
		}
	}
	return false;
}

/**
 * The address the TCP connection actually came from. On this host LiteSpeed rewrites REMOTE_ADDR to the visitor's
 * address from Cloudflare's header and keeps the real peer in PROXY_REMOTE_ADDR. That is a server variable, not a
 * request header (those arrive as HTTP_*), so a client cannot set it.
 */
function vv_sec_peer_ip() {
	if ( ! empty( $_SERVER['PROXY_REMOTE_ADDR'] ) ) {
		return sanitize_text_field( wp_unslash( $_SERVER['PROXY_REMOTE_ADDR'] ) );
	}
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

function vv_sec_client_ip() {
	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && vv_sec_is_cloudflare( vv_sec_peer_ip() ) ) {
		$cf = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
		return filter_var( $cf, FILTER_VALIDATE_IP ) ? $cf : $remote;
	}
	// Otherwise REMOTE_ADDR only: X-Forwarded-For is set by the client and would let an attacker pick a fresh IP per try.
	return $remote ? $remote : 'unknown';
}

function vv_sec_fail_key() {
	return 'vv_sec_fail_' . md5( vv_sec_client_ip() );
}

add_filter( 'authenticate', function ( $user ) {
	if ( (int) get_transient( vv_sec_fail_key() ) >= VV_SEC_MAX_FAILS ) {
		return new WP_Error(
			'vv_locked',
			__( '<strong>Error:</strong> Too many failed login attempts. Try again in 15 minutes.' )
		);
	}
	return $user;
}, 99 );

add_action( 'wp_login_failed', function () {
	$key = vv_sec_fail_key();
	set_transient( $key, (int) get_transient( $key ) + 1, VV_SEC_WINDOW );
} );

add_action( 'wp_login', function () {
	delete_transient( vv_sec_fail_key() );
} );

// One message for a wrong username and a wrong password, so login errors cannot confirm which accounts exist.
add_filter( 'login_errors', function ( $error ) {
	global $errors;
	if ( is_wp_error( $errors ) && in_array( 'vv_locked', $errors->get_error_codes(), true ) ) {
		return $error;
	}
	return __( '<strong>Error:</strong> The username or password is incorrect.' );
} );

/* ---------- 5. Hide the WordPress version ---------- */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

add_filter( 'style_loader_src', 'vv_sec_strip_ver', 9999 );
add_filter( 'script_loader_src', 'vv_sec_strip_ver', 9999 );
function vv_sec_strip_ver( $src ) {
	// Only the core version is removed; plugin and theme versions are kept so cache-busting still works.
	if ( $src && false !== strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}

/* ---------- 7. Origin lock: only Cloudflare may reach WordPress ---------- */
/**
 * The site is served through Cloudflare. A request that reaches this server directly, at its IP address, has
 * skipped Cloudflare's firewall, bot checks and rate limits, so WordPress answers it with 403.
 *
 * Still allowed: Cloudflare's ranges, the server itself (loopback and its own address: WordPress and Hostinger
 * call the site from the server), and WP-CLI. Static files and pages LiteSpeed serves from its cache never reach
 * PHP; they are public content and stay reachable.
 *
 * Fail-safes:
 *  - The lock only applies while the domain's DNS points at Cloudflare (checked every 10 minutes). If Cloudflare is
 *    switched off or the domain moves back to the host's DNS, the lock stands down by itself.
 *  - To turn it off by hand, add  define( 'VV_ORIGIN_LOCK', false );  to wp-config.php.
 */
const VV_SEC_ORIGIN_ALLOW = array( '127.0.0.0/8', '::1/128', '45.130.228.157/32' );

function vv_sec_site_on_cloudflare() {
	$state = get_transient( 'vv_sec_cf_dns' );
	if ( false === $state ) {
		$records = @dns_get_record( (string) wp_parse_url( home_url(), PHP_URL_HOST ), DNS_A );
		if ( ! is_array( $records ) || ! $records ) {
			set_transient( 'vv_sec_cf_dns', 'unknown', MINUTE_IN_SECONDS ); // DNS lookup failed: do not enforce, retry soon.
			return false;
		}
		$state = 'yes';
		foreach ( $records as $r ) {
			if ( empty( $r['ip'] ) || ! vv_sec_is_cloudflare( $r['ip'] ) ) {
				$state = 'no';
				break;
			}
		}
		set_transient( 'vv_sec_cf_dns', $state, 10 * MINUTE_IN_SECONDS );
	}
	return 'yes' === $state;
}

function vv_sec_origin_allowed( $peer ) {
	if ( '' === $peer || vv_sec_is_cloudflare( $peer ) ) {
		return true;
	}
	if ( ! empty( $_SERVER['SERVER_ADDR'] ) && $peer === $_SERVER['SERVER_ADDR'] ) {
		return true;
	}
	foreach ( VV_SEC_ORIGIN_ALLOW as $cidr ) {
		if ( vv_sec_ip_in_cidr( $peer, $cidr ) ) {
			return true;
		}
	}
	return false;
}

if ( 'cli' !== PHP_SAPI && ( ! defined( 'VV_ORIGIN_LOCK' ) || VV_ORIGIN_LOCK ) ) {
	$vv_peer = vv_sec_peer_ip();
	if ( ! vv_sec_origin_allowed( $vv_peer ) && vv_sec_site_on_cloudflare() ) {
		status_header( 403 );
		nocache_headers();
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-VV-Origin-Lock: blocked' );
		exit( 'Direct access to this server is not allowed. Please visit https://vineetonmarketing.com/' );
	}
	unset( $vv_peer );
}
