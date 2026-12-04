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
 * Version:     1.0.0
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

function vv_sec_fail_key() {
	// REMOTE_ADDR only: X-Forwarded-For is set by the client and would let an attacker pick a fresh IP per try.
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'vv_sec_fail_' . md5( $ip );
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
