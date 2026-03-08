<?php
/**
 * 404 Not Found Template
 * 存在しないページ用テンプレート
 */
get_header();
?>
  <nav class="breadcrumb" aria-label="パンくずナビゲーション">
    <ol class="breadcrumb__list">
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>
      </li>
      <li class="breadcrumb__item">
        <span aria-current="page">ページが見つかりませんでした</span>
      </li>
    </ol>
  </nav>

  <main>
    <section class="section section-404">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-ja">ページが見つかりませんでした</span>
        </h2>
        <div class="section-lead">
          <p>お探しのページは移動したか、削除されたか、URLが誤っている可能性があります。</p>
          <p>お手数ですが、下記リンクからトップページにお戻りいただくか、メニューより目的のページをお探しください。</p>
        </div>
        <div class="section-actions">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-outline">TOPページへ戻る</a>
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

