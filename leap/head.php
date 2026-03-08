<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php
// ================================
// OGP / SNS Meta
// ================================
global $post;

$site_name = get_bloginfo('name');
$site_desc = get_bloginfo('description');
$site_url  = home_url('/');
$default_img = get_template_directory_uri() . '/assets/img/leap_ojp.jpg';

// 初期値
$ogp_title = $site_name;
$ogp_desc  = $site_desc;
$ogp_url   = $site_url;
$ogp_img   = $default_img;
$ogp_type  = 'website';

// フロントページ
if ( is_front_page() ) {
  $ogp_title = $site_name;
  $ogp_desc  = $site_desc;
  $ogp_url   = $site_url;
}

// 制作事例（カスタム投稿 works）
elseif ( is_singular('works') ) {

  $ogp_title = get_the_title() . '｜' . $site_name;

  // ACF優先
  if ( function_exists('get_field') && get_field('work_type') ) {
    $ogp_desc = get_field('work_type');
  } else {
    $ogp_desc = wp_strip_all_tags( get_the_excerpt() );
  }

  $ogp_url  = get_permalink();
  $ogp_type = 'article';

  if ( has_post_thumbnail() ) {
    $ogp_img = get_the_post_thumbnail_url( null, 'full' );
  }
}

// 固定ページ
elseif ( is_page() ) {
  $ogp_title = get_the_title() . '｜' . $site_name;
  $ogp_desc  = wp_strip_all_tags( get_the_excerpt() );
  $ogp_url   = get_permalink();
  $ogp_type  = 'article';

  if ( has_post_thumbnail() ) {
    $ogp_img = get_the_post_thumbnail_url( null, 'full' );
  }
}

// 一覧ページ（works.php）
elseif ( is_post_type_archive('works') ) {
  $ogp_title = '制作事例｜' . $site_name;
  $ogp_desc  = '制作事例の一覧をご紹介します。';
  $ogp_url   = get_post_type_archive_link('works');
}
?>

<!-- OGP -->
<meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
<meta property="og:title" content="<?php echo esc_attr($ogp_title); ?>">
<meta property="og:description" content="<?php echo esc_attr($ogp_desc); ?>">
<meta property="og:type" content="<?php echo esc_attr($ogp_type); ?>">
<meta property="og:url" content="<?php echo esc_url($ogp_url); ?>">
<meta property="og:image" content="<?php echo esc_url($ogp_img); ?>">
<meta property="og:locale" content="ja_JP">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr($ogp_title); ?>">
<meta name="twitter:description" content="<?php echo esc_attr($ogp_desc); ?>">
<meta name="twitter:image" content="<?php echo esc_url($ogp_img); ?>">
	<?php wp_head(); ?>
</head>
