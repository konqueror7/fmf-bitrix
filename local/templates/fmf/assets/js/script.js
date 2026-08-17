(function () {

  const burger = document.querySelector(".burger");
  const nav = document.querySelector(".nav");
  const header = document.querySelector(".header");
  let lastScrollY = window.scrollY;
  let scrollTicking = false;

  function updateHeaderVisibility() {
    const currentScrollY = window.scrollY;
    const navIsOpen = nav?.classList.contains("is-open");

    if (header) {
      header.classList.toggle("header--scrolled", currentScrollY > 0);
    }

    if (!header || navIsOpen) {
      header?.classList.remove("header--hidden");
    } else if (currentScrollY <= 0) {
      header.classList.remove("header--hidden");
    } else if (currentScrollY > lastScrollY) {
      header.classList.add("header--hidden");
    } else if (currentScrollY < lastScrollY) {
      header.classList.remove("header--hidden");
    }

    lastScrollY = currentScrollY;
    scrollTicking = false;
  }

  updateHeaderVisibility();

  window.addEventListener("scroll", () => {
    if (scrollTicking) return;
    scrollTicking = true;
    window.requestAnimationFrame(updateHeaderVisibility);
  }, { passive: true });

  function openNav(event) {
    event?.preventDefault();
    // nav?.classList.add("is-open");
    nav?.setAttribute("aria-hidden", "false");
    document.body.classList.add("nav-mobile-open");
    window.setTimeout(() => modalPhone?.focus(), 30);
  }

  function closeNav() {
    document.body.classList.remove("nav-mobile-open");
    // nav?.classList.remove("is-open");
    nav?.setAttribute("aria-hidden", "true");
  }

  function syncHeaderAfterNavClose() {
    if (window.scrollY > 0) {
      header?.classList.add("header--hidden");
    }
  }

  burger?.addEventListener("click", () => {
    const isOpen = nav?.classList.toggle("is-open");
    burger.setAttribute("aria-expanded", String(Boolean(isOpen)));
    if (!isOpen) {
      closeNav();
      syncHeaderAfterNavClose();
    } else {
      openNav();
    }
  });

  nav?.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      nav.classList.remove("is-open");
      closeNav();
      burger?.setAttribute("aria-expanded", "false");
      syncHeaderAfterNavClose();
    }
  });

  const modal = document.querySelector(".modal");
  const modalForm = document.querySelector(".modal__form");
  const modalStatus = document.querySelector(".modal-status");
  const modalPhone = document.querySelector('input[name="modal-phone"]');

  function openModal(event) {
    event?.preventDefault();
    modal?.classList.add("is-open");
    modal?.setAttribute("aria-hidden", "false");
    document.body.classList.add("modal-open");
    modalStatus.textContent = "";
    window.setTimeout(() => modalPhone?.focus(), 30);
  }

  function closeModal() {
    modal?.classList.remove("is-open");
    modal?.setAttribute("aria-hidden", "true");
    document.body.classList.remove("modal-open");
  }

  document.querySelectorAll(".js-open-modal").forEach((element) => {
    element.addEventListener("click", openModal);
  });

  document.querySelectorAll("[data-close-modal]").forEach((element) => {
    element.addEventListener("click", closeModal);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal?.classList.contains("is-open")) {
      closeModal();
    }
  });

  function maskPhone(input) {
    if (!input) return;

    input.addEventListener("input", () => {
      let digits = input.value.replace(/\D/g, "");
      if (digits.startsWith("8")) digits = `7${digits.slice(1)}`;
      if (!digits.startsWith("7")) digits = `7${digits}`;
      digits = digits.slice(0, 11);

      const code = digits.slice(1, 4);
      const first = digits.slice(4, 7);
      const second = digits.slice(7, 9);
      const third = digits.slice(9, 11);

      let value = "+7";
      if (code) value += ` (${code}`;
      if (code.length === 3) value += ")";
      if (first) value += ` ${first}`;
      if (second) value += `-${second}`;
      if (third) value += `-${third}`;

      input.value = value;
    });
  }

  document.querySelectorAll('input[type="tel"]').forEach(maskPhone);

  modalForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!modalForm.checkValidity()) {
      modalForm.reportValidity();
      return;
    }

    modalStatus.textContent = "Заявка отправлена.";
    modalForm.reset();
  });

  const DetailsKeyframes = [
    {height: '0px', opacity: 0},
    {height: 'auto', opacity: 1}
  ];
  const DetailsTiming = {
    duration: 300,
    easing: 'ease-in-out',
    fill: 'forwards'
  };
  // Определяем параметры анимации (время и кривая)
  const animTiming = {
    duration: 300,
    easing: 'ease-in-out'
  };
  document.querySelectorAll('details').forEach((el) => {
    const summary = el.querySelector('summary');
    const content = el.querySelector('p');
    summary.addEventListener('click', (e) => {
      e.preventDefault(); // Отменяем стандартное резкое открытие
      if (el.open) {
        // ===== СЦЕНАРИЙ: ПЛАВНОЕ ЗАКРЫТИЕ =====
        // 1. Фиксируем текущую высоту контента
        const startHeight = `${content.offsetHeight}px`;
        const endHeight = '0px';

        // 2. Запускаем анимацию в обратном порядке (opacity и height)
        const animation = content.animate({
          height: [startHeight, endHeight],
          opacity: [1, 0]
        }, animTiming);

        // 3. После завершения анимации убираем атрибут open
        animation.onfinish = () => {
          el.removeAttribute('open');
        };
      } else {
        // ===== СЦЕНАРИЙ: ПЛАВНОЕ ОТКРЫТИЕ =====
        // 1. Сначала открываем тег, чтобы браузер рассчитал высоту
        el.setAttribute('open', 'true');

        // 2. Получаем итоговую высоту контента и сбрасываем ее на 0 перед анимацией
        const startHeight = '0px';
        const endHeight = `${content.scrollHeight}px`;

        // 3. Запускаем анимацию появления
        content.animate({
          height: [startHeight, endHeight],
          opacity: [0, 1]
        }, animTiming);
      }
    });
  });

  function detailsCollapse(el) {
    const content = el.querySelector('p');
    if (el.open) {
      // ===== СЦЕНАРИЙ: ПЛАВНОЕ ЗАКРЫТИЕ =====
      // 1. Фиксируем текущую высоту контента
      const startHeight = `${content.offsetHeight}px`;
      const endHeight = '0px';
      console.log("startHeight", startHeight);
      console.log("endHeight", endHeight);
      console.log('animTiming', animTiming);

      // 2. Запускаем анимацию в обратном порядке (opacity и height)
      const animation = content.animate({
        height: [startHeight, endHeight],
        opacity: [1, 0]
      }, animTiming);

      // 3. После завершения анимации убираем атрибут open
      animation.onfinish = () => {
        el.removeAttribute('open');
        console.log("removeAttribute open");
      };
    }
  }

  document.querySelectorAll(".faq details").forEach((details) => {
    details.addEventListener("toggle", (e) => {
      e.preventDefault();
      if (!details.open) return;
      document.querySelectorAll(".faq details").forEach((other) => {
        if (other !== details) {
          detailsCollapse(other);
        }
      });
    });
  });

  if (window.innerWidth <= 1600) {
    const benefitsSwiper = new Swiper('.benefits__swiper', {
      mobileOnly: false,
      loop: false,
      allowTouchMove: true,
      spaceBetween: 16,
      slidesPerView: 'auto',
      slidesPerGroup: 1,
      observer: true,
      simulateTouch: true,
      observeParents: true,
      grabCursor: true,
      observeSlideChildren: true,
      navigation: {
        prevEl: ".benefits-prev",
        nextEl: ".benefits-next",
      },
    });
  }



 const audienceSwiper = new Swiper('.audience__swiper', {
    mobileOnly:false,
    loop: true,
    allowTouchMove: true,
    direction: "vertical",
    spaceBetween: 4,
    slidesPerView: 3,
    slidesPerGroup: 1,
    observer: true,
    simulateTouch: true,
    observeParents: true,
    grabCursor: true,
    observeSlideChildren: true,
    breakpoints: {
      835: {
        slidesPerView: 'auto',
        slidesPerGroup: 1,
        direction: "horizontal",
        spaceBetween: 24,
        navigation: {
          prevEl: ".audience-prev",
          nextEl: ".audience-next",
        }
      }
    },
  });
})();

