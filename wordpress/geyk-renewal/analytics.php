<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$view = geyk_view();
	$page = strtok( $view, '.' );
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$production = 'production' === wp_get_environment_type()
		&& in_array( $host, array( 'geyk.org', 'www.geyk.org' ), true );

	if ( ! $production ) {
		remove_action( 'wp_head', 'clarity_add_script_to_header' );
		return;
	}
	if ( ! in_array( $page, array( 'index', 'press' ), true ) ) {
		return;
	}

	// The original WordPress project continues to handle native content pages.
	$clarity = apply_filters( 'geyk_clarity_project_id', 'zgu8a4zbvj' );
	if ( is_string( $clarity ) && preg_match( '/^[a-z0-9]+$/i', $clarity ) ) {
		remove_action( 'wp_head', 'clarity_add_script_to_header' );
		wp_enqueue_script( 'geyk-clarity', 'https://www.clarity.ms/tag/' . $clarity, array(), null, array( 'strategy' => 'async' ) );
		wp_add_inline_script( 'geyk-clarity', 'window.clarity = window.clarity || function () { (window.clarity.q = window.clarity.q || []).push(arguments); };', 'before' );
	}

	$amplitude = apply_filters( 'geyk_amplitude_project_key', '9f1be66047755126d50f6c58b4a725c3' );
	if ( 'index' !== $page || ! is_string( $amplitude ) || ! preg_match( '/^[a-z0-9]+$/i', $amplitude ) ) {
		return;
	}

	// GEYK's existing WPCode header can already initialize this project sitewide.
	$header = (string) get_option( 'ihaf_insert_header', '' );
	if ( function_exists( 'wpcode' ) && false !== strpos( $header, 'amplitude.init' ) && false !== strpos( $header, $amplitude ) ) {
		return;
	}

	wp_enqueue_script( 'geyk-amplitude', 'https://cdn.amplitude.com/script/' . $amplitude . '.js', array(), null, true );
	wp_add_inline_script( 'geyk-amplitude', '
			if (window.amplitude) {
				if (window.sessionReplay) {
					window.amplitude.add(window.sessionReplay.plugin({ sampleRate: 1, serverZone: "US" }));
				}
				window.amplitude.init(' . wp_json_encode( $amplitude ) . ', { serverZone: "US", autocapture: true });
			}
		' );
}, 20 );
