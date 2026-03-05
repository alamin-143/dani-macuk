const serviceItems = document.querySelectorAll(".service__item");

serviceItems.forEach((item) => {
  const title = item.querySelector(".service__title");

  title.addEventListener("click", function () {
    serviceItems.forEach((el) => el.classList.remove("active"));
    item.classList.add("active");
  });
});

// AOS Active
AOS.init({
  // Global settings:
  disable: false, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
  startEvent: "DOMContentLoaded", // name of the event dispatched on the document, that AOS should initialize on
  initClassName: "aos-init", // class applied after initialization
  animatedClassName: "aos-animate", // class applied on animation
  useClassNames: false, // if true, will add content of data-aos as classes on scroll
  disableMutationObserver: false, // disables automatic mutations' detections (advanced)
  debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
  throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)

  // Settings that can be overridden on per-element basis, by data-aos-* attributes:
  offset: 120, // offset (in px) from the original trigger point
  delay: 100, // values from 0 to 3000, with step 50ms
  duration: 1000, // values from 0 to 3000, with step 50ms
  easing: "ease-in-out", // default easing for AOS animations
  once: true, // whether animation should happen only once - while scrolling down
  mirror: false, // whether elements should animate out while scrolling past them
  anchorPlacement: "top-bottom", // defines which position of the element regarding to window should trigger the animation
});

// marquee slider active
const marqueeSlider = new Swiper(".marquee-slider", {
  spaceBetween: 20,
  // centeredSlides: true,
  speed: 6000,
  autoplay: {
    delay: 1,
  },
  loop: true,
  slidesPerView: "auto",
  allowTouchMove: false,
  disableOnInteraction: true,
});

// brands slider active
const brandsSlider = new Swiper(".brands__slider", {
  spaceBetween: 31,
  slidesPerView: 5,
  loop: true,
  speed: 1000,
  // autoplay: {
  //   delay: 1,
  // },
  breakpoints: {
    0: {
      spaceBetween: 16,
      slidesPerView: 3,
    },
    576: {
      spaceBetween: 16,
      slidesPerView: 4,
    },
    768: {
      spaceBetween: 20,
      slidesPerView: 5,
    },
    992: {
      spaceBetween: 31,
    },
  },
});
