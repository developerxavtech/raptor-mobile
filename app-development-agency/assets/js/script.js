"use strict";

$(document).ready(function(){
    

$(".main-slider").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  dots: true,
  arrows: false,
  responsive: [
    {
      breakpoint: 900,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
      },
    },
  ],
});

$(".client-slider").slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  dots: false,
  arrows: false,
});

$(".main-portfolio-slider").slick({
  centerMode: true,
  centerPadding: "0px",
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  arrows: false,
  dots: true,
  responsive: [
    {
      breakpoint: 1366,
      settings: {
        autoplay: true,
        autoplaySpeed: 2000,
        arrows: false,
        dots: true,
        slidesToShow: 3,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 1024,
      settings: {
        centerMode: false,
        slidesToShow: 2,
        slidesToScroll: 1,
        dots: true,
      },
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        dots: true,
      },
    },
    {
      breakpoint: 561,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        dots: true,
      },
    },
  ],
});
});

$(".toggle-sticky").click(function () {
  $(".form_div").toggleClass("active");
  $(".toggle-sticky").toggleClass("active");
});

$(function () {
  var hasBeenTrigged = false;
  $(window).scroll(function () {
    if ($(window).width() < 767) {
      return false;
    } else if ($(this).scrollTop() >= 100 && !hasBeenTrigged) {
      // if scroll is greater/equal then 100 and hasBeenTrigged is set to false.
      $(".form_div").addClass("active");
      $(".toggle-sticky").addClass("active");
      hasBeenTrigged = true;
    }
  });
});


$('.counter').counterUp({
  delay: 10,
  time: 1000
});


(function () {
    // Get full current URL (includes query + hash if present)
    var fullUrl = window.location.href;

    // Remove hash (#section) because canonical should not include it
    fullUrl = fullUrl.split('#')[0];

    // Check if canonical already exists
    var canonical = document.querySelector("link[rel='canonical']");

    if (!canonical) {
        canonical = document.createElement("link");
        canonical.setAttribute("rel", "canonical");
        document.head.appendChild(canonical);
    }

    canonical.setAttribute("href", fullUrl);
})();
