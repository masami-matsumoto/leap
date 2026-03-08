document.addEventListener('DOMContentLoaded', () => {
  if (typeof leapWorksFilter === 'undefined') return;

  const buttons = document.querySelectorAll('.section-works .works-cat-btn[data-term]');
  const marquee = document.getElementById('js-marquee');
  const swiperWrapper = document.querySelector('.section-projects .swiper-wrapper');

  if (!buttons.length || !marquee || !swiperWrapper) return;

  const attachMarqueeHover = () => {
    const items = marquee.querySelectorAll('.marquee-card');
    items.forEach(item => {
      item.addEventListener('mouseenter', () => {
        marquee.classList.add('marquee-paused');
      });
      item.addEventListener('mouseleave', () => {
        marquee.classList.remove('marquee-paused');
      });
    });
  };

  const updateProjects = (term, activeButton) => {
    const formData = new FormData();
    formData.append('action', 'leap_filter_works');
    formData.append('nonce', leapWorksFilter.nonce);
    formData.append('term', term || '');
    formData.append('taxonomy', leapWorksFilter.taxonomy || 'category');

    fetch(leapWorksFilter.ajax_url, {
      method: 'POST',
      body: formData,
    })
      .then(response => response.json())
      .then(json => {
        if (!json || !json.success || !json.data) return;

        marquee.innerHTML = json.data.marquee || '';
        swiperWrapper.innerHTML = json.data.swiper || '';

        // ボタンの状態更新
        buttons.forEach(btn => btn.classList.remove('is-active'));
        if (activeButton) {
          activeButton.classList.add('is-active');
        }

        // marquee のホバー挙動を再付与
        attachMarqueeHover();

        // Swiper 再初期化
        if (typeof swiper !== 'undefined' && swiper) {
          swiper.destroy(true, true);
          swiper = null;
        }
        if (typeof initSwiper === 'function') {
          initSwiper();
        }
      })
      .catch(() => {
        // エラー時は何もしない（静かに失敗）
      });
  };

  buttons.forEach(button => {
    button.addEventListener('click', event => {
      // a要素としてhrefが指定されている場合は、通常のリンク遷移を優先する
      if (button.tagName === 'A' && button.getAttribute('href')) {
        return;
      }

      event.preventDefault();
      const term = button.dataset.term || '';
      updateProjects(term, button);
    });
  });

  // 初期状態の marquee にもホバー挙動を付与
  attachMarqueeHover();
});

