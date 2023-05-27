window.onload = function () {
  var img = document.querySelectorAll('.detail-place-slider img');
  for (var i = 0, lenght = img.length; i < lenght; i++) {
    img[i].parentElement.style.width = img[i].width + 'px';
  }


  var mySwiper = new Swiper('.swiper-container', {

    // Navigation arrows
    nextButton: '.swiper-button-next',
    prevButton: '.swiper-button-prev',

    slidesPerView: 'auto',
    spaceBetween: 5,
    buttonDisabledClass: '' // убираем стили с disabled кнопок
  });
  

	
}

// tabs
var buttons, content;

buttons = document.querySelectorAll('.detail-menu-left button');

content = document.querySelectorAll('.detail-menu-content');

for (i = 0, length = buttons.length; i < length; i++) {
  (function (i, length) {
    buttons[i].onclick = function () {
      for (j = 0; j < length; j++) {
        if (j === i) {
          content[j].style.display = 'block';
          buttons[j].classList.add('active');
        } else {
          content[j].style.display = 'none';
          buttons[j].classList.remove('active');
        }
      }
    }
  })(i, length);
}

//# sourceMappingURL=detail.js.map

