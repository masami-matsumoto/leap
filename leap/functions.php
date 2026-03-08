<?php
/**
 * LEAP theme functions
 * Requires: Custom Post Type UI (post_type: works, taxonomy: category), ACF (client_name, work_type for works).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LEAP_THEME_URI', get_template_directory_uri() );
define( 'LEAP_THEME_DIR', get_template_directory() );

function leap_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	// 外観＞メニューで「グローバルナビゲーション」を有効化（PC ナビ用）
	register_nav_menus( array(
		'global' => 'グローバルナビゲーション',
		'footer' => 'フッターナビゲーション',
	) );
}
add_action( 'after_setup_theme', 'leap_setup' );

/**
 * カスタム投稿タイプ works（制作事例）
 * /works をアーカイブ URL として有効化し、カテゴリーも利用可能にする。
 */
function leap_register_works_post_type() {
	register_post_type(
		'works',
		array(
			'labels'       => array(
				'name'          => '制作事例',
				'singular_name' => '制作事例',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'works',
				'with_front' => false,
			),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'taxonomies'   => array( 'category' ),
		)
	);
}
add_action( 'init', 'leap_register_works_post_type' );

function leap_scripts_styles() {
	$uri = LEAP_THEME_URI;
	wp_enqueue_style(
		'leap-google-fonts',
		'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Swiper を先に読み込み、フロントページ時のみ依存関係に追加
	$leap_styles_deps = array();
	if ( is_front_page() ) {
		wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', array(), '12' );
		$leap_styles_deps[] = 'swiper';
	}

	// メインスタイルは Swiper に依存させる（フロントページのみ）
	wp_enqueue_style( 'leap-styles', $uri . '/assets/css/styles.css', $leap_styles_deps, '1.0' );

	if ( is_post_type_archive( 'works' ) ) {
		wp_enqueue_style( 'leap-works', $uri . '/assets/css/works.css', array( 'leap-styles' ), '1.0' );
	}
	if ( is_page_template( 'company.php' ) ) {
		wp_enqueue_style( 'leap-company', $uri . '/assets/css/company.css', array( 'leap-styles' ), '1.0' );
	}

	wp_enqueue_script( 'leap-script', $uri . '/assets/js/script.js', array(), '1.0', true );
	if ( is_front_page() ) {
		wp_enqueue_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', array(), '12', true );
		wp_enqueue_script(
			'leap-front-works',
			$uri . '/assets/js/front-works.js',
			array( 'leap-script' ),
			'1.0',
			true
		);
		wp_localize_script(
			'leap-front-works',
			'leapWorksFilter',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'leap_works_filter' ),
				'taxonomy' => 'category',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'leap_scripts_styles' );

/**
 * 制作事例カテゴリー表示用の順序付きリスト（表示文言そのまま）
 */
function leap_get_works_category_list() {
	$names = array(
		'チラシ・ポスター',
		'広告・POP',
		'WEB制作',
		'パッケージ',
		'パンフレット',
		'ロゴ・名刺',
		'グッズ',
		'イラスト',
		'SNSバナー',
	);
	$terms_by_name = array();
	$terms = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$terms_by_name[ $t->name ] = $t;
		}
	}
	$list = array();
	foreach ( $names as $name ) {
		$slug = isset( $terms_by_name[ $name ] ) ? $terms_by_name[ $name ]->slug : sanitize_title( $name );
		$list[] = array(
			'name' => $name,
			'slug' => $slug,
			'url'  => add_query_arg( array( 'category_name' => $slug ), get_post_type_archive_link( 'works' ) ),
		);
	}
	return $list;
}

/**
 * 現在の works アーカイブで選択中カテゴリースラッグ（クエリから）
 */
function leap_current_works_category_slug() {
	if ( ! is_post_type_archive( 'works' ) ) {
		return '';
	}
	return get_query_var( 'category_name' ) ?: '';
}

/**
 * works アーカイブで category_name クエリをメインクエリに反映
 */
function leap_works_archive_category_filter( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'works' ) ) {
		// /works および /works/?category_name=... で必ず works のみ取得
		$query->set( 'post_type', 'works' );
		$cat = get_query_var( 'category_name' );
		if ( $cat ) {
			$query->set( 'category_name', $cat );
		}
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'leap_works_archive_category_filter' );

/**
 * Ajax: フロントページ「制作事例」用 works フィルター
 */
