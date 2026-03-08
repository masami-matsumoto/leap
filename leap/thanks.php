<?php
/**
 * Template Name: Thanks
 * お問い合わせ完了ページ
 */
get_header();
?>
  <nav class="breadcrumb" aria-label="パンくずナビゲーション">
    <ol class="breadcrumb__list">
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>
      </li>
      <li class="breadcrumb__item">
        <span aria-current="page">お問い合わせ</span>
      </li>
    </ol>
  </nav>

  <main>
    <section id="contact" class="section section-contact">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/heading3.svg' ); ?>" alt="Contact" width="318"
              height="40"></span>
          <span class="section-title-ja">お問い合わせ</span>
        </h2>
        <div class="section-lead">
          <p>お問い合わせを受け付けました。</p>
          <p>この度はご連絡いただき、誠にありがとうございます。</p>
          <p>内容を確認のうえ、担当者よりご連絡いたします。<br>通常、営業日内のお問い合わせには、翌営業日までにご返信いたします。</p>
          <p>※お問い合わせ内容により、ご回答までお時間をいただく場合がございます。<br>あらかじめご了承ください。</p>
      </div>
       <div class="section-actions">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-outline">TOPページへ戻る</a>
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

