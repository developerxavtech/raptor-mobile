/*!rangeslider.js - v2.1.1 | (c) 2016 @andreruffert | MIT license | https://github.com/andreruffert/rangeslider.js*/!function(a){"use strict";"function"==typeof define&&define.amd?define(["jquery"],a):"object"==typeof exports?module.exports=a(require("jquery")):a(jQuery)}(function(a){"use strict";function b(){var a=document.createElement("input");return a.setAttribute("type","range"),"text"!==a.type}function c(a,b){var c=Array.prototype.slice.call(arguments,2);return setTimeout(function(){return a.apply(null,c)},b)}function d(a,b){return b=b||100,function(){if(!a.debouncing){var c=Array.prototype.slice.apply(arguments);a.lastReturnVal=a.apply(window,c),a.debouncing=!0}return clearTimeout(a.debounceTimeout),a.debounceTimeout=setTimeout(function(){a.debouncing=!1},b),a.lastReturnVal}}function e(a){return a&&(0===a.offsetWidth||0===a.offsetHeight||a.open===!1)}function f(a){for(var b=[],c=a.parentNode;e(c);)b.push(c),c=c.parentNode;return b}function g(a,b){function c(a){"undefined"!=typeof a.open&&(a.open=a.open?!1:!0)}var d=f(a),e=d.length,g=[],h=a[b];if(e){for(var i=0;e>i;i++)g[i]=d[i].style.cssText,d[i].style.setProperty?d[i].style.setProperty("display","block","important"):d[i].style.cssText+=";display: block !important",d[i].style.height="0",d[i].style.overflow="hidden",d[i].style.visibility="hidden",c(d[i]);h=a[b];for(var j=0;e>j;j++)d[j].style.cssText=g[j],c(d[j])}return h}function h(a,b){var c=parseFloat(a);return Number.isNaN(c)?b:c}function i(a){return a.charAt(0).toUpperCase()+a.substr(1)}function j(b,e){if(this.$window=a(window),this.$document=a(document),this.$element=a(b),this.options=a.extend({},n,e),this.polyfill=this.options.polyfill,this.orientation=this.$element[0].getAttribute("data-orientation")||this.options.orientation,this.onInit=this.options.onInit,this.onSlide=this.options.onSlide,this.onSlideEnd=this.options.onSlideEnd,this.DIMENSION=o.orientation[this.orientation].dimension,this.DIRECTION=o.orientation[this.orientation].direction,this.DIRECTION_STYLE=o.orientation[this.orientation].directionStyle,this.COORDINATE=o.orientation[this.orientation].coordinate,this.polyfill&&m)return!1;this.identifier="js-"+k+"-"+l++,this.startEvent=this.options.startEvent.join("."+this.identifier+" ")+"."+this.identifier,this.moveEvent=this.options.moveEvent.join("."+this.identifier+" ")+"."+this.identifier,this.endEvent=this.options.endEvent.join("."+this.identifier+" ")+"."+this.identifier,this.toFixed=(this.step+"").replace(".","").length-1,this.$fill=a('<div class="'+this.options.fillClass+'" />'),this.$handle=a('<div class="'+this.options.handleClass+'" />'),this.$range=a('<div class="'+this.options.rangeClass+" "+this.options[this.orientation+"Class"]+'" id="'+this.identifier+'" />').insertAfter(this.$element).prepend(this.$fill,this.$handle),this.$element.css({position:"absolute",width:"1px",height:"1px",overflow:"hidden",opacity:"0"}),this.handleDown=a.proxy(this.handleDown,this),this.handleMove=a.proxy(this.handleMove,this),this.handleEnd=a.proxy(this.handleEnd,this),this.init();var f=this;this.$window.on("resize."+this.identifier,d(function(){c(function(){f.update(!1,!1)},300)},20)),this.$document.on(this.startEvent,"#"+this.identifier+":not(."+this.options.disabledClass+")",this.handleDown),this.$element.on("change."+this.identifier,function(a,b){if(!b||b.origin!==f.identifier){var c=a.target.value,d=f.getPositionFromValue(c);f.setPosition(d)}})}Number.isNaN=Number.isNaN||function(a){return"number"==typeof a&&a!==a};var k="rangeslider",l=0,m=b(),n={polyfill:!0,orientation:"horizontal",rangeClass:"rangeslider",disabledClass:"rangeslider--disabled",horizontalClass:"rangeslider--horizontal",verticalClass:"rangeslider--vertical",fillClass:"rangeslider__fill",handleClass:"rangeslider__handle",startEvent:["mousedown","touchstart","pointerdown"],moveEvent:["mousemove","touchmove","pointermove"],endEvent:["mouseup","touchend","pointerup"]},o={orientation:{horizontal:{dimension:"width",direction:"left",directionStyle:"left",coordinate:"x"},vertical:{dimension:"height",direction:"top",directionStyle:"bottom",coordinate:"y"}}};return j.prototype.init=function(){this.update(!0,!1),this.onInit&&"function"==typeof this.onInit&&this.onInit()},j.prototype.update=function(a,b){a=a||!1,a&&(this.min=h(this.$element[0].getAttribute("min"),0),this.max=h(this.$element[0].getAttribute("max"),100),this.value=h(this.$element[0].value,Math.round(this.min+(this.max-this.min)/2)),this.step=h(this.$element[0].getAttribute("step"),1)),this.handleDimension=g(this.$handle[0],"offset"+i(this.DIMENSION)),this.rangeDimension=g(this.$range[0],"offset"+i(this.DIMENSION)),this.maxHandlePos=this.rangeDimension-this.handleDimension,this.grabPos=this.handleDimension/2,this.position=this.getPositionFromValue(this.value),this.$element[0].disabled?this.$range.addClass(this.options.disabledClass):this.$range.removeClass(this.options.disabledClass),this.setPosition(this.position,b)},j.prototype.handleDown=function(a){if(this.$document.on(this.moveEvent,this.handleMove),this.$document.on(this.endEvent,this.handleEnd),!((" "+a.target.className+" ").replace(/[\n\t]/g," ").indexOf(this.options.handleClass)>-1)){var b=this.getRelativePosition(a),c=this.$range[0].getBoundingClientRect()[this.DIRECTION],d=this.getPositionFromNode(this.$handle[0])-c,e="vertical"===this.orientation?this.maxHandlePos-(b-this.grabPos):b-this.grabPos;this.setPosition(e),b>=d&&b<d+this.handleDimension&&(this.grabPos=b-d)}},j.prototype.handleMove=function(a){a.preventDefault();var b=this.getRelativePosition(a),c="vertical"===this.orientation?this.maxHandlePos-(b-this.grabPos):b-this.grabPos;this.setPosition(c)},j.prototype.handleEnd=function(a){a.preventDefault(),this.$document.off(this.moveEvent,this.handleMove),this.$document.off(this.endEvent,this.handleEnd),this.$element.trigger("change",{origin:this.identifier}),this.onSlideEnd&&"function"==typeof this.onSlideEnd&&this.onSlideEnd(this.position,this.value)},j.prototype.cap=function(a,b,c){return b>a?b:a>c?c:a},j.prototype.setPosition=function(a,b){var c,d;void 0===b&&(b=!0),c=this.getValueFromPosition(this.cap(a,0,this.maxHandlePos)),d=this.getPositionFromValue(c),this.$fill[0].style[this.DIMENSION]=d+this.grabPos+"px",this.$handle[0].style[this.DIRECTION_STYLE]=d+"px",this.setValue(c),this.position=d,this.value=c,b&&this.onSlide&&"function"==typeof this.onSlide&&this.onSlide(d,c)},j.prototype.getPositionFromNode=function(a){for(var b=0;null!==a;)b+=a.offsetLeft,a=a.offsetParent;return b},j.prototype.getRelativePosition=function(a){var b=i(this.COORDINATE),c=this.$range[0].getBoundingClientRect()[this.DIRECTION],d=0;return"undefined"!=typeof a["page"+b]?d=a["client"+b]:"undefined"!=typeof a.originalEvent["client"+b]?d=a.originalEvent["client"+b]:a.originalEvent.touches&&a.originalEvent.touches[0]&&"undefined"!=typeof a.originalEvent.touches[0]["client"+b]?d=a.originalEvent.touches[0]["client"+b]:a.currentPoint&&"undefined"!=typeof a.currentPoint[this.COORDINATE]&&(d=a.currentPoint[this.COORDINATE]),d-c},j.prototype.getPositionFromValue=function(a){var b,c;return b=(a-this.min)/(this.max-this.min),c=Number.isNaN(b)?0:b*this.maxHandlePos},j.prototype.getValueFromPosition=function(a){var b,c;return b=a/(this.maxHandlePos||1),c=this.step*Math.round(b*(this.max-this.min)/this.step)+this.min,Number(c.toFixed(this.toFixed))},j.prototype.setValue=function(a){(a!==this.value||""===this.$element[0].value)&&this.$element.val(a).trigger("input",{origin:this.identifier})},j.prototype.destroy=function(){this.$document.off("."+this.identifier),this.$window.off("."+this.identifier),this.$element.off("."+this.identifier).removeAttr("style").removeData("plugin_"+k),this.$range&&this.$range.length&&this.$range[0].parentNode.removeChild(this.$range[0])},a.fn[k]=function(b){var c=Array.prototype.slice.call(arguments,1);return this.each(function(){var d=a(this),e=d.data("plugin_"+k);e||d.data("plugin_"+k,e=new j(this,b)),"string"==typeof b&&e[b].apply(e,c)})},"rangeslider.js is available in jQuery context e.g $(selector).rangeslider(options);"});$(function(){$('input[type="range"]').rangeslider({polyfill:false,onInit:function(){$('.header .pull-right').text(' $'+$('input[type="range"]').val().toString().replace(/\B(?=(?:\d{3})+(?!\d))/g,","));var d=$('.header .pull-right').text(' $'+$('input[type="range"]').val().toString().replace(/\B(?=(?:\d{3})+(?!\d))/g,","));$('#lead_area_contact').val(d)},onSlide:function(position,value){$('.header .pull-right').text(' $'+value.toString().replace(/\B(?=(?:\d{3})+(?!\d))/g,","));var e=$('.header .pull-right').text(' $'+value.toString().replace(/\B(?=(?:\d{3})+(?!\d))/g,","));$('#lead_area_contact').val("for $ "+value)},onSlideEnd:function(position,value){}});});




