<?php
defined( 'ABSPATH' ) || exit;

function geyk_asset( $path = '' ) {
	return get_theme_file_uri( 'public/' . $path );
}

// Use the GEYK icon wherever WordPress would otherwise use its default.
add_filter( 'get_site_icon_url', function ( $url, $size, $blog_id ) {
	if ( $blog_id && (int) $blog_id !== get_current_blog_id() ) {
		return $url;
	}

	$wordpress_icon = includes_url( 'images/w-logo-gray-white-bg.png' );
	if ( $url && $url !== $wordpress_icon ) {
		return $url;
	}

	$size = (int) $size;
	$pixels = in_array( $size, array( 32, 180, 192, 270 ), true ) ? $size : 512;
	return geyk_asset( 'assets/site-icon-' . $pixels . '.png' );
}, 10, 3 );

function geyk_url( $page, $language, $query = '', $fragment = '' ) {
	$url = home_url( '/' );
	if ( 'index' !== $page || 'ko' !== $language ) {
		$url = add_query_arg( 'geyk_view', $page . ( 'en' === $language ? '.en' : '' ), $url );
	}
	if ( $query ) {
		wp_parse_str( $query, $args );
		$url = add_query_arg( $args, $url );
	}
	return $url . ( $fragment ? '#' . $fragment : '' );
}

function geyk_view() {
	if ( ! is_front_page() || is_paged() || is_preview() || is_feed() || is_embed() || ( is_singular() && post_password_required() ) ) {
		return '';
	}
	$view = isset( $_GET['geyk_view'] ) && is_string( $_GET['geyk_view'] )
		? wp_unslash( $_GET['geyk_view'] ) : 'index';
	$views = array( 'index', 'index.en', 'about', 'about.en', 'press', 'press.en', 'detail', 'detail.en' );
	return in_array( $view, $views, true ) ? $view : 'index';
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'geyk-renewal' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menu( 'primary', __( 'Primary menu', 'geyk-renewal' ) );
} );

add_filter( 'template_include', function ( $template ) {
	return geyk_view() ? get_theme_file_path( 'landing.php' ) : $template;
} );

add_filter( 'redirect_canonical', function ( $redirect ) {
	return geyk_view() && isset( $_GET['geyk_view'] ) ? false : $redirect;
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	$view = geyk_view();
	if ( ! $view ) {
		wp_enqueue_style( 'geyk-content', get_theme_file_uri( 'content.css' ), array(), $version );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
		return;
	}

	wp_enqueue_style( 'geyk-landing', geyk_asset( 'style.css' ), array(), $version );
	$page = strtok( $view, '.' );
	$lang = geyk_is_english( $view ) ? 'en' : 'ko';
	$scripts = array(
		'index'  => array( 'site', 'records', 'press', 'app' ),
		'about'  => array( 'site' ),
		'press'  => array( 'site', 'press' ),
		'detail' => array( 'site', 'records', 'detail' ),
	);
	$deps = array();
	foreach ( $scripts[ $page ] as $script ) {
		$handle = 'geyk-' . $script;
		wp_enqueue_script( $handle, geyk_asset( $script . '.js' ), $deps, $version, array( 'in_footer' => true ) );
		$deps[] = $handle;
	}

	$pages = array();
	foreach ( array_keys( $scripts ) as $name ) {
		$pages[ $name ] = esc_url_raw( geyk_url( $name, $lang ) );
	}
	wp_add_inline_script( 'geyk-site', 'window.geykRoutes = ' . wp_json_encode( array(
		'publicUrl' => trailingslashit( geyk_asset() ),
		'pages'     => $pages,
	), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
} );

function geyk_is_english( $view ) {
	return substr( $view, -3 ) === '.en';
}

add_filter( 'pre_get_document_title', function ( $title ) {
	$titles = array(
		'index'     => 'GEYK — 우리의 손으로 만드는 내일',
		'index.en'  => 'GEYK — A Future We Shape Together',
		'about'     => 'GEYK 소개 — 기후변화청년단체 GEYK',
		'about.en'  => 'About GEYK — Green Environment Youth Korea',
		'press'     => '언론 보도·기고 | GEYK',
		'press.en'  => 'Press Coverage and Opinion | GEYK',
		'detail'    => 'GEYK 활동 기록과 모집공고',
		'detail.en' => 'GEYK Activity and Recruitment Records',
	);
	return $titles[ geyk_view() ] ?? $title;
} );

add_filter( 'get_canonical_url', function ( $url, $post ) {
	$view = geyk_view();
	if ( ! $view || ! isset( $_GET['geyk_view'] ) || (int) $post->ID !== get_queried_object_id() ) {
		return $url;
	}
	$url = geyk_url( strtok( $view, '.' ), geyk_is_english( $view ) ? 'en' : 'ko' );
	if ( 0 === strpos( $view, 'detail' ) ) {
		foreach ( array( 'activity', 'recruit' ) as $key ) {
			if ( isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ) {
				$url = add_query_arg( $key, sanitize_key( wp_unslash( $_GET[ $key ] ) ), $url );
			}
		}
	}
	return $url;
}, 10, 2 );

require get_theme_file_path( 'analytics.php' );
