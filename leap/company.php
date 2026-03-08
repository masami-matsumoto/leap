<?php
/**
 * Template Name: Company
 * 会社概要ページ
 */
get_header();
?>
  <nav class="breadcrumb" aria-label="パンくずナビゲーション">
    <ol class="breadcrumb__list">
      <li class="breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>
      </li>
      <li class="breadcrumb__item">
        <span aria-current="page">会社概要</span>
      </li>
    </ol>
  </nav>

  <main>
    <section id="works" class="section section-works">
      <div class="section-inner">
        <h2 class="section-title">
          <span class="section-title-en"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/page-title.svg' ); ?>" alt="Company" width="340"
              height="40"></span>
          <span class="section-title-ja">会社概要</span>
        </h2>
        <div class="section-lead">
          <p>リープは、紙媒体のグラフィックデザインを中心に、立体物やWebまで幅広い領域に対応する制作会社です。</p>

          <p>商業デザインを専門としており、お客様との対話を大切にしながら、目的に合った最適な表現を一緒に形にしていくことを重視しています。</p>

          <p>目的や用途に合わせてデザインの方向性を柔軟に変えられる点を強みとし、「伝わりやすさ」や「売上への貢献」を意識した実践的なデザインをご提供しています。</p>

          <p>また、イラスト制作や雑貨（グリーティングカード等）のデザインも得意としており、商業デザインに必要な幅広い表現力でさまざまなニーズにお応えしています。</p>
        </div>
        <section class="section section-message">
          <header>
            <h3 class="section-title-ja section-subtitle">代表挨拶</h3>
          </header>
          <div class="message-inner">
            <figure class="message-img">
              <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/portrait.svg' ); ?>" alt="" width="290" height="360">
            </figure>
            <div class="message-body">
              <p>弊社はグラフィックデザインを中心とするデザイン会社です。リープ（Leap）は、「跳躍、飛躍」の意味。デザインでお客様の飛躍を支援することを目指します。</p>

              <p>「売上に貢献するデザイン」をコンセプトに、パッケージ、パンフレット、チラシ、広告、ロゴマーク、雑貨、イラスト、WEB等の制作業務をしております。</p>

              <p>お気軽にご連絡ください。どうぞよろしくお願いいたします。</p>

              <p class="pc-r">代表取締役<br>
                圓岡 太治</p>
            </div>
          </div>
        </section>
        <section class="section section-info">
          <header>
            <h3 class="section-title-ja section-subtitle">会社案内</h3>
          </header>
          <dl class="info-list">
            <dt>会社名</dt>
            <dd>株式会社 リープ</dd>
            <dt>所在地</dt>
            <dd>〒141-0021<br>
              東京都品川区上大崎3-5-8-1301<br>
              TEL 03-6261-0581<br>
              <a href="https://www.google.com/maps/place/%E3%82%A2%E3%82%AF%E3%83%AD%E3%82%B9%E7%9B%AE%E9%BB%92%E3%82%BF%E3%83%AF%E3%83%BC/@35.6341929,139.7170374,17z/data=!3m2!4b1!5s0x60188b1c8ca67747:0xd4b9eb92caefa73e!4m6!3m5!1s0x60188bf378185297:0xcf3435da705afa5d!8m2!3d35.6341886!4d139.7196177!16s%2Fg%2F11sw2v30_9?authuser=0&entry=tts&g_ep=EgoyMDI1MDgyNS4wIPu8ASoASAFQAw%3D%3D&skid=46474a1b-04a2-46d9-b891-10a603586814" target="_blank">Google Map</a>
            </dd>
            <dt>代表取締役</dt>
            <dd>圓岡 太治</dd>
            <dt>アートディレクター</dt>
            <dd>徳永 泰敏</dd>
            <dt>設立</dt>
            <dd>2025年</dd>
          </dl>
        </section>
        <section class="section section-services">
          <header>
            <h3 class="section-title-ja section-subtitle">事業内容</h3>
          </header>
         <ul role="list" class="services-list">
            <li>パッケージ、ポスター、カタログ、パンフレット、フライヤー、POP、DM、什器、ロゴマーク、名刺、封筒、のデザイン制作</li>
            <li>グリーティングカード、雑貨等の企画制作</li>
            <li>WEB サイト、SP 用動画の企画制作</li>
            <li>イラストレーション、コミックの企画制作</li>
            <li>新聞・雑誌・交通広告の企画制作</li>
            <li>PR 誌、各種出版物の企画制作</li>
            <li>その他</li>
          </ul>
        </section>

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
