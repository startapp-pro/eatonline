
var dishesPerLine = Math.floor($(".dishes-slider .swiper-wrapper").width() / 220);


var mySwiper = new Swiper('.swiper-container', {
  // Optional parameters
  direction: 'horizontal',
  // loop: true,
  slidesPerView: dishesPerLine,
  pagination: '.swiper-pagination',
  paginationClickable: true,
  speed: 400,
  spaceBetween: 15,
  // breakpoints: {
  //   320: {
  //     slidesPerView: 1,
  //     spaceBetween: 10
  //   },
  //   480: {
  //     slidesPerView: 1,
  //     spaceBetween: 20
  //   },
  //   640: {
  //     slidesPerView: 2,
  //     spaceBetween: 30
  //   },
  //   768: {
  //     slidesPerView: 2,
  //     spaceBetween: 15
  //   },
  //   992: {
  //     slidesPerView: 3,
  //     spaceBetween: 15
  //   },
  //   1200: {
  //     slidesPerView: 3,
  //     spaceBetween: 15
  //   },
  //   1400: {
  //     slidesPerView: 4,
  //     spaceBetween: 15
  //   }
  // },
});

//# sourceMappingURL=dishes.js.map
