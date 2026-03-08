  <footer class="footer">
    <div class="footer-inner">
      <ul class="footer-spmenu">
        <li><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">WORKS 制作実績</a></li>
        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'company' ) ) ?: home_url( '/company/' ) ); ?>">COMPANY 会社概要</a></li>
      </ul>
      <div class="footer-info">
        <p class="footer-company">株式会社リープ</p>
        <address class="footer-address">
          〒141-0021 <br>
          東京都品川区上大崎3-5-8-1301</address>
        <p>03-6261-0581<br>
          <a href="mailto:office@le-ap.com">office@le-ap.com</a>
        </p>
        <?php
        $privacy_url = get_privacy_policy_url();
        if ( ! $privacy_url ) {
          $privacy_page = get_page_by_path( 'privacy' );
          $privacy_url = $privacy_page ? get_permalink( $privacy_page ) : home_url( '/privacy/' );
        }
        ?>
        <p class="footer-privacy"><a href="<?php echo esc_url( $privacy_url ); ?>">プライバシーポリシー</a></p>
        <p class="footer-copy">Copyright (C) <?php echo esc_html( date( 'Y' ) ); ?> leap all rights reserved.</p>
      </div>
      <div class="footer-pcmenu">
        <ul class="pcmenu__list">
          <li class="pcmenu__title">・WORKS 制作実績
            <ul class="pcmenu__sub">
              <?php
              $works_cats = leap_get_works_category_list();
              foreach ( $works_cats as $cat ) :
                ?><li class="pcmenu__item"><a href="<?php echo esc_url( $cat['url'] ); ?>" class="pcmenu__link"><?php echo esc_html( $cat['name'] ); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        </ul>
        <p class="pcmenu__title"><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'company' ) ) ?: home_url( '/company/' ) ); ?>">・COMPANY 会社概要</a>
        </p>
        <div class="footer-social">
          <a href="https://www.instagram.com/leap_com/" class="footer-social-link" aria-label="Instagram" target="_blank">
            <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/instagram.svg' ); ?>" alt="" class="footer-social-icon" width="48" height="48">
          </a>
        </div>
      </div>
      <div class="footer-social-sp">
        <a href="https://www.instagram.com/leap_com/" class="footer-social-link" aria-label="Instagram" >
          <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/instagram.svg' ); ?>" alt="" class="footer-social-icon" width="48" height="48">
        </a>
      </div>
    </div>
  </footer>
<?php wp_footer(); ?>
</body>
</html>
