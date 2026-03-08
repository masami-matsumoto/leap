<?php get_template_part( 'head' ); ?>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <header class="header">
    <div class="header-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo _circle">
        <img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/logo.svg' ); ?>" alt="" width="150" height="50">
      </a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="spmenu contact-btn"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/contact@2x.png' ); ?>" alt="お問い合わせ"></a>
      <?php
      // 変更点：<ul class="nav-list"> を wp_nav_menu() に置換。theme_location=global で管理画面のメニュー順を反映。
      // Walker で a に nav-link / _circle を付与し、current-menu-item のとき is-current を付与。リンク内は SVG のみ（1件目=link1、2件目=link2）。
      // メニュー未割り当て時は従来どおり works・company の2リンクをフォールバック表示。
      ?>
      <nav class="nav" aria-label="メインナビゲーション">
        <?php
        if ( has_nav_menu( 'global' ) ) {
          wp_nav_menu( array(
            'theme_location' => 'global',
            'menu_class'     => 'nav-list',
            'container'      => false,
            'walker'         => new Leap_Nav_Menu_Walker(),
            'items_wrap'     => '<ul class="nav-list">%3$s</ul>',
          ) );
        } else {
          $company_url = get_permalink( get_page_by_path( 'company' ) ) ?: home_url( '/company/' );
          $works_current = is_post_type_archive( 'works' ) ? ' is-current' : '';
          $company_current = is_page_template( 'company.php' ) ? ' is-current' : '';
          ?>
        <ul class="nav-list">
          <li><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="nav-link<?php echo esc_attr( $works_current ); ?> _circle"><svg class="link-svg link1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 98.09 15.79" height="24" width="98"><g id="header"><g><path class="cls-1" d="M17.03,15.41h-2.38l-1.85-4.68-1.58-4.7-1.55,4.75-1.81,4.64h-2.38L0,.51h3.15l3.51,10.75L10.28.51h1.83l3.72,10.75L19.24.51h3.15l-5.36,14.9Z"/><path class="cls-1" d="M43.03,8.05c-.04,3.85-2.4,7.71-7.64,7.71s-7.66-3.77-7.66-7.68S30.23.21,35.39.21s7.68,3.94,7.64,7.83ZM30.49,8.11c.06,2.45,1.38,5.07,4.9,5.07s4.83-2.64,4.87-5.09c.04-2.51-1.36-5.32-4.87-5.32s-4.96,2.83-4.9,5.34Z"/><path class="cls-1" d="M62.57,15.41h-3.34l-4.34-4.98h-2.7v4.98h-2.81V.49c2.36,0,4.73.02,7.09.02,3.51.02,5.37,2.36,5.37,4.94,0,2.04-.94,4.11-3.77,4.68l4.51,5.09v.19ZM52.19,3.13v4.77h4.28c1.79,0,2.55-1.19,2.55-2.38s-.79-2.38-2.55-2.38h-4.28Z"/><path class="cls-1" d="M79.95.6l-6.62,7.13,7.17,7.51v.17h-3.47l-6.24-6.6v6.6h-2.81V.51h2.81v6.3l5.66-6.3h3.49v.09Z"/><path class="cls-1" d="M95.39,4.11c-.51-.85-1.92-1.66-3.53-1.66-2.09,0-3.09.87-3.09,1.98,0,1.3,1.53,1.66,3.32,1.87,3.11.38,6,1.19,6,4.75,0,3.32-2.94,4.75-6.26,4.75-3.04,0-5.38-.94-6.49-3.66l2.34-1.21c.66,1.64,2.38,2.36,4.19,2.36s3.43-.62,3.43-2.24c0-1.4-1.47-1.98-3.45-2.19-3.04-.36-5.85-1.17-5.85-4.51,0-3.06,3.02-4.32,5.77-4.34,2.32,0,4.73.66,5.85,2.96l-2.24,1.15Z"/></g></g></svg></a></li>
          <li><a href="<?php echo esc_url( $company_url ); ?>" class="nav-link<?php echo esc_attr( $company_current ); ?> _circle"><svg class="link-svg link2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 135.23 15.54" height="24" width="136"><g id="header"><g><path d="M13.56,13.33c-1.53,1.51-3.51,2.21-5.66,2.21C2.36,15.54.02,11.73,0,7.85-.02,3.96,2.51,0,7.9,0c2.02,0,3.94.77,5.47,2.28l-1.87,1.81c-.98-.96-2.3-1.4-3.6-1.4-3.6,0-5.15,2.68-5.13,5.17.02,2.47,1.45,5.04,5.13,5.04,1.3,0,2.77-.53,3.75-1.51l1.92,1.94Z"/><path d="M34.04,7.83c-.04,3.85-2.41,7.71-7.64,7.71s-7.66-3.77-7.66-7.68S21.25,0,26.4,0s7.68,3.94,7.64,7.83ZM21.51,7.9c.06,2.45,1.38,5.07,4.9,5.07s4.83-2.64,4.88-5.09c.04-2.51-1.36-5.32-4.88-5.32s-4.96,2.83-4.9,5.34Z"/><path d="M53.36,4.41l-4.85,6.47h-.55l-4.75-6.49v10.83h-2.81V.32h3.24l4.66,6.41L52.95.32h3.21v14.9h-2.81V4.41Z"/><path d="M70.09,10.81h-4.21v4.38h-2.81V.3c2.34,0,4.68-.02,7.02-.02,7.28,0,7.3,10.54,0,10.54ZM65.88,8.24h4.21c3.6,0,3.58-5.28,0-5.28h-4.21v5.28Z"/><path d="M92.3,12.39h-7.79l-1.28,2.81h-3.04L86.87.3h3.06l6.68,14.9h-3.07l-1.26-2.81ZM88.41,3.43l-2.77,6.34h5.54l-2.77-6.34Z"/><path d="M111.96.28h2.81v14.92h-1.75v.02l-7.83-10.07v10.05h-2.81V.3h2.28l7.3,9.24V.28Z"/><path d="M127.88,6.45l3.96-6.15h3.38v.13l-5.94,8.62v6.15h-2.81v-6.15L120.75.43v-.13h3.34l3.79,6.15Z"/></g></g></svg></a></li>
        </ul>
          <?php
        }
        ?>
      </nav>
    </div>
  </header>
  <button id="hamburger" class="hamburger js-button" aria-label="メニューを開く" aria-controls="spmenu" aria-expanded="false">
    <span class="hamburger__line" aria-hidden="true"></span></button>
  <nav id="spmenu" class="spmenu-container js-menu" aria-label="スマホ用メニュー">
    <div class="spmenu__inner">
      <div class="spmenu__contact"><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/contact@2x.png' ); ?>" alt="お問い合わせ" width="140"
            height="35"></a></div>
      <ul class="spmenu__list include-accordion scroll-control">
        <li class="spmenu__main _accordion"><button class="accordionBtn" type="button"><img
              src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/sp-link1@2x.png' ); ?>" alt="" width="160" height="16"></button>
          <ul class="spmenu__sub">
            <?php
            $works_cats = leap_get_works_category_list();
            foreach ( $works_cats as $cat ) :
              ?><li class="spmenu__item"><a href="<?php echo esc_url( $cat['url'] ); ?>" class="spmenu__link"><?php echo esc_html( $cat['name'] ); ?></a></li>
            <?php endforeach; ?>
            <li class="spmenu__item"><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>" class="spmenu__link">WORKS一覧</a></li>
          </ul>
        </li>
        <li class="spmenu__main"><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'company' ) ) ?: home_url( '/company/' ) ); ?>"><img src="<?php echo esc_url( LEAP_THEME_URI . '/assets/img/sp-link2@2x.png' ); ?>" alt="" width="200"
              height="16"></a>
        </li>
      </ul>
    </div>
  </nav>