document.addEventListener('DOMContentLoaded', function () {
  if (typeof BX !== 'undefined') {
    BX.ready(function() {
      ajaxFormAlt(document.querySelector('.contact-form'),'/include/forms/ajax/ajax.php');
      function ajaxFormAlt (obForm, link) {
        BX.bind(obForm, 'submit',BX.proxy(function (e) {
          BX.PreventDefault(e);
          obForm.getElementsByClassName('error-msg')[0].innerHTML = '';
          let xhr = new XMLHttpRequest();
          xhr.open('POST', link);
          xhr.onload = function () {
            if (xhr.status != 200) {
              alert(`Ошибка ${xhr.status}: ${xhr.statusText}`);
            } else {
              var json = JSON.parse(xhr.responseText)

              if (!json.success) {
                let errorStr = '';
                for (let fieldKey in json.errors) {
                  errorStr += json.errors[fieldKey] + '<br>';
                }
                // Ошибки вывести в элемент с классом error-msg
                obForm.querySelector('.error-msg').innerHTML = errorStr;
              } else {
                // Показываем сообщение об успешной отправке
                const formStatus = document.querySelector(".form-status");
                formStatus.textContent = json.message;
                // formStatus.textContent = "Заявка отправлена. Мы свяжемся с вами.";
                obForm.reset();
              }
            }
          }
          xhr.onerror = function() {
            alert("Запрос не удался");
          };
          // Передаем все данные из формы
          xhr.send(new FormData(obForm));
        }, obForm, link))
      }
    });
  } else {
    console.error("Битрикс не загружен на этой странице.");
  }
});