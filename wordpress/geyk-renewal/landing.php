<?php
defined( 'ABSPATH' ) || exit;

$view = geyk_view();
$page = strtok( $view, '.' );
$language = geyk_is_english( $view ) ? 'en' : 'ko';
$body_class = array( 'about' => 'record-page', 'detail' => 'record-page', 'press' => 'press-page' );
$descriptions = array(
	'index'    => '청년이 주도하는 기후행동, GEYK. 지난 활동과 멤버 모집 소식을 만나보세요.',
	'index.en' => 'Youth-led climate action at GEYK. Explore our past activities and recruitment news.',
	'about'    => '기후변화청년단체 GEYK의 활동, 미션과 비전을 소개합니다.',
	'about.en' => 'Learn about GEYK’s activities, mission, and vision.',
	'press'    => 'GEYK의 언론 보도와 기고를 최신순으로 확인하세요.',
	'press.en' => 'Browse GEYK press coverage and opinion pieces, newest first.',
);
?>
<!doctype html>
<html lang="<?php echo esc_attr( $language ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<?php if ( isset( $descriptions[ $view ] ) ) : ?>
		<meta name="description" content="<?php echo esc_attr( $descriptions[ $view ] ); ?>">
	<?php endif; ?>
	<link rel="preload" href="<?php echo esc_url( geyk_asset( 'assets/fonts/PretendardVariable.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class( $body_class[ $page ] ?? '' ); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'views/' . $view ); ?>
<?php wp_footer(); ?>
</body>
</html>
