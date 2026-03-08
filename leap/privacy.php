<?php
/**
 * Template Name: Privacy
 * プライバシーポリシーページ
 */
get_header();
?>
  <nav class="breadcrumb" aria-label="パンくずナビゲーション">
    <ol class="breadcrumb__list">
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>
      </li>
      <li class="breadcrumb__item">
        <span aria-current="page">プライバシーポリシー</span>
      </li>
    </ol>
  </nav>

  <main>
    <section class="section section-policy">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/privacy-policy.svg' ); ?>" alt="privacy policy" width="460"
              height="40"></span>
          <span class="section-title-ja">プライバシーポリシー</span>
        </h2>
        <div class="section-lead">
          <p>株式会社リープ（以下、「当社」といいます。）は、当社が運営するWebサイト（以下、「本サイト」といいます。）において取得する個人情報の取扱いについて、以下のとおりプライバシーポリシーを定め、<br>
            個人情報の保護に努めます｡</p>
        </div>
        <div class="post-body">
          <h3>1. 個人情報の取得について</h3>
          <p>当社は、本サイトのお問い合わせフォーム等を通じて、お名前、メールアドレス、会社名、電話番号、その他お問い合わせ内容に含まれる個人情報を取得する場合があります。</p>

          <h3>2. 個人情報の利用目的</h3>
          <p>当社は、取得した個人情報を以下の目的の範囲内で利用いたします。</p>
          <ul>
            <li>お問い合わせへの対応およびご連絡のため</li>
            <li>当社サービスに関するご案内・ご提案のため</li>
            <li>サービス向上を目的とした参考・分析のため</li>
          </ul>

          <h3>3.個人情報の管理について</h3>
          <p>当社は、取得した個人情報について、漏えい、滅失、改ざん、不正アクセス等を防止するため、適切な安全管理措置を講じ、厳重に管理いたします。</p>

          <h3>4. 個人情報の第三者提供について</h3>
          <p>当社は、次の場合を除き、取得した個人情報を第三者に提供することはありません。</p>
          <ul>
            <li>ご本人の同意がある場合</li>
            <li>法令に基づき開示が求められた場合</li>
          </ul>

          <h3>5. 個人情報の委託について</h3>
          <p>当社は、業務遂行上必要な範囲において、個人情報の取扱いを外部業者に委託する場合があります。その際は、適切な管理・監督を行います。</p>

          <h3>6. クッキー（Cookie）等の利用について</h3>
          <p>本サイトでは、利便性向上やアクセス解析のため、Cookie（クッキー）を使用する場合があります。Cookieにより取得される情報には、個人を特定する情報は含まれません。<br>
            ※ブラウザの設定によりCookieの使用を拒否することが可能ですが、その場合、本サイトの一部機能がご利用いただけない場合があります。</p>

          <h3>7. 個人情報の開示・訂正・削除について</h3>
          <p>ご本人から自己の個人情報について、開示・訂正・削除等のご希望があった場合には、合理的な範囲で速やかに対応いたします。</p>

          <h3>8. プライバシーポリシーの変更について</h3>
          <p>当社は、法令の改正やサービス内容の変更等に応じて、本プライバシーポリシーの内容を適宜見直し、改善することがあります。変更後の内容は、本サイト上に掲載した時点で効力を生じるものとします。</p>

          <h3>9. お問い合わせ窓口</h3>
          <p>本ポリシーに関するお問い合わせは、下記までご連絡ください。</p>
          <address>
            株式会社リープ<br>
            〒141-0021<br>
            東京都品川区上大崎3-5-8-1301<br>
            TEL：03-6261-0581<br>
            代表取締役：圓岡太治
          </address>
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
