<?php
/**
 * Works Archive (制作事例一覧)
 * 表示12件、ページネーション、カテゴリーフィルター。pre_get_posts で posts_per_page=12 と category_name を設定済み。
 */
get_header();

$current_cat = leap_current_works_category_slug();
$works_cats  = leap_get_works_category_list();

$privacy_url = get_privacy_policy_url();
if ( ! $privacy_url && get_page_by_path( 'privacy' ) ) {
  $privacy_url = get_permalink( get_page_by_path( 'privacy' ) );
}
if ( ! $privacy_url ) {
  $privacy_url = home_url( '/privacy/' );
}
?>
  <!-- パンくず -->
  <nav class="breadcrumb" aria-label="パンくずナビゲーション">
    <ol class="breadcrumb__list">
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>
      </li>
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">制作実績</a>
      </li>
      <?php if ( $current_cat ) : $term = get_term_by( 'slug', $current_cat, 'category' ); ?>
      <li class="breadcrumb__item">
        <span aria-current="page"><?php echo $term ? esc_html( $term->name ) : esc_html( $current_cat ); ?></span>
      </li>
      <?php endif; ?>
    </ol>
  </nav>

  <main>
    <section id="works" class="section section-works">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/heading1.svg' ); ?>" alt="Works" width="245"
              height="40"></span>
          <span class="section-title-ja">制作実績</span>
        </h2>

        <ul class="works-categories" role="list">
          <li class="works-all">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="works-cat-btn<?php echo ! $current_cat ? ' is-active' : ''; ?>">WORKS一覧</a>
          </li>
          <?php
          $index = 0;
          foreach ( $works_cats as $cat ) :
            $index++;
            $is_active = ( $current_cat === $cat['slug'] );
          ?>
          <li class="works-sub<?php echo (int) $index; ?>">
            <a
              href="<?php echo esc_url( $cat['url'] ); ?>"
              class="works-cat-btn<?php echo $is_active ? ' is-active' : ''; ?>"
              data-term="<?php echo esc_attr( $cat['slug'] ); ?>"
            >
              <?php echo esc_html( $cat['name'] ); ?>
            </a>
          </li>
          <?php endforeach; ?>
          <li class="pc-none"><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="works-cat-btn">WORKS 一覧</a></li>
        </ul>
        <div class="section-lead">
          <p>商業デザインを中心に、これまでに手がけた制作事例を掲載しています。<br>
            チラシ・ポスター、商品パッケージ、販促物、パンフレット、広告物、Webサイトのデザイン制作まで、多様な媒体・用途に合わせて対応しています。</p>

          <p>目的に応じた最適な表現を追求し、企業や店舗の価値を伝えるデザインをご提案しています。</p>
        </div>
        <ul class="project-list" role="list">
          <?php
          if ( have_posts() ) :
            while ( have_posts() ) :
              the_post();
              $client = function_exists( 'get_field' ) ? get_field( 'client_name' ) : '';
              $type  = function_exists( 'get_field' ) ? get_field( 'work_type' ) : '';
              $category = function_exists( 'get_field' ) ? get_field( 'category_name' ) : '';
              $img = get_the_post_thumbnail_url( get_the_ID(), 'full' );
              if ( ! $img ) {
                $img = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
              }
          ?>
          <li class="project-card">
            <p class="project-card-client"><?php echo esc_html( $client ); ?></p>
            <p class="project-card-type"><?php echo esc_html( $type ); ?></p>
            <p class="project-card-category"><?php echo esc_html( $category ); ?></p>
            <img src="<?php echo esc_url( $img ); ?>" alt="" class="project-card-img"
              width="400" height="300">
          </li>
          <?php
            endwhile;
          endif;
          ?>
        </ul>
        <?php
        $big   = 999999999;
        $args  = array(
          'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
          'format'    => '?paged=%#%',
          'current'   => max( 1, get_query_var( 'paged' ) ),
          'total'     => $GLOBALS['wp_query']->max_num_pages,
          'prev_text' => 'Prev',
          'next_text' => 'Next',
          'type'      => 'array',
        );
        $links = paginate_links( $args );
        if ( $links ) :
          echo '<ol class="pagination">';
          foreach ( $links as $link ) {
            if ( strpos( $link, 'prev' ) !== false ) {
              echo '<li class="prev">' . $link . '</li>';
            } elseif ( strpos( $link, 'next' ) !== false ) {
              echo '<li class="next">' . $link . '</li>';
            } elseif ( strpos( $link, 'current' ) !== false ) {
              echo '<li aria-current="page" class="current">' . esc_html( trim( strip_tags( $link ) ) ) . '</li>';
            } else {
              echo '<li>' . $link . '</li>';
            }
          }
          echo '</ol>';
        endif;
        ?>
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
