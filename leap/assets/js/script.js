window.addEventListener("load", () => {
  const button = document.querySelector(".js-button");
  const menu = document.querySelector(".js-menu");
  const links = document.querySelectorAll(".spmenu__link");

  let isMenuOpen = false;

  const toggleMenu = () => {
    isMenuOpen = !isMenuOpen;

    button.classList.toggle("is-active", isMenuOpen);
    menu.classList.toggle("is-active", isMenuOpen);

    button.setAttribute("aria-expanded", isMenuOpen.toString());
    button.setAttribute("aria-label", isMenuOpen ? "メニューを閉じる" : "メニューを開く");
    document.body.style.overflow = isMenuOpen ? "hidden" : "";
  };

  const handleKeydown = (e) => {
    if (e.key === "Escape" && isMenuOpen) {
      toggleMenu();
    }
  };

  if (button) {
    button.addEventListener("click", toggleMenu);
  }
  document.addEventListener("keydown", handleKeydown);

  links.forEach(link => {
    link.addEventListener("click", () => {
      button.classList.remove("is-active");
      menu.classList.remove("is-active");
    });
  });
});


const button = document.querySelector('.js-backToTop');

button.addEventListener('click', () => {
  window.scroll({
    top: 0,
    behavior: "smooth"
  });
});

window.addEventListener('scroll', () => {
  if (window.scrollY > 100) {
    button.classList.add('is-active');
  } else {
    button.classList.remove('is-active');
  }
});

// アコーディオン
const slideDown = function (el) {
  el.style.height = 'auto';
  let h = el.offsetHeight;
  el.animate({
    height: [0, h + 'px']
  }, {
    duration: 300,
  });
  el.style.height = 'auto';
  el.setAttribute('aria-hidden', 'false');
};


const slideUp = function (el) {
  let h = el.offsetHeight;
  el.style.height = h + 'px';
  el.animate({
    height: [h + 'px', 0]
  }, {
    duration: 300,
  });
  el.style.height = 0;
  el.setAttribute('aria-hidden', 'true');
};

let activeIndex = null;


const accordions = document.querySelectorAll('.include-accordion');
accordions.forEach(function (accordion) {


  const accordionBtns = accordion.querySelectorAll('.accordionBtn');
  accordionBtns.forEach(function (accordionBtn, index) {
    accordionBtn.addEventListener('click', function (e) {
      activeIndex = index;
      const isActive = e.target.parentNode.classList.toggle('active');
      accordionBtn.setAttribute('aria-expanded', isActive ? 'true' : 'false');
      const content = accordionBtn.nextElementSibling;
      if (isActive) {
        slideDown(content);
      } else {
        slideUp(content);
      }
      accordionBtns.forEach(function (accordionBtn, index) {
        if (activeIndex !== index) {
          accordionBtn.parentNode.classList.remove('active');
          accordionBtn.setAttribute('aria-expanded', 'false');
          const openedContent = accordionBtn.nextElementSibling;
          slideUp(openedContent);
        }
      });

      let container = accordion.closest('.scroll-control');
      if (!isActive && container) {
        container.classList.remove('active')
      } else if (container !== null) {
        container.classList.add('active')
      }
    });
  });
});

// Swiper
let swiper;

function initSwiper() {
  if (window.innerWidth < 768) {
    if (!swiper) {
      swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        loop: true,
        loopAdditionalSlides: 1,
        coverflowEffect: {
          rotate: 50,
          stretch: 0,
          depth: 100,
          modifier: 1,
          slideShadows: true,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    }
  } else {
    if (swiper) {
      swiper.destroy(true, true);
      swiper = null;
    }
  }
}

window.addEventListener("load", initSwiper);
window.addEventListener("resize", initSwiper);

// marquee
const items = document.querySelectorAll('.marquee-card');
const marqueeInner = document.getElementById('js-marquee');

items.forEach(item => {
  item.addEventListener('mouseenter', () => {
    marqueeInner.classList.add('marquee-paused');
  });

  item.addEventListener('mouseleave', () => {
    marqueeInner.classList.remove('marquee-paused');
  });
});

// WORKS一覧スマホボタンのアクティブ状態同期
document.addEventListener('DOMContentLoaded', () => {
  const allBtn = document.querySelector('.works-all .works-cat-btn.is-active');
  const spAllBtn = document.querySelector('.pc-none .works-cat-btn');

  if (allBtn && spAllBtn) {
    spAllBtn.classList.add('is-active');
  }
});