// Restricts input for the given textbox to the given inputFilter.
function setInputFilter(textbox, inputFilter, errMsg) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop", "focusout"].forEach(function(event) {
      for (var i = 0 ; i < textbox.length; i++) {
    textbox[i].addEventListener(event, function(e) {
      if (inputFilter(this.value)) {
        // Accepted value
        if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
          this.classList.remove("input-error");
          this.setCustomValidity("");
        }
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;
      } else if (this.hasOwnProperty("oldValue")) {
        // Rejected value - restore the previous one
        this.classList.add("input-error");
        this.setCustomValidity(errMsg);
        this.reportValidity();
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
      } else {
        // Rejected value - nothing to restore
        this.value = "";
      }
    });
  }
  });
}

setInputFilter(document.getElementsByName("customer_phone"), function(value) {
  return /^-?\d*$/.test(value); }, "Must be an integer");
  
  
  
  
  
  
  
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

    console.log(canonical)
    canonical.setAttribute("href", fullUrl);
})();


$(document).ready(function () {
    $('.cs-slider').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0:    { items: 1, margin: 16 },
            576:  { items: 1, margin: 16 },
            768:  { items: 2, margin: 20 },
            992:  { items: 3, margin: 24 }
        }
    });
});

$(document).ready(function () {
    var $testimonialSlider = $('.testimonial-slider').owlCarousel({
        loop: true,
        margin: 24,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0:    { items: 1, margin: 16 },
            576:  { items: 1, margin: 16 },
            768:  { items: 2, margin: 20 },
            992:  { items: 3, margin: 20 },
            1200: { items: 3, margin: 24 }
        }
    });

    $('.ts-prev').on('click', function () {
        $testimonialSlider.trigger('prev.owl.carousel');
    });

    $('.ts-next').on('click', function () {
        $testimonialSlider.trigger('next.owl.carousel');
    });
});