function leap_ajax_filter_works() {
	check_ajax_referer( 'leap_works_filter', 'nonce' );

	$term     = isset( $_POST['term'] ) ? sanitize_text_field( wp_unslash( $_POST['term'] ) ) : '';
	$taxonomy = isset( $_POST['taxonomy'] ) ? sanitize_key( wp_unslash( $_POST['taxonomy'] ) ) : 'category';
	$allowed  = array( 'category', 'works_category' );
	if ( ! in_array( $taxonomy, $allowed, true ) ) {
		$taxonomy = 'category';
	}

	$args = array(
		'post_type'      => 'works',
		'posts_per_page' => 10,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( $term && 'all' !== $term ) {
		$args['tax_query'] = array(
			array(
				'taxonomy'         => $taxonomy,
				'field'            => 'slug',
				'terms'            => $term,
				'include_children' => true,
			),
		);
	}

	$query = new WP_Query( $args );

	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$client = function_exists( 'get_field' ) ? get_field( 'client_name' ) : '';
			$type   = function_exists( 'get_field' ) ? get_field( 'work_type' ) : '';
			$img    = get_the_post_thumbnail_url( get_the_ID(), 'full' );
			if ( ! $img ) {
				$img = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
			}
			?>
        <li class="project-card marquee-card">
          <p class="project-card-client"><?php echo esc_html( $client ); ?></p>
          <p class="project-card-type"><?php echo esc_html( $type ); ?></p>
          <img src="<?php echo esc_url( $img ); ?>" alt="" class="project-card-img" width="400"
            height="300">
        </li>
			<?php
		}
	}
	$marquee_html = ob_get_clean();

	ob_start();
	if ( $query->have_posts() ) {
		$query->rewind_posts();
		while ( $query->have_posts() ) {
			$query->the_post();
			$client = function_exists( 'get_field' ) ? get_field( 'client_name' ) : '';
			$type   = function_exists( 'get_field' ) ? get_field( 'work_type' ) : '';
			$img    = get_the_post_thumbnail_url( get_the_ID(), 'full' );
			if ( ! $img ) {
				$img = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
			}
			?>
          <div class="swiper-slide">
            <div class="project-card">
              <p class="project-card-client"><?php echo esc_html( $client ); ?></p>
              <p class="project-card-type"><?php echo esc_html( $type ); ?></p>
              <img src="<?php echo esc_url( $img ); ?>" alt="" class="project-card-img"
                width="400" height="300">
            </div>
          </div>
			<?php
		}
	}
	$swiper_html = ob_get_clean();

	wp_reset_postdata();

	wp_send_json_success(
		array(
			'marquee' => $marquee_html,
			'swiper'  => $swiper_html,
		)
	);
}
add_action( 'wp_ajax_leap_filter_works', 'leap_ajax_filter_works' );
add_action( 'wp_ajax_nopriv_leap_filter_works', 'leap_ajax_filter_works' );

/**
 * PC ナビ用 Walker：nav-list / nav-link / _circle を付与し、
 * current-menu-item のとき is-current を付与。
 * SVG は「リンク先URL」によって安全に出し分ける（/works = link1, /company = link2）。
 */
