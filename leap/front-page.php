<?php
/**
 * Front Page Template
 * 表示件数10件（marqueeは同10件を2回＝計20要素でシームレス無限ループ）、works・ACF・アイキャッチ。
 */
get_header();

$works_query = new WP_Query( array(
	'post_type'      => 'works',
	'posts_per_page' => 10,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

// marquee 用：10件を配列に格納し、DOM で2回（計20要素）出力してシームレス無限ループ用にする
$marquee_items = array();
if ( $works_query->have_posts() ) {
	while ( $works_query->have_posts() ) {
		$works_query->the_post();
		$client   = function_exists( 'get_field' ) ? get_field( 'client_name' ) : '';
		$type     = function_exists( 'get_field' ) ? get_field( 'work_type' ) : '';
		$category = function_exists( 'get_field' ) ? get_field( 'category_name' ) : '';
    $category_url = function_exists( 'get_field' ) ? get_field( 'category_url' ) : ''; 
		$img      = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		if ( ! $img ) {
			$img = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
		}
		ob_start();
		?>
        <li class="project-card marquee-card">
           <?php if ( $category_url ) : // URLが設定されている場合にリンクを作成 ?>
        <a href="<?php echo esc_url( $category_url ); ?>" class="project-card-link">
      <?php endif; ?>
          <p class="project-card-client"><?php echo esc_html( $client ); ?></p>
          <p class="project-card-type"><?php echo esc_html( $type ); ?></p>
          <p class="project-card-category"><?php echo esc_html( $category ); ?></p>
          <img src="<?php echo esc_url( $img ); ?>" alt="" class="project-card-img" width="400"
            height="300">
            <?php if ( $category_url ) : // リンクの閉じタグ ?>
        </a>
      <?php endif; ?>
        </li>
		<?php
		$marquee_items[] = ob_get_clean();
	}
	wp_reset_postdata();
}
?>
  <main>
    <section class="hero">
      <div class="hero-inner">
        <div class="hero-heading">
          <p class="hero-label"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/hero@2x.png' ); ?>" alt="Design Studio"></p>
            <video class="mask" src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/leapFV.mp4' ); ?>" autoplay muted playsinline
              loop width="100%" height="auto">
            </video>
        </div>
        <picture class="hero-tagline">
          <source media="(width > 768px)" srcset="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/title.svg' ); ?>" width="788" height="183">
          <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/title-sp.svg' ); ?>" alt="" width="345" height="80">
        </picture>
        <div class="hero-card">
          <div class="pen"> </div>
          <h2 class="hero-card-title">リープは、目的に合わせて<br class="sp-br">価値を伝える、<br>実践的なデザインを製作します。</h2>
          <div class="hero-card-body">
            <p>
              私たちリープは、パッケージ、販促物、広告、パンフレット、Webサイトなど、幅広い商業デザインを手がけるデザイン会社です。お客様との対話を通じて、伝えたい価値とユーザーの期待をつなぎ、目的に沿った最適なデザインを形にしています。
            </p>
            <p>デザインは見た目を整えるものではなく、その背景にある想いや機能を正しく伝えるための手段。紙・Webを問わず本質を見極め、手に取られ、選ばれ、信頼につながるデザインを提供します。</p>
          </div>
        </div>
      </div>
    </section>
    <section id="works" class="section section-works">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/heading1.svg' ); ?>" alt="Works" width="245"
              height="40"></span>
          <span class="section-title-ja">制作実績</span>
        </h2>
        <div class="section-lead">
          <p>幅広い商業デザインの制作実績を掲載しています。販促物、商品パッケージ、パンフレット、広告物、Webサイトまで多様な媒体に対応し、目的に合わせた最適な表現をご提案しています。</p>
          <p>​掲載以外の実績も多数ございますので、お気軽にお問い合わせください。</p>
        </div>
        <ul class="works-categories" role="list">
          <?php
          $works_cats = leap_get_works_category_list();
          foreach ( $works_cats as $cat ) :
            ?>
          <li>
            <a href="<?php echo esc_url( $cat['url'] ); ?>" class="works-cat-btn" data-term="<?php echo esc_attr( $cat['slug'] ); ?>">
              <?php echo esc_html( $cat['name'] ); ?>
            </a>
          </li>
          <?php endforeach; ?>
          <li class="works-sp"><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="works-cat-btn">WORKS 一覧</a></li>
          <li class="works-cta-wrap">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="btn btn-outline">WORKS 一覧</a>
          </li>
        </ul>
      </div>
    </section>

    <section id="projects" class="section section-projects">
      <h2 class="section-title">
        <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/heading2.svg' ); ?>" alt="Projects" width="358px"
            height="40"></span>
        <span class="section-title-ja">制作事例</span>
      </h2>
      <p class="section-lead">制作事例の一部をご紹介します。</p>
      <div class="marquee-container">
        <ul id="js-marquee" class="marquee-inner" role="list">
          <?php
          foreach ( array( 1, 2 ) as $repeat ) {
            foreach ( $marquee_items as $item_html ) {
              echo $item_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
          }
          ?>
        </ul>
      </div>
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <?php
          if ( $works_query->have_posts() ) :
            $works_query->rewind_posts();
            while ( $works_query->have_posts() ) :
              $works_query->the_post();
              $client = function_exists( 'get_field' ) ? get_field( 'client_name' ) : '';
              $type  = function_exists( 'get_field' ) ? get_field( 'work_type' ) : '';
               $category  = function_exists( 'get_field' ) ? get_field( 'category_name' ) : '';
                $category_url = function_exists( 'get_field' ) ? get_field( 'category_url' ) : ''; 
              $img   = get_the_post_thumbnail_url( get_the_ID(), 'full' );
              if ( ! $img ) {
                $img = LEAP_THEME_URI . '/assets/img/placeholder.png';
              }
          ?>
          <div class="swiper-slide">
            <div class="project-card">
              <?php if ( $category_url ) : // URLが設定されている場合にリンクを作成 ?>
        <a href="<?php echo esc_url( $category_url ); ?>" class="project-card-link">
      <?php endif; ?>
              <p class="project-card-client"><?php echo esc_html( $client ); ?></p>
              <p class="project-card-type"><?php echo esc_html( $type ); ?></p>
              <p class="project-card-category"><?php echo esc_html( $category ); ?></p>
              <img src="<?php echo esc_url( $img ); ?>" alt="" class="project-card-img"
                width="400" height="300">
                <?php if ( $category_url ) : // リンクの閉じタグ ?>
        </a>
      <?php endif; ?>
            </div>
          </div>
          <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>
        <div class="swiper-button-prev">
        </div>
        <div class="swiper-button-next">
        </div>
      </div>
    </section>

    <section id="contact" class="section section-contact">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/heading3.svg' ); ?>" alt="Contact" width="318px"
              height="40"></span>
          <span class="section-title-ja">お問い合わせ</span>
        </h2>
        <div class="section-lead">
          <p>Webサイトのデザイン制作まで幅広く対応し、目的に応じた最適な表現をご提案いたします。伝えたい内容を丁寧に整理し、成果につながるクリエイティブでサポートいたします。
            まずはお気軽にご相談ください。</p>

          <p>※営業時間内のお問い合わせは基本翌日までにご返信いたします。
            お問い合わせ内容によっては、返信にお時間いただきますので予めご了承ください。</p>
        </div>
        <div class="contact-inner">
        <?php echo do_shortcode('[contact-form-7 id="c291de7" title="コンタクトフォーム 1" html_class="contact-form"]'); ?>
        </div>
      </div>
    </section>
    <div class="sticky-cta">
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
        <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/sticky@2x.png' ); ?>" alt="お問い合わせ">
      </a>
    </div>
    <a href="#top" class="js-backToTop btn-pagetop" aria-label="ページ上部に戻る">TOP</a>
  </main>
<?php get_footer(); ?>