document.addEventListener('DOMContentLoaded', function () {
    var cards = document.querySelectorAll('#industryCards .ind-card');

    cards.forEach(function (card) {
        card.addEventListener('mouseenter', function () {
            cards.forEach(function (c) { c.classList.remove('active'); });
            card.classList.add('active');
        });
    });

    // Optional: for touch devices, tap expands the card first,
    // tap again (or the link) navigates through.
    cards.forEach(function (card) {
        card.addEventListener('touchstart', function (e) {
            if (!card.classList.contains('active')) {
                e.preventDefault();
                cards.forEach(function (c) { c.classList.remove('active'); });
                card.classList.add('active');
            }
        }, { passive: false });
    });
});

// =============================================================
// COMPLIANCE ACCORDION — single-open toggle
// =============================================================
document.querySelectorAll('.compliance-accordion').forEach(function (accordion) {
    var items = accordion.querySelectorAll('.compliance-item');

    items.forEach(function (item) {
        var toggle = item.querySelector('.compliance-item__toggle');

        toggle.addEventListener('click', function () {
            var isActive = item.classList.contains('active');

            items.forEach(function (el) {
                el.classList.remove('active');
                el.querySelector('.compliance-item__toggle').setAttribute('aria-expanded', 'false');
            });

            if (!isActive) {
                item.classList.add('active');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });
});

// =============================================================
// INSIGHTS TABS — Podcast & Webinar / Insights & News
// =============================================================
document.querySelectorAll('.insights-tabs').forEach(function (tabs) {
    var buttons = tabs.querySelectorAll('.insights-tab');
    var section = tabs.closest('.insights-section');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-tab');

            buttons.forEach(function (b) {
                var active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            section.querySelectorAll('.insights-panel').forEach(function (panel) {
                var isTarget = panel.getAttribute('data-panel') === target;
                panel.classList.toggle('is-active', isTarget);
                panel.hidden = !isTarget;
            });
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const topBrandsSwiper = new Swiper(".top_brands_slider", {
        slidesPerView: 5,
        spaceBetween: 30,
        loop: true,
        speed: 5000,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        allowTouchMove: true,
        breakpoints: {
            320: {
                slidesPerView: 2,
                spaceBetween: 15,
            },
            576: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 25,
            },
            992: {
                slidesPerView: 5,
                spaceBetween: 30,
            },
        },
    });
});
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') {
        console.error('Swiper is not loaded. Include Swiper CSS and JS before initializing this slider.');
        return;
    }

    new Swiper('.ai_multi_domain_slider', {
        slidesPerView: 1,
        spaceBetween: 15,
        speed: 600,
        loop: false,
        watchOverflow: true,
        pagination: {
            el: '.ai-service-pagination',
            clickable: true
        },
        navigation: {
            nextEl: '.ai-service-next',
            prevEl: '.ai-service-prev'
        },
        breakpoints: {
            0:    { slidesPerView: 1, spaceBetween: 15 },
            576:  { slidesPerView: 1, spaceBetween: 20 },
            768:  { slidesPerView: 2, spaceBetween: 20 },
            1200: { slidesPerView: 3, spaceBetween: 24 }
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {

if (typeof Swiper === 'undefined') {
    console.error('Swiper JS is not loaded.');
    return;
}

const caseSlider = document.querySelector('.new_case_temp_slider');

if (caseSlider) {
    new Swiper('.new_case_temp_slider', {
        slidesPerView: 1,
        spaceBetween: 20,
        speed: 600,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false
        },
        breakpoints: {
            768: {
                slidesPerView: 1.15
            },
            992: {
                // ~75% active slide + ~25% peek of the next one
                slidesPerView: 1.33
            }
        }
    });
}

});
document.addEventListener('DOMContentLoaded', function () {

if (typeof Swiper === 'undefined') {
    console.error('Swiper JS is not loaded.');
    return;
}

new Swiper('.why_choose_ai_new', {
    slidesPerView: 3,
    spaceBetween: 24,
    speed: 600,
    loop: false,
    watchOverflow: true,

    breakpoints: {
        0: {
            slidesPerView: 1,
            spaceBetween: 15
        },
        576: {
            slidesPerView: 2,
            spaceBetween: 20
        },
        992: {
            slidesPerView: 3,
            spaceBetween: 24
        }
    }
});


});
document.addEventListener('DOMContentLoaded', function () {

if (typeof Swiper === 'undefined') {
    console.error('Swiper JS is not loaded.');
    return;
}

new Swiper('.mySwiper', {
    slidesPerView: 2,
    spaceBetween: 15,
    speed: 600,
    loop: true,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false
    },
    breakpoints: {
        576: {
            slidesPerView: 3,
            spaceBetween: 20
        },
        992: {
            slidesPerView: 4,
            spaceBetween: 24
        },
        1200: {
            slidesPerView: 5,
            spaceBetween: 24
        }
    }
});

});
// =============================================================
// FAQ ACCORDION — slide toggle, one open at a time
// =============================================================
function toggleFAQ(index) {
    var body = document.getElementById('faq-answer-' + index);
    if (!body) return;
    var box = body.closest('.accordion-box');
    var isOpen = box.classList.contains('open');

    document.querySelectorAll('.services_faqs .accordion-box.open').forEach(function (b) {
        b.classList.remove('open');
        b.querySelector('.accordion-body').style.maxHeight = null;
    });

    if (!isOpen) {
        box.classList.add('open');
        body.style.maxHeight = body.scrollHeight + 'px';
    }
}

// =============================================================
// AI PROCESS — click a step to expand it horizontally
// =============================================================
document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.getElementById('aiProcessSteps');
    if (!wrap) return;
    var steps = wrap.querySelectorAll('.ai-step');

    function activate(index) {
        steps.forEach(function (step, i) {
            var on = i === index;
            step.classList.toggle('active', on);
            step.querySelector('.ai-step-tab').setAttribute('aria-expanded', on);
        });
    }

    steps.forEach(function (step, i) {
        step.querySelector('.ai-step-tab').addEventListener('click', function () {
            activate(i);
        });
        step.querySelector('.ai-step-arrow').addEventListener('click', function () {
            activate((i + 1) % steps.length);
        });
    });
});




document.addEventListener("DOMContentLoaded", function () {
    const sliderElement = document.querySelector(".androidTechSwiper");

    if (!sliderElement) return;

    if (typeof Swiper === "undefined") {
        console.error("Swiper library is not loaded.");
        return;
    }

    // Prevent duplicate initialization
    if (sliderElement.swiper) return;

    new Swiper(sliderElement, {
        slidesPerView: 4,
        slidesPerGroup: 1,
        spaceBetween: 20,
        speed: 600,

        grabCursor: true,
        simulateTouch: true,
        allowTouchMove: true,
        touchStartPreventDefault: false,
        touchMoveStopPropagation: false,

        watchOverflow: true,

        pagination: {
            el: ".tech-pagination",
            clickable: true
        },

        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 15
            },
            576: {
                slidesPerView: 2,
                spaceBetween: 15
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 20
            }
        }
    });
});