class Leap_Nav_Menu_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth !== 0 ) {
			return;
		}

		$classes_array = (array) $item->classes;
		$is_current    = in_array( 'current-menu-item', $classes_array, true );
		$link_classes  = 'nav-link _circle' . ( $is_current ? ' is-current' : '' );

		$svg = $this->get_svg_for_item( $item );

		$output .= '<li class="' . esc_attr( implode( ' ', $classes_array ) ) . '">';
		$output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( trim( $link_classes ) ) . '"'
			. ( $item->target ? ' target="' . esc_attr( $item->target ) . '"' : '' )
			. '>' . $svg . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( $depth === 0 ) {
			$output .= '</li>';
		}
	}

	/**
	 * メニュー項目ごとに、リンク先 URL に基づいて SVG を決定。
	 * - /works アーカイブ → link1（WORKS）
	 * - /company ページ   → link2（COMPANY）
	 * - それ以外          → SVG なし
	 */
	private function get_svg_for_item( $item ) {
		$item_url = untrailingslashit( $item->url );

		// works アーカイブ URL
		$works_url  = '';
		$works_link = get_post_type_archive_link( 'works' );
		if ( $works_link ) {
			$works_url = untrailingslashit( $works_link );
		}

		// company ページ URL
		$company_url  = '';
		$company_page = get_page_by_path( 'company' );
		if ( $company_page ) {
			$company_url = untrailingslashit( get_permalink( $company_page ) );
		} else {
			$company_url = untrailingslashit( home_url( '/company/' ) );
		}

		if ( $works_url && $item_url === $works_url ) {
			return $this->get_svg( 'link1' );
		}

		if ( $company_url && $item_url === $company_url ) {
			return $this->get_svg( 'link2' );
		}

		// その他のメニュー項目には SVG を付けない（必要ならここでデフォルト SVG を指定）
		return '';
	}

	private function get_svg( $key ) {
		$svgs = array(
			'link1' => '<svg class="link-svg link1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 98.09 15.79" height="24" width="98"><g id="header"><g><path class="cls-1" d="M17.03,15.41h-2.38l-1.85-4.68-1.58-4.7-1.55,4.75-1.81,4.64h-2.38L0,.51h3.15l3.51,10.75L10.28.51h1.83l3.72,10.75L19.24.51h3.15l-5.36,14.9Z"/><path class="cls-1" d="M43.03,8.05c-.04,3.85-2.4,7.71-7.64,7.71s-7.66-3.77-7.66-7.68S30.23.21,35.39.21s7.68,3.94,7.64,7.83ZM30.49,8.11c.06,2.45,1.38,5.07,4.9,5.07s4.83-2.64,4.87-5.09c.04-2.51-1.36-5.32-4.87-5.32s-4.96,2.83-4.9,5.34Z"/><path class="cls-1" d="M62.57,15.41h-3.34l-4.34-4.98h-2.7v4.98h-2.81V.49c2.36,0,4.73.02,7.09.02,3.51.02,5.37,2.36,5.37,4.94,0,2.04-.94,4.11-3.77,4.68l4.51,5.09v.19ZM52.19,3.13v4.77h4.28c1.79,0,2.55-1.19,2.55-2.38s-.79-2.38-2.55-2.38h-4.28Z"/><path class="cls-1" d="M79.95.6l-6.62,7.13,7.17,7.51v.17h-3.47l-6.24-6.6v6.6h-2.81V.51h2.81v6.3l5.66-6.3h3.49v.09Z"/><path class="cls-1" d="M95.39,4.11c-.51-.85-1.92-1.66-3.53-1.66-2.09,0-3.09.87-3.09,1.98,0,1.3,1.53,1.66,3.32,1.87,3.11.38,6,1.19,6,4.75,0,3.32-2.94,4.75-6.26,4.75-3.04,0-5.38-.94-6.49-3.66l2.34-1.21c.66,1.64,2.38,2.36,4.19,2.36s3.43-.62,3.43-2.24c0-1.4-1.47-1.98-3.45-2.19-3.04-.36-5.85-1.17-5.85-4.51,0-3.06,3.02-4.32,5.77-4.34,2.32,0,4.73.66,5.85,2.96l-2.24,1.15Z"/></g></g></svg>',
			'link2' => '<svg class="link-svg link2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 135.23 15.54" height="24" width="136"><g id="header"><g><path d="M13.56,13.33c-1.53,1.51-3.51,2.21-5.66,2.21C2.36,15.54.02,11.73,0,7.85-.02,3.96,2.51,0,7.9,0c2.02,0,3.94.77,5.47,2.28l-1.87,1.81c-.98-.96-2.3-1.4-3.6-1.4-3.6,0-5.15,2.68-5.13,5.17.02,2.47,1.45,5.04,5.13,5.04,1.3,0,2.77-.53,3.75-1.51l1.92,1.94Z"/><path d="M34.04,7.83c-.04,3.85-2.41,7.71-7.64,7.71s-7.66-3.77-7.66-7.68S21.25,0,26.4,0s7.68,3.94,7.64,7.83ZM21.51,7.9c.06,2.45,1.38,5.07,4.9,5.07s4.83-2.64,4.88-5.09c.04-2.51-1.36-5.32-4.88-5.32s-4.96,2.83-4.9,5.34Z"/><path d="M53.36,4.41l-4.85,6.47h-.55l-4.75-6.49v10.83h-2.81V.32h3.24l4.66,6.41L52.95.32h3.21v14.9h-2.81V4.41Z"/><path d="M70.09,10.81h-4.21v4.38h-2.81V.3c2.34,0,4.68-.02,7.02-.02,7.28,0,7.3,10.54,0,10.54ZM65.88,8.24h4.21c3.6,0,3.58-5.28,0-5.28h-4.21v5.28Z"/><path d="M92.3,12.39h-7.79l-1.28,2.81h-3.04L86.87.3h3.06l6.68,14.9h-3.07l-1.26-2.81ZM88.41,3.43l-2.77,6.34h5.54l-2.77-6.34Z"/><path d="M111.96.28h2.81v14.92h-1.75v.02l-7.83-10.07v10.05h-2.81V.3h2.28l7.3,9.24V.28Z"/><path d="M127.88,6.45l3.96-6.15h3.38v.13l-5.94,8.62v6.15h-2.81v-6.15L120.75.43v-.13h3.34l3.79,6.15Z"/></g></g></svg>',
		);
		return isset( $svgs[ $key ] ) ? $svgs[ $key ] : '';
	}
}