document.addEventListener("DOMContentLoaded", function () {

    const section = document.querySelector(".android-benefits-section");
    if (!section) return;
    const tabs = Array.from(section.querySelectorAll(".benefit-tab"));
    const panels = Array.from(section.querySelectorAll(".benefit-panel"));

    if (!tabs.length || !panels.length) return;

    function activate(index, focus) {
        tabs.forEach(function (tab, i) {
            const selected = i === index;
            tab.classList.toggle("active", selected);
            tab.setAttribute("aria-selected", String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[i].classList.toggle("active", selected);
            panels[i].hidden = !selected;
        });
        if (focus) tabs[index].focus();
    }

    tabs.forEach(function (tab, index) {
        tab.type = "button";
        tab.id = "android-benefit-tab-" + index;
        tab.setAttribute("role", "tab");
        tab.setAttribute("aria-controls", "android-benefit-panel-" + index);
        panels[index].id = "android-benefit-panel-" + index;
        panels[index].setAttribute("role", "tabpanel");
        panels[index].setAttribute("aria-labelledby", tab.id);
        panels[index].tabIndex = 0;
        tab.addEventListener("click", function () { activate(index, false); });
        tab.addEventListener("keydown", function (event) {
            let next = index;
            if (event.key === "ArrowDown" || event.key === "ArrowRight") next = (index + 1) % tabs.length;
            else if (event.key === "ArrowUp" || event.key === "ArrowLeft") next = (index - 1 + tabs.length) % tabs.length;
            else if (event.key === "Home") next = 0;
            else if (event.key === "End") next = tabs.length - 1;
            else return;
            event.preventDefault();
            activate(next, true);
        });
    });
    activate(0, false);

});
