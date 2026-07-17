function getUrlVars() {
    var vars = [],
        hash;
    var hashes = window.location.href.slice(window.location.href.indexOf("?") + 1).split("&");
    for (var i = 0; i < hashes.length; i++) {
        hash = hashes[i].split("=");
        vars.push(hash[0]);
        vars[hash[0]] = hash[1]
    }
    return vars
}

function getCookie(cname) {
    var name = cname + "=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var ca = decodedCookie.split(";");
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == " ") {
            c = c.substring(1)
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length)
        }
    }
    return ""
}
jQuery(document).ready(function($) {
    var site_url = $("#site-url").val();
    var utm_source = getUrlVars()["utm_source"];
    var utm_medium = getUrlVars()["utm_medium"];
    var utm_campaign = getUrlVars()["utm_campaign"];
    if (utm_source && utm_medium && utm_campaign) {
        var now = new Date();
        now.setTime(now.getTime() + 24 * 3600 * 1000);
        cookievalue = "utm_source=" + getUrlVars()["utm_source"] + "&utm_medium=" + getUrlVars()["utm_medium"] + "&utm_campaign=" + getUrlVars()["utm_campaign"] + ";";
        document.cookie = "utm_cookie=" + cookievalue + "expires=" + now.toUTCString() + ";path=/";
        jQuery("form #url").val(window.location.href)
    } else {
        if (document.cookie.indexOf("utm_cookie") > -1) {
            var url = "";
            url = window.location.href;
            if (url.indexOf("utm_source") == -1) {
                jQuery("form").val(url + "?" + getCookie("utm_cookie"))
            }
        }
    }
    var src = jQuery("#video_modal iframe").attr("src");
    jQuery("#video_modal").on("hidden.bs.modal", function() {
        jQuery("#video_modal iframe").removeAttr("src")
    });
    jQuery("#video_modal").on("show.bs.modal", function() {
        jQuery("#video_modal iframe").attr("src", src)
    });
    if (jQuery(".testi .grid").length > 0) {
        jQuery(".grid").masonry("reloadItems");
        jQuery(".grid").masonry("layout")
    }
    if (jQuery(".testi .grid").length > 0) {
        jQuery(".grid").masonry({
            itemSelector: ".grid-item",
        });
        testimonial_ajax(1)
    }
    if (jQuery(".image_row").length > 0) {
        jQuery(document).ready(function() {
            jQuery("#animation_block .image_row").imagesLoaded(function() {
                jQuery("#animation_block .image_row").masonry({
                    itemSelector: ".grid-items",
                    percentPosition: !0,
                    gutter: 15,
                    fitWidth: !0,
                    columnWidth: ".grid-sizer",
                })
            })
        })
    }
    $("p").each(function() {
        var $this = jQuery(this);
        if ($this.html().replace(/\s|&nbsp;/g, "").length == 0) $this.remove()
    });
    var $ = jQuery;
    if (jQuery(".client-testimonial-video").length > 0) {
        jQuery(".owl-carousel.client-testimonial-video").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            items: 1,
            lazyLoad: !1,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 1,
                },
            },
        })
    }
    if (jQuery(".mobile-app").length > 0) {
        jQuery(".owl-carousel.mobile-app").owlCarousel({
            margin: 0,
            nav: !1,
            dots: !0,
            items: 3,
            lazyLoad: !1,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
            },
        })
    }
    if (jQuery(".app-screen-slider").length > 0) {
        jQuery(".owl-carousel.app-screen-slider").owlCarousel({
            nav: !1,
            dots: !0,
            margin: 20,
            items: 5,
            responsive: {
                0: {
                    items: 1,
                },
                575: {
                    items: 3,
                },
                992: {
                    items: 5,
                },
            },
        })
    }
    if (jQuery(".step_process").length > 0) {
        jQuery(".owl-carousel.step_process").owlCarousel({
            nav: !0,
            dots: !1,
            items: 4,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
                1200: {
                    items: 4,
                },
            },
        })
    }
    if (jQuery(".form-testimonial-slider").length > 0) {
        jQuery(".owl-carousel.form-testimonial-slider").owlCarousel({
            nav: !1,
            dots: !0,
            margin: 20,
            loop: !1,
            autoplay: !1,
            autoplayTimeout: 3000,
            autoplayHoverPause: !0,
            items: 5,
            responsive: {
                0: {
                    items: 1,
                },
                575: {
                    items: 1,
                    autoplay: !1,
                    autoplayTimeout: 8000,
                },
                992: {
                    items: 1,
                },
            },
        })
    }
    if (jQuery(".blog-category-list").length > 0) {
        jQuery(".owl-carousel.blog-category-list").owlCarousel({
            margin: 20,
            centerMode: !1,
            nav: !0,
            dots: !1,
            items: 8,
            slideBy: 1,
            lazyLoad: !1,
            autoplay: !1,
            loop: !0,
            responsive: {
                0: {
                    items: 2,
                    touchDrag: !0,
                    mouseDrag: !0,
                },
                540: {
                    items: 3,
                },
                767: {
                    items: 4,
                },
                1024: {
                    items: 5,
                },
                1300: {
                    items: 6,
                },
            },
        })
    }
    if ($(".work-culture-slider").length > 0) {
        jQuery(".owl-carousel.work-culture-slider").owlCarousel({
            margin: 0,
            nav: !0,
            dots: !1,
            items: 1,
            lazyLoad: !0,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 3,
                },
                1300: {
                    items: 4,
                },
            },
        })
    }
    if (jQuery(".custom_sol_box").length > 0) {
        jQuery(".owl-carousel.custom_sol_box").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            loop: !1,
            autoplay: !1,
            responsive: {
                0: {
                    items: 1,
                },
                480: {
                    items: 2,
                },
                768: {
                    items: 3,
                },
                1024: {
                    items: 4,
                },
            },
        })
    }
    if ($(".apps_slider").length > 0) {
        if ($(window).width() < 768) {
            $(".apps_slider .row ").each(function() {
                var $swapelem = jQuery(this).find(".appimage");
                jQuery(this).find("h3").after($swapelem)
            })
        }
        jQuery(".owl-carousel.apps_slider").owlCarousel({
            margin: 0,
            nav: !0,
            dots: !1,
            items: 1,
            loop: !1,
            lazyLoad: !0,
            autoHeight: !0,
        })
    }
    if (jQuery(".client-testimonial").length > 0) {
        jQuery(".owl-carousel.client-testimonial").owlCarousel({
            margin: 10,
            nav: !0,
            dots: !0,
            items: 3,
            slideBy: 3,
            lazyLoad: !1,
            responsive: {
                0: {
                    items: 1,
                    slideBy: 1,
                },
                767: {
                    items: 2,
                    slideBy: 2,
                },
                1024: {
                    items: 3,
                    slideBy: 3,
                },
                1300: {
                    items: 3,
                },
            },
        })
    }
    if (jQuery(".testimonials_v2").length > 0) {
        var testimonialsCount = jQuery(".testimonials_v2 .testimonial-item").length;
        if (testimonialsCount >= 4 || jQuery(window).width() < 991) {
            jQuery(".owl-carousel.testimonials_v2").owlCarousel({
                margin: 10,
                nav: !0,
                dots: !0,
                items: 3,
                slideBy: 1,
                lazyLoad: !1,
                autoplay: !1,
                center: !0,
                loop: !0,
                responsive: {
                    0: {
                        items: 1,
                        touchDrag: !0,
                        mouseDrag: !0,
                    },
                    767: {
                        items: 2,
                    },
                    1024: {
                        items: 2,
                    },
                    1300: {
                        items: 3,
                    },
                },
            })
        } else {
            jQuery(".testimonials_v2").removeClass("owl-carousel").addClass("disabled")
        }
    }
    if ($(".blog_slider").length > 0) {
        jQuery(".owl-carousel.blog_slider").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            items: 2,
            lazyLoad: !0,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 2,
                },
            },
        })
    }
    if ($(".owl-carousel.fleet").length > 0) {
        $(".owl-carousel.fleet").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 2,
                },
            },
        })
    }
    if ($(".owl-carousel.ecommerce").length > 0) {
        $(".owl-carousel.ecommerce").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 1,
                },
            },
        })
    }
    if ($(".owl-carousel.portfolio_slider").length > 0) {
        $(".owl-carousel.portfolio_slider").owlCarousel({
            margin: 0,
            nav: !0,
            dots: !0,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 2,
                },
            },
        })
    }
    if (jQuery(".laundry-slide").length > 0) {
        jQuery(".owl-carousel.laundry-slide").owlCarousel({
            margin: 10,
            nav: !1,
            dots: !1,
            items: 1,
            lazyLoad: !1,
            loop: !0,
            autoplay: !0,
        })
    }
    if ($(".hire-ios").length > 0) {
        jQuery(".owl-carousel.hire-ios").owlCarousel({
            margin: 10,
            nav: !0,
            dots: !1,
            items: 4,
            lazyLoad: !1,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
                1300: {
                    items: 3,
                },
            },
        })
    }
    if (jQuery(".step_process").length > 0) {
        jQuery(".owl-carousel.step_process").owlCarousel({
            nav: !0,
            dots: !1,
            items: 4,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
                1200: {
                    items: 4,
                },
            },
        })
    }
    if (jQuery(".enter_email").length > 0) {
        jQuery(document).on("click", ".enter_email #submit", function() {
            var email = jQuery(".enter_email #email").val();
            if (email != "") {
                if (/^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/gm.test(email)) {
                    email = "I want to convert my website " + email + " into mobile app.";
                    jQuery("#popup-form #Comment").val(email);
                    jQuery("#popform").modal("show");
                    jQuery(".enter_email .error").html("")
                } else {
                    jQuery(".enter_email .error").html("Please enter valid URL")
                }
            } else {
                jQuery(".enter_email .error").html("Please enter URL")
            }
        })
    }
    if ($(".banner_quote").length > 0) {
        $(document).on("click", ".banner_quote #submit", function() {
            $("#error").remove();
            var email = $(".banner_quote #email").val();
            if (email != "") {
                if (!isValidEmailAddress(email)) {
                    $(".banner_quote #email").css("border", "1px solid red");
                    $(".banner_quote #email").after("<span id='error' style='color:red'>Invalid email address. </span>");
                    return
                }
                $("#popform #email").val(email);
                $(".banner_quote #email").css("border", "");
                $("#popform").modal("show")
            } else {
                $(".banner_quote #email").css("border", "1px solid red");
                $(".banner_quote #email").after("<span id='error' style='color:red'>Please enter your valid email address.</span>");
                $(".banner_quote #email").addClass("place-error")
            }
        })
    }
    if ($(".testi_video_slider").length > 0) {
        jQuery(".owl-carousel.testi_video_slider").owlCarousel({
            margin: 30,
            nav: !0,
            dots: !1,
            loop: !1,
            items: 3,
            responsive: {
                0: {
                    items: 1,
                },
                768: {
                    items: 1,
                },
                992: {
                    items: 1,
                },
            },
        })
    }
    if (jQuery(".slider_projects").length > 0) {
        var sliderCount = jQuery(".owl-carousel.slider_projects li").length;
        if (sliderCount > 1) {
            jQuery(".owl-carousel.slider_projects").owlCarousel({
                margin: 30,
                nav: !1,
                dots: !0,
                items: 1,
                lazyLoad: !1,
                loop: !1,
                responsive: {
                    0: {
                        items: 1,
                    },
                    768: {
                        items: 1,
                    },
                },
            })
        }
    }
    $(document).ready(function() {
        var cnt = 1;
        jQuery(".all-slider").each(function() {
            jQuery(".slider-for_" + cnt).slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: !1,
                infinite: !1,
                fade: !0,
                speed: 500,
                asNavFor: ".slider-nav_" + cnt,
            });
            jQuery(".slider-nav_" + cnt).slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                asNavFor: ".slider-for_" + cnt,
                dots: !1,
                infinite: !1,
                focusOnSelect: !0,
                centerMode: !1,
                responsive: [{
                    breakpoint: 1180,
                    settings: {
                        slidesToShow: 3,
                    },
                }, {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2,
                    },
                }, {
                    breakpoint: 370,
                    settings: {
                        slidesToShow: 1,
                    },
                }, ],
            });
            cnt = cnt + 1
        })
    });
    if (jQuery(".swipe_slider").length > 0) {
        jQuery(".owl-carousel.swipe_slider").owlCarousel({
            margin: 30,
            nav: !1,
            dots: !0,
            loop: !0,
            autoplay: !0,
            items: 1,
            autoplayTimeout: 2000,
            autoplayHoverPause: !1,
            responsive: {
                0: {
                    items: 1,
                },
                480: {
                    items: 1,
                },
                768: {
                    items: 1,
                },
            },
        })
    }
    if (jQuery(".gallary-gard").length > 0) {
        jQuery(".owl-carousel.gallary-gard").owlCarousel({
            margin: 30,
            nav: !1,
            dots: !0,
            loop: !0,
            autoplay: !0,
            items: 1,
            autoplayTimeout: 4000,
            autoplayHoverPause: !1,
            responsive: {
                0: {
                    items: 1,
                },
                480: {
                    items: 1,
                },
                768: {
                    items: 1,
                },
            },
        })
    }
    if ($(".Commitment_projects").length > 0) {
        jQuery(".owl-carousel.Commitment_projects").owlCarousel({
            margin: 10,
            nav: !0,
            dots: !1,
            items: 3,
            lazyLoad: !1,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
                1300: {
                    items: 3,
                },
            },
        })
    }
    if ($(".popfood_slider").length > 0) {
        jQuery(".owl-carousel.popfood_slider").owlCarousel({
            margin: 10,
            nav: !0,
            dots: !1,
            items: 5,
            lazyLoad: !1,
            loop: !0,
            responsive: {
                0: {
                    items: 2,
                },
                767: {
                    items: 3,
                },
                1024: {
                    items: 5,
                },
                1300: {
                    items: 5,
                },
            },
        })
    }
    if ($(".hiring_process").length > 0) {
        jQuery(".owl-carousel.hiring_process").owlCarousel({
            margin: 10,
            nav: !0,
            dots: !1,
            items: 3,
            lazyLoad: !1,
            loop: !1,
            responsive: {
                0: {
                    items: 1,
                },
                767: {
                    items: 2,
                },
                1024: {
                    items: 3,
                },
                1300: {
                    items: 3,
                },
            },
        })
    }
    if (jQuery(".open-video-modal").length > 0) {
        jQuery(document).on("click", ".open-video-modal", function() {
            var video_id = jQuery(this).data("src");
            video_id = "https://www.youtube.com/embed/" + video_id + "?rel=0&autoplay=1";
            jQuery("#testimonial_modal").find("iframe").attr("src", video_id);
            jQuery("#testimonial_modal").modal("show")
        });
        jQuery("#testimonial_modal").on("hidden.bs.modal", function() {
            jQuery("#testimonial_modal").find("iframe").attr("src", "")
        })
    }
    jQuery(".modal-toggle").on("click", function(e) {
        e.preventDefault();
        jQuery(".modal").toggleClass("is-visible")
    });
    jQuery(window).scroll(function() {
        if (jQuery(this).scrollTop() > 400) {
            jQuery("#back-top").fadeIn()
        } else {
            jQuery("#back-top").fadeOut()
        }
    });
    jQuery("#back-top").click(function() {
        jQuery("html, body").animate({
            scrollTop: 0
        }, 600);
        return !1
    });
    jQuery(window).scroll(function() {
        if (jQuery(this).scrollTop() > 400 && jQuery(this).scrollTop() < jQuery(".site-footer").offset().top - 300) {
            jQuery(".sticky_new").fadeIn();
            if (jQuery("#cookie-law-div").length < 1) {
                (cookieLaw = {
                    dId: "cookie-law-div",
                    bId: "cookie-law-button",
                    iId: "cookie-law-item",
                    show: function(e) {
                        if (localStorage.getItem(cookieLaw.iId)) return !1;
                        var o = document.createElement("div"),
                            i = document.createElement("p"),
                            t = document.createElement("button");
                        (i.innerHTML = e.msg), (t.id = cookieLaw.bId), (t.innerHTML = e.ok), (o.id = cookieLaw.dId), o.appendChild(t), o.appendChild(i), document.body.insertBefore(o, document.body.lastChild), t.addEventListener("click", cookieLaw.hide, !1)
                    },
                    hide: function() {
                        (document.getElementById(cookieLaw.dId).outerHTML = ""), localStorage.setItem(cookieLaw.iId, "1")
                    },
                }), cookieLaw.show({
                    msg: "This website uses cookies to ensure you get the best experience on our website <a href='/privacy-policy/'>More info</a>",
                    ok: "OK",
                })
            }
            jQuery("#cookie-law-div").fadeIn()
        } else {
            jQuery(".sticky_new").fadeOut();
            jQuery("#cookie-law-div").fadeOut()
        }
    })
});
equalheight = function(container) {
    var currentTallest = 0,
        currentRowStart = 0,
        rowDivs = new Array(),
        $el, topPosition = 0;
    jQuery(container).each(function() {
        $el = jQuery(this);
        jQuery($el).height("auto");
        topPostion = $el.position().top;
        if (currentRowStart != topPostion) {
            for (currentDiv = 0; currentDiv < rowDivs.length; currentDiv++) {
                rowDivs[currentDiv].height(currentTallest)
            }
            rowDivs.length = 0;
            currentRowStart = topPostion;
            currentTallest = $el.height();
            rowDivs.push($el)
        } else {
            rowDivs.push($el);
            currentTallest = currentTallest < $el.height() ? $el.height() : currentTallest
        }
        for (currentDiv = 0; currentDiv < rowDivs.length; currentDiv++) {
            rowDivs[currentDiv].height(currentTallest)
        }
        equalheight(".landing-header-content > div")
    })
};
jQuery(window).load(function() {
    if (jQuery(window).width() > 767) {
        equalheight(".autoheight")
    }
});
jQuery("img").on("load", function() {
    equalheight(".autoheight")
});
jQuery(window).resize(function() {
    if (jQuery(window).width() > 767) {
        equalheight(".autoheight")
    }
});

function renameElement($element, newElement) {
    $element.wrap("<" + newElement + ">");
    $newElement = $element.parent();
    $element.contents().unwrap();
    return $newElement
}
setTimeout(function() {
    jQuery("#primary-menu a").each(function() {
        var $this = jQuery(this);
        if ($this.html().replace(/\s|&nbsp;/g, "").length == 0) $this.remove()
    })
}, 100);
jQuery(document).ready(function() {
    var $ = jQuery;
    $(".card-header a,.card-header h3").click(function(e) {
        var currentAttrValue = jQuery(this).attr("href");
        if ($(e.target).parent().is(".active")) {
            jQuery(this).parent().removeClass("active");
            $(".card " + currentAttrValue).slideUp(300).removeClass("open")
        } else {
            jQuery('.card-header').removeClass('active');
            jQuery('.card div.collapse').slideUp(300).removeClass("open");
            jQuery(this).parent().addClass("active");
            $(".card " + currentAttrValue).slideDown(300).addClass("open")
        }
        e.preventDefault()
    })
});
jQuery(document).ready(function() {
    var $ = jQuery;
    var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number", ];
    var input = document.querySelector("#popupform #number");
    errorMsg = document.querySelector("#popupform #error-msg");
    validMsg = document.querySelector("#popupform #valid-msg");
    jQuery(document).one("focus", "#popupform #number", function() {
        if (jQuery("#popupform #number").length > 0) {
            var iti = window.intlTelInput(input, {
                geoIpLookup: function(callback) {
                    $.get("https://ipinfo.io", {
                        token: "e040158a9de718"
                    }, "jsonp").always(function(resp) {
                        var countryCode = resp && resp.country ? resp.country : "";
                        callback(countryCode)
                    })
                },
                hiddenInput: "full_number",
                initialCountry: "auto",
                utilsScript: "assets/js/utils.js",
            });
            window.iti = iti
        }
    });
    var input_sideform = document.querySelector("#other-form #number");
    errorMsg_sideform = document.querySelector("#other-form #error-msg");
    jQuery(document).one("focus", "#other-form #number", function() {
        if (jQuery("#other-form #number").length > 0) {
            var iti_sideform = window.intlTelInput(input_sideform, {
                geoIpLookup: function(callback) {
                    $.get("https://ipinfo.io", {
                        token: "e040158a9de718"
                    }, "jsonp").always(function(resp) {
                        var countryCode = resp && resp.country ? resp.country : "";
                        callback(countryCode)
                    })
                },
                hiddenInput: "full_number",
                initialCountry: "auto",
                utilsScript: "assets/js/utils.js",
            });
            window.iti_sideform = iti_sideform
        }
    });
    var input_saudiform = document.querySelector("#saudi-form #number");
    errorMsg_saudiform = document.querySelector("#saudi-form #error-msg");
    jQuery(document).one("focus", "#saudi-form #number", function() {
        if (jQuery("#saudi-form #number").length > 0) {
            var iti_saudiform = window.intlTelInput(input_saudiform, {
                hiddenInput: "full_number",
                initialCountry: "SA",
                utilsScript: "assets/js/utils.js",
            });
            window.iti_saudiform = iti_saudiform
        }
    });
    var reset = function() {
        if (jQuery("#popupform #number").length > 0) {
            input.classList.remove("error");
            errorMsg.innerHTML = "";
            errorMsg.classList.add("d-none");
            validMsg.classList.add("d-none")
        }
        if (jQuery("#other-form #number").length > 0) {
            input_sideform.classList.remove("error");
            errorMsg_sideform.innerHTML = "";
            errorMsg_sideform.classList.add("d-none")
        }
        if (jQuery("#saudi-form #number").length > 0) {
            input_saudiform.classList.remove("error");
            errorMsg_saudiform.innerHTML = "";
            errorMsg_saudiform.classList.add("d-none")
        }
    };
    jQuery(".autoscroll").on("click", function(e) {
        e.preventDefault();
        $(".autoscroll").removeClass("active");
        jQuery(this).addClass("active");
        var href = jQuery(this).data("href");
        $("html,body").animate({
            scrollTop: $("#" + href).offset().top - 55
        }, "slow")
    });
    jQuery(document).on("keyup blur", ".blur-form input,.blur-form textarea", function(e) {
        var $this = jQuery(this);
        if (jQuery(this).attr("type") != "file") {
            jQuery(this).closest(".form-group").find(".error").text("")
        }
        var required = $this.attr("required");
        jQuery(this).removeClass('valid').removeClass("invalid");
        if (required) {
            if (!$.trim($this.val())) {
                var inputName = $this.data("name");
                proceed = !1;
                message = inputName;
                jQuery(this).closest(".form-group").find(".error").text(message);
                jQuery(this).removeClass('valid').addClass("invalid")
            } else {
                var inputName = $this.data("name");
                var type = $this.attr("type");
                if (type == "email") {
                    if (!isValidEmailAddress($this.val())) {
                        proceed = !1;
                        message = "Please enter valid email";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).closest(".form-group").find(".error").text(message)
                    } else {
                        jQuery(this).removeClass('invalid').addClass("valid")
                    }
                }
                if (type == "tel") {
                    reset();
                    if (!isValidNumber($this.val())) {
                        proceed = !1;
                        message = "Only Number Allowed";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).closest(".form-group").find(".error").text(message)
                    } else {
                        if (jQuery("#popupform #number").length > 0) {
                            if (input.value.trim() > 0) {
                                if (iti.isValidNumber()) {
                                    jQuery(this).removeClass('invalid').addClass("valid");
                                    errorMsg.classList.add("d-none")
                                } else {
                                    var errorCode = iti.getValidationError();
                                    if (errorCode < 0) {
                                        errorCode = 2
                                    }
                                    proceed = !1;
                                    errorMsg.innerHTML = errorMap[errorCode];
                                    jQuery(this).removeClass('valid').addClass("invalid");
                                    errorMsg.classList.remove("d-none")
                                }
                            }
                        }
                        if (jQuery("#other-form #number").length > 0) {
                            if (input_sideform.value.trim() > 0) {
                                if (iti_sideform.isValidNumber()) {
                                    jQuery(this).removeClass('invalid').addClass("valid")
                                } else {
                                    var errorCode = iti_sideform.getValidationError();
                                    if (errorCode < 0) {
                                        errorCode = 2
                                    }
                                    proceed = !1;
                                    errorMsg_sideform.innerHTML = errorMap[errorCode];
                                    jQuery(this).removeClass('valid').addClass("invalid");
                                    errorMsg_sideform.classList.remove("d-none")
                                }
                            }
                        }
                        if (jQuery("#saudi-form #number").length > 0) {
                            if (input_saudiform.value.trim() > 0) {
                                if (iti_saudiform.isValidNumber()) {
                                    jQuery(this).removeClass('invalid').addClass("valid")
                                } else {
                                    var errorCode = iti_saudiform.getValidationError();
                                    if (errorCode < 0) {
                                        errorCode = 2
                                    }
                                    proceed = !1;
                                    errorMsg_saudiform.innerHTML = errorMap[errorCode];
                                    jQuery(this).removeClass('valid').addClass("invalid");
                                    errorMsg_saudiform.classList.remove("d-none")
                                }
                            }
                        }
                        if (jQuery(".job-form #number").length > 0 || jQuery(".create_job #number").length > 0) {
                            if ($this.val().length < 10 || $this.val().length > 12) {
                                proceed = !1;
                                message = "Please enter valid mobile number";
                                jQuery(this).next().text(message);
                                jQuery(this).removeClass('valid').addClass("invalid")
                            } else {
                                jQuery(this).next().text("");
                                jQuery(this).removeClass('invalid').addClass("valid")
                            }
                        }
                    }
                }
                if (type == "text") {
                    if (!isValidText($this.val())) {
                        proceed = !1;
                        message = "Number not allowed.";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).closest(".form-group").find(".error").text(message)
                    } else {
                        jQuery(this).removeClass('invalid').addClass("valid")
                    }
                }
                if ($this.attr("name") == "comment") {
                    if ($this.val().length < 25 || !isComment($this.val())) {
                        var inputName = $this.data("name");
                        proceed = !1;
                        message = "Tell us a little bit more about your project";
                        jQuery(this).addClass("border_red");
                        jQuery(this).next().text(message);
                        jQuery(this).removeClass('valid').addClass("invalid")
                    } else {
                        jQuery(this).removeClass("border_red");
                        jQuery(this).removeClass('invalid').addClass("valid");
                        jQuery(this).next().text("")
                    }
                }
            }
        }
    });
    jQuery(document).on("change", '.all-form input[type="file"]', function(e) {
        var $this = jQuery(this);
        if ($this.attr("type") == "file" && $this.attr("id") == "upload_project_brief") {
            jQuery(this).closest(".form-group").find(".error").text("");
            if ($this.val()) {
                var ext = $this.val().split(".").pop().toLowerCase();
                if ($.inArray(ext, ["gif", "png", "jpg", "jpeg", "doc", "docx", "ods", "ppt", "pptx", "pdf", "zip", ]) == -1) {
                    proceed = !1;
                    message = "Only Document, Image and Zip allowed";
                    jQuery(this).closest(".form-group").find(".error").text(message)
                } else if ($this[0].files[0].size > 8000000) {
                    proceed = !1;
                    message = "Max 8MB allowed";
                    jQuery(this).closest(".form-group").find(".error").text(message)
                }
            }
        }
        if ($this.attr("type") == "file" && $this.attr("id") == "upload_resume") {
            jQuery(this).closest(".form-group").find(".error").text("");
            if ($this.val()) {
                var ext = $this.val().split(".").pop().toLowerCase();
                if ($.inArray(ext, ["doc", "docx", "ods", "pdf"]) == -1) {
                    proceed = !1;
                    message = "Only document allowed";
                    jQuery(this).closest(".form-group").find(".error").text(message)
                } else if ($this[0].files[0].size > 8000000) {
                    proceed = !1;
                    message = "Max 8MB allowed";
                    jQuery(this).closest(".form-group").find(".error").text(message)
                }
            }
        }
    });
    jQuery(document).on("submit", ".all-form", function(e) {
        var proceed = !0,
            message = "";
        reset();
        e.preventDefault();
        var form = jQuery(this).closest("form");
        jQuery(".error").text("");
        $(form).find("input").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            if (required) {
                var selectedMeetingType = $('input[name="meeting_type"]:checked').val();
                if (!$.trim($this.val()) || ($(this).is('[name="meeting_type"]') && !selectedMeetingType)) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).removeClass('valid').addClass("invalid");
                    jQuery(this).closest(".form-group").find(".error").text(message)
                } else {
                    var inputName = $this.data("name");
                    jQuery(this).removeClass("border_red");
                    jQuery(this).closest(".form-group").find(".error").text('');
                    var type = $this.attr("type");
                    if (type == "email") {
                        if (!isValidEmailAddress($this.val())) {
                            proceed = !1;
                            message = "Please enter valid email";
                            jQuery(this).addClass("border_red");
                            jQuery(this).removeClass('valid').addClass("invalid");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        } else {
                            jQuery(this).removeClass('invalid').addClass("valid")
                        }
                    }
                    if (type == "tel") {
                        if (!isValidNumber($this.val())) {
                            proceed = !1;
                            message = "Only Number Allowed";
                            jQuery(this).removeClass('valid').addClass("invalid");
                            jQuery(this).addClass("border_red");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        } else {
                            if (jQuery("#popupform #number").length > 0) {
                                if (input.value.trim() > 0) {
                                    if (iti.isValidNumber()) {
                                        jQuery(this).removeClass('invalid').addClass("valid")
                                    } else {
                                        var errorCode = iti.getValidationError();
                                        if (errorCode < 0) {
                                            errorCode = 2
                                        }
                                        proceed = !1;
                                        errorMsg.innerHTML = errorMap[errorCode];
                                        jQuery(this).removeClass('valid').addClass("invalid");
                                        errorMsg.classList.remove("d-none")
                                    }
                                }
                            }
                            if (jQuery("#other-form #number").length > 0) {
                                if (input_sideform.value.trim() > 0) {
                                    if (iti_sideform.isValidNumber()) {
                                        jQuery(this).removeClass('invalid').addClass("valid")
                                    } else {
                                        var errorCode = iti_sideform.getValidationError();
                                        if (errorCode < 0) {
                                            errorCode = 2
                                        }
                                        proceed = !1;
                                        errorMsg_sideform.innerHTML = errorMap[errorCode];
                                        jQuery(this).removeClass('valid').addClass("invalid");
                                        errorMsg_sideform.classList.remove("d-none")
                                    }
                                }
                            }
                            if (jQuery("#saudi-form #number").length > 0) {
                                if (input_saudiform.value.trim() > 0) {
                                    if (iti_saudiform.isValidNumber()) {
                                        jQuery(this).removeClass('invalid').addClass("valid")
                                    } else {
                                        var errorCode = iti_saudiform.getValidationError();
                                        if (errorCode < 0) {
                                            errorCode = 2
                                        }
                                        proceed = !1;
                                        errorMsg_saudiform.innerHTML = errorMap[errorCode];
                                        jQuery(this).removeClass('valid').addClass("invalid");
                                        errorMsg_saudiform.classList.remove("d-none")
                                    }
                                }
                            }
                            if (jQuery(".job-form #number").length > 0 || jQuery(".create_job #number").length > 0) {
                                if ($this.val().length < 10 || $this.val().length > 12) {
                                    proceed = !1;
                                    message = "Please enter valid mobile number";
                                    jQuery(this).removeClass('valid').addClass("invalid");
                                    jQuery(this).next().text(message)
                                } else {
                                    jQuery(this).next().text("");
                                    jQuery(this).removeClass('invalid').addClass("valid")
                                }
                            }
                        }
                    }
                    if (type == "text") {
                        if (!isValidText($this.val())) {
                            proceed = !1;
                            message = "Number not allowed.";
                            jQuery(this).addClass("border_red");
                            jQuery(this).removeClass('valid').addClass("invalid");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        } else {
                            jQuery(this).removeClass('invalid').addClass("valid")
                        }
                    }
                }
            }
        });
        if ($(form).find("#upload_project_brief").val()) {
            var ext = $(form).find("#upload_project_brief").val().split(".").pop().toLowerCase();
            if ($.inArray(ext, ["gif", "png", "jpg", "jpeg", "doc", "docx", "ods", "ppt", "pptx", "pdf", "zip", ]) == -1) {
                proceed = !1;
                message = "Only Document, Image and Zip allowed";
                $(form).find("#upload_project_brief").addClass("border_red");
                $(form).find("#upload_project_brief").next().text(message)
            } else if ($(form).find("#upload_project_brief")[0].files[0].size > 8000000) {
                proceed = !1;
                message = "Max 8MB allowed";
                $(form).find("#upload_project_brief").addClass("border_red");
                $(form).find("#upload_project_brief").next().text(message)
            }
        }
        if ($(form).find("#upload_resume").val()) {
            var ext = $(form).find("#upload_resume").val().split(".").pop().toLowerCase();
            if ($.inArray(ext, ["doc", "docx", "ods", "pdf"]) == -1) {
                proceed = !1;
                message = "Only document allowed";
                $(form).find("#upload_resume").addClass("border_red");
                $(form).find("#upload_resume").next().text(message)
            } else if ($(form).find("#upload_resume")[0].files[0].size > 8000000) {
                proceed = !1;
                message = "Max 8MB allowed";
                $(form).find("#upload_resume").addClass("border_red");
                $(form).find("#upload_resume").next().text(message)
            }
        }
        $(form).find("textarea").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            if (required) {
                if (!$.trim($this.val())) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).removeClass('valid').addClass("invalid");
                    jQuery(this).next().text(message)
                } else {
                    if ($this.val().length < 25 || !isComment($this.val())) {
                        var inputName = $this.data("name");
                        proceed = !1;
                        message = "Tell us a little bit more about your project";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).next().text(message)
                    } else {
                        jQuery(this).removeClass("border_red");
                        jQuery(this).removeClass('invalid').addClass("valid");
                        jQuery(this).next().text("")
                    }
                }
            }
        });
        $(form).find("select").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            jQuery(this).next().text("");
            if (required) {
                if (!$.trim($this.val())) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).removeClass('valid').addClass("invalid");
                    jQuery(this).next().text(message)
                } else {
                    jQuery(this).removeClass('invalid').addClass("valid")
                }
            }
        });
        if (proceed) {
            const s = new Date();
            let start_time = s.getTime();
            $(form).find("#submit").prop("disabled", !0);
            $(form).find(".loader").css("display", "inline-block");
            var formData = new FormData(this);
            formData.append("action", "footerAjaxRequest");
            $.ajax({
                type: "POST",
                dataType: "json",
                url: 'https://raptormobileapps.com/order/leadform_singup.php',
                data: formData,
                processData: !1,
                cache: !1,
                contentType: !1,
                success: function(response) {
                    $(form).find(".loader").css("display", "none");
                    if (response.type == "success") {
                        const e = new Date();
                        let end_time = e.getTime();
                        var request_time = end_time - start_time;
                        ga("send", "event", "Form Submission", "Submit", "Timing", request_time);
                        if ($(form).hasClass("engagement-form")) {
                            $(".form_step5").hide();
                            $(".form_step6").show()
                        } else if ($(form).hasClass("job-form")) {
                            window.location.replace("/career-thank-you/?candidate_name=" + $(form).find("#name").val())
                        } else if ($(form).hasClass("create_job")) {
                            $(form).find("#submit").prop("disabled", !1);
                            $(form).find("input[type='text'],input[type='email'],input[type='tel'],input[type='file'],textarea,select").val("").removeClass("border_red").end();
                            $(form).find("#submit").next().css("display", "inline-block")
                        } else if ($(form).hasClass("saudi_form")) {
                            window.location.replace("/thank-you-riyadh/")
                        } else {
                            window.location.replace("/thank-you/")
                        }
                    } else {
                        if ($(form).hasClass("create_job")) {
                            $(form).find("#submit").next().text(response.message)
                        } else {
                            $(form).find(".form_error").css("color", "red");
                            $(form).find(".form_error").text(response.message)
                        }
                    }
                    $(form).find("#submit").prop("disabled", !1)
                },
            })
        } else {
            if (form.find('.error').length > 0) {
                var errorPosition = form.find('.error:first').offset().top;
                console.log(errorPosition);
                jQuery('html, body').animate({
                    scrollTop: errorPosition
                }, 500);
                return !1
            }
        }
    });
    jQuery(document).on("click", ".append-form #submit", function(e) {
        var proceed = !0,
            message = "";
        reset();
        jQuery(".error").text("");
        e.preventDefault();
        var form = jQuery(this).closest("form");
        $(form).find("input").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            if (required) {
                if (!$.trim($this.val())) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).closest(".form-group").find(".error").text(message)
                } else {
                    var inputName = $this.data("name");
                    jQuery(this).removeClass("border_red");
                    jQuery(this).next().text("");
                    var type = $this.attr("type");
                    if (type == "email") {
                        if (!isValidEmailAddress($this.val())) {
                            proceed = !1;
                            message = "Please enter valid email";
                            jQuery(this).addClass("border_red");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        }
                    }
                    if (type == "tel") {
                        if (!isValidNumber($this.val())) {
                            proceed = !1;
                            message = "Only Number Allowed";
                            jQuery(this).addClass("border_red");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        } else {
                            if (form.find("#number").length > 0) {
                                if (input_sideform.value.trim()) {
                                    if (iti_sideform.isValidNumber()) {} else {
                                        var errorCode = iti_sideform.getValidationError();
                                        if (errorCode < 0) {
                                            errorCode = 2
                                        }
                                        proceed = !1;
                                        errorMsg_sideform.innerHTML = errorMap[errorCode];
                                        errorMsg_sideform.classList.remove("d-none")
                                    }
                                }
                            }
                        }
                    }
                    if (type == "text") {
                        if (!isValidText($this.val())) {
                            proceed = !1;
                            message = "Number not allowed.";
                            jQuery(this).addClass("border_red");
                            jQuery(this).closest(".form-group").find(".error").text(message)
                        }
                    }
                }
            }
        });
        $(form).find("textarea").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            if (required) {
                if (!$.trim($this.val())) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).next().text(message)
                } else {
                    if ($this.val().length < 25 || !isComment($this.val())) {
                        var inputName = $this.data("name");
                        proceed = !1;
                        message = "Tell us a little bit more about your project";
                        jQuery(this).addClass("border_red");
                        jQuery(this).next().text(message)
                    } else {
                        jQuery(this).removeClass("border_red");
                        jQuery(this).next().text("")
                    }
                }
            }
        });
        $(form).find("select").each(function() {
            var $this = jQuery(this);
            var required = $this.attr("required");
            jQuery(this).removeClass("border_red");
            jQuery(this).next().text("");
            if (required) {
                if (!$.trim($this.val())) {
                    var inputName = $this.data("name");
                    proceed = !1;
                    message = inputName;
                    jQuery(this).addClass("border_red");
                    jQuery(this).next().text(message)
                }
            }
        });
        if (proceed) {
            $(form).find("input").each(function() {
                var $this = jQuery(this);
                var val = $this.val();
                jQuery("#popupform").find("#" + $this.attr("id") + "").val(val)
            });
            if (jQuery("#popupform #number").length > 0) {
                var iti = window.intlTelInput(input, {
                    geoIpLookup: function(callback) {
                        $.get("https://ipinfo.io", {
                            token: "e040158a9de718"
                        }, "jsonp").always(function(resp) {
                            var countryCode = resp && resp.country ? resp.country : "";
                            callback(countryCode)
                        })
                    },
                    hiddenInput: "full_number",
                    initialCountry: "auto",
                    utilsScript: "assets/js/utils.js",
                });
                window.iti = iti;
                if (form.find("#number").length > 0) {
                    iti.setCountry(iti_sideform.getSelectedCountryData().iso2)
                }
            }
            $(form).find("textarea").each(function() {
                var $this = jQuery(this);
                var val = $this.val();
                jQuery("#popupform").find("#" + $this.attr("id") + "").val(val)
            });
            var medium = jQuery(this).attr("data-medium");
            if (medium) {
                jQuery('[name="u_medium"]').val(medium)
            }
            $("#popform").modal("show")
        }
    });
    $(document).on("click", "#eng-form .eng-next", function(e) {
        var $click = $(this);
        $(this).parent().parent().find("input").each(function() {
            var value = "";
            var $this = $(this);
            var required = $this.attr("required");
            if (required) {
                var name = $this.attr("name");
                value = $("input[name='" + name + "']:checked").length;
                if (value <= 0) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(".err-msg").show()
                } else {
                    $(".err-msg").hide();
                    var val = $("input[name='" + name + "']:checked").map(function() {
                        return this.value
                    }).get().join(",");
                    name = name.replace("[]", "");
                    $(".inquiry_detail ." + name).html(val);
                    $(".inquiry_form ." + name).val(val);
                    $click.parent().parent().parent().hide();
                    $click.parent().parent().parent().next().show()
                }
            }
        })
    });
    $(document).on("click", "#eng-form .eng-prev", function() {
        $(this).closest(".eng-div").hide();
        $(this).closest(".eng-div").prev().show()
    });
    if (jQuery(".email_quote_subscribe").length > 0) {
        jQuery(document).on("click", ".email_quote_subscribe #submit", function() {
            jQuery("#error").remove();
            var email = jQuery(".email_quote_subscribe #email").val();
            if (email != "") {
                if (!isValidEmailAddress(email)) {
                    jQuery(".email_quote_subscribe #email").css("border", "1px solid red");
                    jQuery(".email_quote_subscribe #email").after("<span id='error' style='color:red'>Invalid email address. </span>");
                    return
                }
                jQuery("#popform #email").val(email);
                jQuery(".email_quote_subscribe #email").css("border", "");
                jQuery("#popform").modal("show")
            } else {
                jQuery(".email_quote_subscribe #email").css("border", "1px solid red");
                jQuery(".email_quote_subscribe #email").attr("placeholder", "Please enter your valid email address.");
                jQuery(".email_quote_subscribe #email").addClass("place-error")
            }
        })
    }
    $("[data-dismiss=modal]").on("click", function(e) {
        var $t = jQuery(this),
            target = $t[0].href || $t.data("target") || $t.parents(".modal") || [];
        $(target).find("input[type='text'],input[type='email'],input[type='tel'],input[type='file'],textarea,select").val("").removeClass("border_red").removeClass('invalid').removeClass('valid').end().find(".form-group .error").html("").end();
        $(target).find(".file-content .content-label").text("Upload your project brief here");
        $(".clear-file").hide()
    });
    $("#upload_project_brief").bind("change", function() {
        var filename = $("#upload_project_brief").val();
        if (/^\s*$/.test(filename)) {
            $(".file-content .content-label").text("Upload your project brief here");
            $(".clear-file").hide()
        } else {
            $(".file-content .content-label").text(filename.replace("C:\\fakepath\\", ""));
            $(".clear-file").show()
        }
    });
    $("#upload_resume").bind("change", function() {
        var filename = $("#upload_resume").val();
        if (/^\s*$/.test(filename)) {
            $(".file-content .content-label").text("Upload your resume here");
            $(".clear-file").hide()
        } else {
            $(".file-content .content-label").text(filename.replace("C:\\fakepath\\", ""));
            $(".clear-file").show()
        }
    });
    jQuery(document).on("click", ".clear-file", function() {
        jQuery(this).closest("form").find("#upload_project_brief").val("");
        $(".file-content .content-label").text("Upload your project brief here");
        $(".clear-file").hide()
    });
    jQuery(document).on("click", ".clear-resume-file", function() {
        jQuery(this).closest("form").find("#upload_resume").val("");
        $(".file-content .content-label").text("Upload your resume here");
        $(".clear-file").hide()
    })
});

function isValidEmailAddress(emailAddress) {
    var pattern = /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i;
    return pattern.test(emailAddress)
}

function isValidNumber(number) {
    var pattern = /^\d*[0-9](|.\d*[0-9]|,\d*[0-9])?$/;
    return pattern.test(number)
}

function isValidText(text) {
    var pattern = /^([^0-9]*)$/;
    return pattern.test(text)
}

function isComment(text) {
    var pattern = /[a-zA-Z]/;
    return pattern.test(text)
}

function testimonial_ajax(id) {
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "gpc_testimonials",
            page: id
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery("#grid").append(response.html);
                jQuery("#pagination .btn").attr("data-page", response.page_no)
            } else {
                jQuery(".vacancy_div .inner_category").html(response.html);
                jQuery("#pagination .btn").attr("disabled", !0)
            }
        },
        complete: function(data) {
            jQuery(".grid").masonry("reloadItems");
            jQuery(".grid").masonry("layout")
        },
    })
}
jQuery(document).ready(function() {
    jQuery(".model-exit .close").click(function() {
        jQuery(".model-exit").css("display", "none");
        jQuery("body").css("overflow", "unset")
    });
    jQuery(document).on("click", ".feature-active li", function() {
        jQuery(this).parent().find(".active").removeClass("active");
        jQuery(this).addClass("active")
    })
});
jQuery(window).scroll(function() {
    jQuery(".ux-process .ux-process-step").each(function() {
        var distance = jQuery(this).offset().top - 350;
        if (jQuery(window).scrollTop() >= distance) {
            jQuery(this).addClass("active")
        } else {
            jQuery(this).removeClass("active")
        }
    })
});
jQuery(document).on("click", ".openCalendly", function(e) {
    if (jQuery("#insertCalendly iframe").length < 1) {
        jQuery.getScript("https://assets.calendly.com/assets/external/widget.js");
        e.preventDefault();
        jQuery.getJSON("https://api.ipify.org?format=json", function(data) {
            jQuery("#CalendlyIp").val(data.ip);
            Calendly.initInlineWidget({
                url: "https://calendly.com/spaceo-schedule/60min?hide_gdpr_banner=1&sfid=" + getIP(),
                parentElement: document.getElementById("insertCalendly"),
                utm: {
                    utmTerm: window.location.href,
                },
            })
        })
    }
    jQuery("#calendly").modal("show")
});

function getIP() {
    var data1 = jQuery("#CalendlyIp").val();
    return data1
}
jQuery(document).ready(function() {
    jQuery(".filter_btns > li").on("click", function() {
        jQuery(this).addClass("current").siblings().removeClass("current");
        var curHei = jQuery(this).outerHeight();
        var reqHei = jQuery(this).find("ul").outerHeight(!0) + curHei;
        if (isNaN(reqHei)) {
            reqHei = 0
        }
        jQuery(this).parent().css({
            "min-height": reqHei + "px"
        })
    });
    jQuery(document).on("click", ".filter_btns  li a", function() {
        var cat = jQuery(this).data("cat");
        if (cat == null) {
            if (jQuery(this).parent().hasClass("all")) {
                jQuery("#portfolio_listing .portfolio-item").show()
            }
        } else {
            jQuery("#portfolio_listing .portfolio-item").hide();
            jQuery("#portfolio_listing .portfolio-item." + cat).show()
        }
    });
    if (jQuery(".tax-showcase-category").length > 0) {
        jQuery(window).on("load", function() {
            var curHei = jQuery(".filter_btns .has_submenu.current").outerHeight();
            var reqHei = jQuery(".filter_btns .has_submenu.current").find("ul").outerHeight(!0) + curHei;
            jQuery(".filter_btns .has_submenu.current").parent().css({
                "min-height": reqHei + "px"
            })
        })
    }
});
jQuery(document).ready(function() {
    jQuery(".chapter-point li a").click(function() {
        jQuery(".chapter-point li a").removeClass("active");
        jQuery(this).addClass("active")
    });
    jQuery(".chapter-bx").click(function() {
        jQuery(".chapter-bx").removeClass("active");
        jQuery(this).addClass("active")
    });
    jQuery(".chp-bx-btm a").click(function() {
        jQuery(".chp-bx-btm a").removeClass("active");
        jQuery(this).addClass("active")
    });
    jQuery(".chapter-title a").click(function() {
        jQuery(this).attr("target", "_self")
    });
    jQuery(window).scroll(function() {
        var scroll = jQuery(window).scrollTop();
        if (scroll >= 500) {
            jQuery(".chapter-left-side-box").addClass("sticky")
        } else {
            jQuery(".chapter-left-side-box").removeClass("sticky")
        }
        if (jQuery(window).scrollTop() + jQuery(window).height() > jQuery(document).height() - 1200) {
            jQuery(".chapter-left-side-box").removeClass("sticky")
        }
    })
});
jQuery(document).ready(function() {
    var anchors = jQuery("body").find("[id]");
    var values = [];
    for (var i = 0; i < anchors.length; i++) {
        if (jQuery('.slider_index li a[href="#' + jQuery(anchors[i]).attr("id") + '"]').length > 0) {
            values.push(jQuery(anchors[i]))
        }
    }
    jQuery(window).scroll(function() {
        var scrollTop = jQuery(document).scrollTop();
        for (var i = 0; i < values.length; i++) {
            if (jQuery('.slider_index li a[href="#' + jQuery(values[i]).attr("id") + '"]').length > 0) {
                if (scrollTop > jQuery(values[i]).offset().top - 200) {
                    if (jQuery(values[i + 1]).length > 0) {
                        if (scrollTop < jQuery(values[i + 1]).offset().top - 200) {
                            jQuery('.slider_index li a[href="#' + jQuery(values[i]).attr("id") + '"]').parent("li").addClass("active")
                        } else {
                            jQuery('.slider_index li a[href="#' + jQuery(values[i]).attr("id") + '"]').parent("li").removeClass("active")
                        }
                    } else {
                        jQuery('.slider_index li a[href="#' + jQuery(values[i]).attr("id") + '"]').parent("li").addClass("active")
                    }
                } else {
                    jQuery('.slider_index li a[href="#' + jQuery(values[i]).attr("id") + '"]').parent("li").removeClass("active")
                }
            }
        }
    });
    jQuery(".blog_index_toggle_btn").click(function() {
        jQuery(".blog_index").animate({
            opacity: 1,
            width: "toggle",
            height: "toggle",
        }, 100, function() {});
        jQuery(".blog_index_cover").toggleClass("open")
    })
});
var faq = 0;
jQuery(document).scroll(function() {
    if (jQuery(".single-post .inside-article, .single-templates .inside-article, .single-glossary .inside-article").length > 0) {
        var y = jQuery(this).scrollTop();
        var ct = jQuery(".entry-content").offset().top - 10;
        var cb = jQuery(".site-footer").offset().top - 1000;
        var bf = jQuery(".entry-content").offset().top - 200;
        if (jQuery(".one-open-faq").length > 0) {
            faq = jQuery(".one-open-faq").outerHeight() + jQuery('.sidemenu-fx').outerHeight()
        }
        if (y > ct && y < cb) {
            jQuery(".blog_btns").show()
        } else {
            jQuery(".blog_btns").hide()
        }
        if (y > bf && y < (cb - faq)) {
            jQuery(".blog-fixed").addClass('fixed')
        } else {
            jQuery(".blog-fixed").removeClass('fixed')
        }
    }
});
jQuery(document).scroll(function() {
    if (jQuery(".single-post .right-side").length > 0) {
        var y = jQuery(this).scrollTop();
        var ct = jQuery(".entry-content").offset().top - 300;
        var cb = jQuery(".site-footer").offset().top - 1200;
        if (y > ct && y < cb) {
            jQuery(".right-side").show()
        } else {
            jQuery(".right-side").hide()
        }
    }
});
jQuery(document).scroll(function() {
    if (jQuery(".single-post .left-side-index").length > 0) {
        var y = jQuery(this).scrollTop();
        var ct = jQuery(".entry-content").offset().top + 280;
        var cb = jQuery(".site-footer").offset().top - 900;
        if (y > ct && y < cb) {
            jQuery(".left-side-index").show()
        } else {
            jQuery(".left-side-index").hide()
        }
    }
});
jQuery(document).scroll(function() {
    if (jQuery(".blog-content").length > 0) {
        jQuery(".popular_post.autoscroll").removeClass("active");
        var y = jQuery(this).scrollTop();
        var ct = jQuery(".blog-content").offset().top - 150;
        var cb = jQuery(".blog_form_cover").offset().top - 150;
        if (y > ct && y < cb) {
            jQuery(".popular_post").show()
        } else {
            jQuery(".popular_post").hide()
        }
    }
});
if (jQuery(".life_at_spaceo").length > 0) {
    jQuery(".owl-carousel.life_at_spaceo").owlCarousel({
        margin: 30,
        nav: !1,
        dots: !0,
        items: 1,
        lazyLoad: !1,
        loop: !0,
        responsive: {
            0: {
                items: 1,
            },
            768: {
                items: 1,
            },
        },
    })
}
jQuery(document).ready(function() {
    jQuery(".down_arrow").click(function() {
        jQuery("html,body").animate({
            scrollTop: jQuery("#animation_block").offset().top - 70
        }, "slow")
    })
});

function job_ajax(elm, termid, page_number) {
    jQuery("#page_number").val(page_number);
    jQuery(elm).siblings().removeClass("active");
    jQuery(elm).addClass("active");
    if (elm != "") {
        jQuery(".category_content #career_title").html(jQuery(elm).find(".title").text())
    }
    jQuery("#term_id").val(termid);
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "get_job_list",
            termid: termid,
            page_number: page_number
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery(".vacancy_div .inner_category").html(response.html);
                if (jQuery("#page_number").val() == response.count) {
                    jQuery(".category_content .next_prev_btn .next").hide()
                } else {
                    jQuery(".category_content .next_prev_btn .next").show()
                }
                if (jQuery("#page_number").val() == 1) {
                    jQuery(".category_content .next_prev_btn .prev").hide()
                } else {
                    jQuery(".category_content .next_prev_btn .prev").show()
                }
            } else {
                jQuery(".vacancy_div .inner_category").html(response.html)
            }
        },
    })
}
jQuery("#custom_upload").click(function() {
    jQuery("#inputfile").click()
});
jQuery("#inputfile").change(function() {
    var filename = jQuery("input[type=file]").val().split("\\").pop();
    jQuery("#custom_upload #filename").html(filename)
});
jQuery(document).on("click", ".category_content .next_prev_btn .next", function() {
    var term_id = jQuery("#term_id").val();
    var page_number = parseInt(jQuery("#page_number").val());
    page_number = page_number + 1;
    job_ajax("", term_id, page_number)
});
jQuery(document).on("click", ".category_content .next_prev_btn .prev", function() {
    var term_id = jQuery("#term_id").val();
    var page_number = parseInt(jQuery("#page_number").val());
    page_number = page_number - 1;
    job_ajax("", term_id, page_number)
});
jQuery(document).on("click", ".career_apply", function() {
    var postid = jQuery(this).data("postid");
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "get_job_detail",
            postid: postid
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery("#carrer-popup .append-detail").html(response.html);
                jQuery("#carrer-popup").modal("show")
            } else {
                jQuery("#carrer-popup .append-detail").html(response.html)
            }
        },
    })
});
if (jQuery(".vacancy_category .default").length > 0) {
    jQuery(".vacancy_category .default").click()
}
document.addEventListener("wpcf7mailsent", function(event) {
    jQuery("#career_popup").modal("hide")
}, !1);
jQuery(document).on("click", "#career_readmore_ver2", function() {
    var postid = jQuery(this).data("postid");
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "get_job_detail",
            postid: postid
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery("#Read-more #job_modal_content .modal-title").html(response.title);
                jQuery("#Read-more #job_modal_content .modal-position").html(response.position);
                jQuery("#Read-more #job_modal_content #job_left").html(response.job_left);
                jQuery("#Read-more #job_modal_content .modal-apply").attr("data-postid", postid);
                jQuery("#Read-more").modal("show")
            } else {
                jQuery(".vacancy_div .inner_category").html(response.html)
            }
        },
    })
});
jQuery(document).on("click", "#career_apply_ver2", function() {
    var postid = jQuery(this).data("postid");
    jQuery("#Read-more").on("hidden.bs.modal", function() {
        jQuery("body").addClass("modal-open")
    });
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "get_job_detail",
            postid: postid
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery("#apply-now form #job_title").val(response.job_title);
                jQuery("#apply-now #apply-title").html(response.job_title);
                jQuery("#apply-now").modal("show")
            } else {
                jQuery(".vacancy_div .inner_category").html(response.html)
            }
        },
    })
});
jQuery(document).on("click", ".mc-spaceo-form .button", function(event) {
    var $form = jQuery(this).closest("form");
    if (event) event.preventDefault();
    if (jQuery($form).find("#mce-EMAIL").val() != "") {
        register($form)
    } else {
        jQuery($form).find("#mce-error-response").html("Email id required").show()
    }
});

function register($form) {
    jQuery.ajax({
        type: $form.attr("method"),
        url: $form.attr("action"),
        data: $form.serialize(),
        cache: !1,
        dataType: "json",
        contentType: "application/json; charset=utf-8",
        error: function(err) {
            alert("Could not connect to the registration server. Please try again later.")
        },
        success: function(data) {
            jQuery(".response").hide();
            if (data.result != "success") {
                jQuery($form).find("#mce-error-response").html(data.msg).show();
                jQuery("#mce-error-response a").replaceWith("")
            } else {
                jQuery($form).find("#mce-success-response").html(data.msg).show()
            }
        },
    })
}
jQuery(document).on("click", ".blog_btn.rating", function() {
    var id = jQuery(this).data("id");
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "blog_ratting",
            id: id
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery(".blog_btn.rating span").html(response.count);
                jQuery(".blog_btn.rating").addClass("active")
            }
        },
    })
});
if (jQuery(".blog_btn.rating").length > 0) {
    var id = jQuery(".blog_btn.rating").data("id");
    jQuery.ajax({
        type: "POST",
        dataType: "json",
        url: '',
        data: {
            action: "blog_ratting_fetch",
            id: id
        },
        success: function(response) {
            if (response.type == "success") {
                jQuery(".blog_btn.rating span").html(response.count);
                jQuery(".entry-meta .blog-views").html(response.page_view)
            }
        },
    })
}
jQuery(document).ready(function() {
    jQuery(".callout_box .hvr-ripple-out").click(function() {
        var $this = jQuery(this);
        var $parent = jQuery(this).parent();
        var email = $parent.find('input[type="email"]').val();
        $parent.find(".mce-error-response-reg").html("");
        if (email != "") {
            var validornot = isEmail(email);
            if (validornot == !0) {
                jQuery("#popform #email").val(email);
                jQuery("#popform").modal("show");
                $parent.find('input[type="email"]').val("");
                $parent.find(".mce-error-response-reg").html("");
                $parent.parent().find(".blog-open-modal input").css("border", "1px solid #e8e8e8")
            } else {
                var str = email;
                var index = str.indexOf("@");
                if (index == -1) {
                    $parent.parent().find(".blog-open-modal input").css("border", "1px solid red");
                    $parent.find(".mce-error-response-reg").html("<label class=\"email-error\">Please include an '@' in the email address. '" + str + "' is missing an '@'.</label>").show()
                } else {
                    $parent.parent().find(".blog-open-modal input").css("border", "1px solid red");
                    $parent.find(".mce-error-response-reg").html("<label class=\"email-error\">Please enter a part following '@'. '" + str + "' is incomplete.</label>").show()
                }
            }
        } else {
            $parent.parent().find(".blog-open-modal input").css("border", "1px solid red");
            $parent.find(".mce-error-response-reg").html('<label class="email-error">Email is required!</label>').show()
        }
    })
});

function isEmail(email) {
    var regex = /^([a-zA-Z0-9_.-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email)
}
var isClicked;
jQuery(document).on("click", ".blog_index a, .page_scroll_links a, .chapter-point a, .sidemenu-list-scroll a", function(e) {
    e.preventDefault();
    var menu_height = jQuery(".site-header").outerHeight();
    var href = jQuery(this).attr("href");
    var TOC_height = 0;
    if (jQuery(window).width() < 1199 && jQuery('.blog_index').length > 0) {
        jQuery('.blog_index_cover').removeClass('open');
        var TOC_height = jQuery('.blog_index_cover').outerHeight()
    }
    if (jQuery('.sidemenu-list-scroll').length > 0) {
        isClicked = !0;
        console.log('click ' + isClicked);
        menu_height = menu_height + jQuery('.h2-stickey').outerHeight()
    }
    setTimeout(function() {
        jQuery("html,body").animate({
            scrollTop: jQuery(href).offset().top - menu_height - TOC_height,
        }, 0)
    }, 0);
    isClicked = !1;
    console.log('after scroll ' + isClicked)
});
jQuery(window).scroll(function() {
    if (jQuery(this).scrollTop() > 500) {
        jQuery(".back-button").addClass("d-block")
    } else {
        jQuery(".back-button").removeClass("d-block")
    }
});
jQuery(window).load(function() {
    var referrer = document.referrer;
    jQuery('[name="referral_url"]').val(referrer)
});
jQuery(document).on("click", ".fetch-categories", function() {
    var form = jQuery(this).closest("form");
    var cat_value = [];
    form.find("input:checkbox:checked").each(function() {
        cat_value.push(jQuery(this).val())
    });
    if (cat_value.length > 0) {
        var pretext = "I want to create a photo editing app by integrating features like ";
        jQuery("#popform").find("form").find("#Comment").val(pretext + cat_value.join(", ") + ".");
        jQuery("#popform").modal("show")
    } else {
        jQuery("#popform").modal("show")
    }
});
jQuery(document).on("click", ".zomato_cta #submit", function() {
    var text = jQuery(".zomato_cta .text").html();
    var appname = jQuery("#applike").find(":selected").text();
    jQuery("#popform #Comment").val(text + " " + appname);
    jQuery("#popform").modal("show")
});
jQuery(document).on("click", ".uber-app #submit", function(e) {
    e.preventDefault();
    jQuery(".uber-app .error").remove();
    var email = jQuery(".uber-app #email").val();
    if (email) {
        jQuery("#popform #email").val(email);
        var appname = jQuery(".uber-app #uberapplike").find(":selected").text();
        var text = "Hi, I want to create an app like " + appname + ". Could you please help me with the quote and timeline? If you need any details from my side, please let me know. ";
        jQuery("#popform #Comment").val(text);
        jQuery("#popform").modal("show")
    } else {
        jQuery(".uber-app #submit").parent().after('<span class="error">Please enter valid email</span>')
    }
});
jQuery(document).ready(function() {
    var session_url = "";
    var refer_url = document.referrer;
    if (refer_url.indexOf("spaceotechnologies.com") == -1) {
        if (!jQuery("body").hasClass("session-created")) {
            jQuery.ajax({
                type: "POST",
                dataType: "json",
                url: '',
                async: !0,
                data: {
                    action: "create_session",
                    referal_url: window.location.href,
                    host_name: refer_url,
                },
                beforeSend: function() {},
                error: function(err) {},
                complete: function(response) {
                    jQuery("body").addClass("session-created");
                    getSession()
                },
            })
        }
    }

    function getSession() {
        jQuery.ajax({
            type: "GET",
            dataType: "json",
            url: '',
            async: !0,
            data: {
                action: "read_session",
            },
            beforeSend: function() {},
            error: function(err) {},
            success: function(response) {
                var responseData = response;
                if ((responseData.query_param == undefined || responseData.query_param == null) && responseData.init_query_url == undefined) {
                    session_url = window.location.href
                } else {
                    if (responseData.query_param != null && responseData.query_param != undefined) {
                        session_url = responseData.init_query_url + "?" + responseData.query_param
                    } else {
                        session_url = responseData.init_query_url
                    }
                }
                jQuery('[name="session_url"]').val(session_url);
                var host_name = responseData.init_host_name;
                var u_source = "";
                if (host_name != null) {
                    if ((session_url.indexOf("ppc") > -1 && host_name.indexOf("google") > -1) || window.location.href.indexOf("ppc") > -1 || session_url.indexOf("gclid") > -1) {
                        u_source = "ppc"
                    } else if (host_name == "") {
                        u_source = "direct"
                    } else if (host_name.indexOf("google") > -1 || host_name.indexOf("bing") > -1 || host_name.indexOf("yahoo") > -1 || host_name.indexOf("duckduckgo") > -1 || host_name.indexOf("ecosia") > -1 || host_name.indexOf("baidu") > -1 || host_name.indexOf("aol") > -1 || host_name.indexOf("qwant") > -1 || host_name.indexOf("yandex") > -1 || host_name.indexOf("ask") > -1 || host_name.indexOf("searchencrypt") > -1) {
                        u_source = "organic"
                    } else if (host_name.indexOf("facebook") > -1 || host_name.indexOf("twitter") > -1 || host_name.indexOf("linkedin") > -1 || host_name.indexOf("youtube") > -1 || host_name.indexOf("pinterest") > -1 || host_name.indexOf("reddit") > -1 || host_name.indexOf("quora") > -1 || host_name.indexOf("instagram") > -1 || host_name.indexOf("flickr") > -1 || host_name.indexOf("snapchat") > -1 || host_name.indexOf("vimeo") > -1 || host_name.indexOf("digg") > -1 || host_name.indexOf("switchy") > -1) {
                        u_source = "social"
                    } else {
                        u_source = "referral"
                    }
                    jQuery('[name="u_source"]').val(u_source);
                    jQuery('[name="u_referring_domain"]').val(host_name)
                }
                jQuery("body").addClass("session-completed")
            },
        })
    }
    if (refer_url.indexOf("spaceotechnologies.com") != -1) {
        getSession()
    }
    jQuery(document).on("click", ".open-qouteform", function(e) {
        var medium = jQuery(this).attr("data-medium");
        if (medium) {
            jQuery('[name="u_medium"]').val(medium)
        }
        jQuery("#popform").modal("show")
    });
    var b = 1;
    jQuery(".entry-content button").each(function(btn) {
        if (jQuery(this).data("target") == "#popform") {
            jQuery(this).removeAttr("data-target");
            jQuery(this).removeAttr("data-toggle");
            jQuery(this).addClass("open-qouteform");
            jQuery(this).attr("data-medium", "B_" + b);
            b = b + 1
        }
    });
    jQuery("#other-form #submit").attr("data-medium", "S_1")
});
jQuery(document).on("click", ".open-leadership", function(e) {
    $this = jQuery(this);
    var image = $this.find("img").attr("src");
    var name = $this.find(".leader-name").text();
    var designation = $this.find(".leader-designation").text();
    var description = $this.attr("data-description");
    var linkedin = $this.data("linkedin");
    var email = $this.data("email");
    var social = "";
    if (linkedin) {
        social += '<li><a href="' + linkedin + '" target="_blank" style="background: #007AB9;" class="abc" rel="noopener noreferrer"><img src="https://www.spaceotechnologies.com/wp-content/uploads/2020/08/linked-in.svg" alt="linked-in"/></a> </li>'
    }
    if (email) {
        social += '<li><a href="mailto:' + email + '" target="_blank" style="background:#E23C3C;" class="abc" rel="noopener noreferrer"><img src="https://www.spaceotechnologies.com/wp-content/uploads/2020/12/mail.svg" alt="mail"/></a></li>'
    }
    jQuery("#leader-popup #leadership-image").find("img").attr("src", image);
    jQuery("#leader-popup #leadership-name").html(name);
    jQuery("#leader-popup #leadership-designation").html(designation);
    jQuery("#leader-popup .social-contacts").html(social);
    jQuery("#leader-popup #leadership-description").html(description);
    jQuery("#leader-popup").modal("show")
});
jQuery(document).on("mouseover", ".laundary-box", function(e) {
    var src = jQuery(this).attr("data-src");
    jQuery(".margin-image").attr("src", src)
});
jQuery(document).on("click", ".copy-clipboard", function(ev) {
    ev.preventDefault();
    var $copyButton = jQuery(this);
    $pre = jQuery(this).parent().find("pre");
    if ($pre.length) {
        var textArea = document.createElement("textarea");
        textArea.style.position = "fixed";
        textArea.style.top = 0;
        textArea.style.left = 0;
        textArea.style.width = "2em";
        textArea.style.height = "2em";
        textArea.style.padding = 0;
        textArea.style.border = "none";
        textArea.style.outline = "none";
        textArea.style.boxShadow = "none";
        textArea.style.background = "transparent";
        textArea.value = $pre.text();
        document.body.appendChild(textArea);
        textArea.select();
        try {
            $copyButton.addClass('pointer-none');
            document.execCommand("copy");
            $copyButton.append('<p class="copied">Copied</p>')
        } catch (err) {
            $copyButton.append('<p class="copied">FAILED: Could not copy</p>')
        }
        setTimeout(function() {
            $copyButton.removeClass('pointer-none');
            jQuery(".copied").remove()
        }, 3000);
        textArea.remove()
    }
});
jQuery(document).ready(function() {
    if (jQuery('.callout_box').length > 0) {
        jQuery(window).scroll(function() {
            var windowHeight = jQuery(window).height();
            var scrollTop = jQuery(this).scrollTop();
            var boxId = 1;
            jQuery('.callout_box').each(function() {
                var boxTop = jQuery(this).offset().top;
                var boxHeight = jQuery(this).outerHeight();
                if (boxTop < scrollTop + windowHeight - boxHeight && boxTop + boxHeight > scrollTop) {
                    if (jQuery(".cta-overlay-" + boxId).length < 1) {
                        jQuery('header').before('<div class="cta-overlay-' + boxId + '"></div>');
                        jQuery(this).addClass('active')
                    }
                } else {
                    jQuery('div.cta-overlay-' + boxId).remove();
                    jQuery(this).removeClass('active')
                }
                boxId = boxId + 1
            })
        });
        jQuery(document).mouseup(function(e) {
            var container = jQuery(".callout_box");
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                if (e.target.className.indexOf('cta-overlay-') == 0) {
                    jQuery('body').addClass(e.target.className);
                    jQuery("[class^=cta-overlay-]").remove();
                    container.removeClass('active')
                }
            }
        })
    }
});
jQuery(document).ready(function() {
    if (jQuery('.entry-content').length > 0) {
        jQuery(window).scroll(function() {
            var scroll = jQuery(window).scrollTop();
            if (scroll >= jQuery('.entry-content').offset().top - 100) {
                if (!jQuery(".blog_index_cover").hasClass("is-visible")) {
                    jQuery(".blog_index_cover").removeClass("open");
                    jQuery(".blog_index").css('display', 'none')
                }
                jQuery(".blog_index_cover").addClass("is-visible");
                jQuery(".right-side").addClass("is-visible")
            } else {
                jQuery(".blog_index_cover").removeClass("is-visible");
                jQuery(".right-side").removeClass("is-visible")
            }
            if (jQuery(window).scrollTop() > jQuery('article').height() - jQuery('.blog_index_cover').height() - jQuery('.author_bio').height()) {
                jQuery(".blog_index_cover").removeClass("is-visible");
                jQuery(".right-side").removeClass("is-visible")
            }
        })
    }
    if (jQuery('.blog_index_cover').length > 0 && jQuery(window).width() < 1199) {
        jQuery(document).on('click', function(e) {
            if (!jQuery(e.target).closest('.blog_index_cover').length) {
                jQuery('.blog_index_cover').removeClass('open')
            }
        })
    }
});
jQuery(document).ready(function() {
    if (jQuery('.blog_index').length > 0) {
        var anchors = jQuery('body').find('[id]');
        var anchors_index = [];
        for (var i = 0; i < anchors.length; i++) {
            if (jQuery('.blog_index li a[href="#' + jQuery(anchors[i]).attr('id') + '"]').length > 0) {
                anchors_index.push(anchors[i])
            }
        }
        jQuery(window).scroll(function() {
            jQuery('.blog_index li').removeClass('active');
            var scrollTop = jQuery(document).scrollTop();
            for (var i = 0; i < anchors_index.length; i++) {
                if ((scrollTop > jQuery(anchors_index[i]).offset().top - 110 && (jQuery(anchors_index[i + 1]).length > 0 && scrollTop < jQuery(anchors_index[i + 1]).offset().top - 110)) || (scrollTop > jQuery(anchors_index[i]).offset().top - 110 && jQuery(anchors_index[i + 1]).length < 1)) {
                    jQuery('.blog_index li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').addClass('active');
                    jQuery('.blog_index li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').closest('ol').closest('li').addClass('active')
                } else {
                    jQuery('.blog_index li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').removeClass('active')
                }
            }
        });
        if (jQuery(window).width() > 1199) {
            jQuery(".blog_index").css('display', 'block');
            jQuery(".blog_index_cover").addClass("open")
        }
    }
    if (jQuery('.sidemenu-list-scroll').length > 0) {
        var anchors = jQuery('body').find('[id]');
        var anchors_index = [];
        for (var i = 0; i < anchors.length; i++) {
            if (jQuery('.sidemenu-list-scroll li a[href="#' + jQuery(anchors[i]).attr('id') + '"]').length > 0) {
                anchors_index.push(anchors[i])
            }
        }
        if (!isClicked) {
            console.log('Scroll ' + isClicked);
            jQuery(window).scroll(function() {
                jQuery('.sidemenu-list-scroll li').removeClass('active');
                var scrollTop = jQuery(document).scrollTop();
                for (var i = 0; i < anchors_index.length; i++) {
                    if ((scrollTop > jQuery(anchors_index[i]).offset().top - 200 && (jQuery(anchors_index[i + 1]).length > 0 && scrollTop < jQuery(anchors_index[i + 1]).offset().top - 200)) || (scrollTop > jQuery(anchors_index[i]).offset().top - 200 && jQuery(anchors_index[i + 1]).length < 1)) {
                        jQuery('.sidemenu-list-scroll li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').addClass('active');
                        jQuery('.sidemenu-list-scroll li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').closest('ol').closest('li').addClass('active')
                    } else {
                        jQuery('.sidemenu-list-scroll li a[href="#' + jQuery(anchors_index[i]).attr('id') + '"]').closest('li').removeClass('active')
                    }
                }
            });
            if (jQuery(window).width() > 1199) {
                jQuery(".sidemenu-list-scroll").css('display', 'block');
                jQuery(".sidemenu-list-scroll").addClass("open")
            }
        }
    }
});
jQuery(document).on('click', '.js-next', function() {
    jQuery('.error.option').remove();
    var device_type = jQuery('.platform.active input[type=radio]:checked').val();
    var app_type = jQuery('.platform.active input[type=checkbox]:checked').val();
    var current_step = jQuery(this).parent().parent().find('.platform.active')[0];
    if (jQuery(current_step).hasClass('feature-list') && jQuery('.platform.active.feature-list input[type=checkbox]:checked').length < 3) {
        jQuery(this).parent().before('<span class="error option">Please select minimum three features for your app.<span>');
        var errorPosition = jQuery('.error:visible').offset().top
        jQuery('html, body').animate({
            scrollTop: errorPosition + 200
        }, 500);
        return !1
    }
    if (device_type || app_type) {
        var device_type_in = jQuery('.platform input[name=device_type]:checked').data('slug');
        var app_type_in = jQuery('.platform input[name=app_type]:checked').data('slug');
        jQuery('.js-next,.js-prev').show();
        jQuery('.fn-feature-list').hide();
        jQuery('.' + device_type_in + '.' + app_type_in).show();
        if (jQuery(current_step).next().hasClass('platform')) {
            jQuery('.process-wrap').removeClass(function(index, className) {
                return (className.match(/(^|\s)active-step-\S+/g) || []).join(' ')
            }).addClass('active-' + jQuery(current_step).next()[0].id);
            jQuery(current_step).removeClass('active').next().addClass('active')
        }
        if (!jQuery(current_step).next().next().hasClass('platform')) {
            jQuery(this).hide()
        }
    } else {
        if (jQuery(current_step).hasClass('platform-listing')) {
            jQuery(this).parent().before('<span class="error option">Please select a platform for your app.<span>');
            var errorPosition = jQuery('.error:visible').offset().top
            jQuery('html, body').animate({
                scrollTop: errorPosition + 200
            }, 500);
            return !1
        }
        if (jQuery(current_step).hasClass('app-type-listing')) {
            jQuery(this).parent().before('<span class="error option">Please select an app category that you want to build.<span>');
            var errorPosition = jQuery('.error:visible').offset().top
            jQuery('html, body').animate({
                scrollTop: errorPosition + 200
            }, 500);
            return !1
        }
    }
})
jQuery(document).on('click', '.js-prev', function() {
    jQuery('.error.option').remove();
    jQuery('.js-next,.js-prev').show();
    var current_step = jQuery(this).parent().parent().find('.platform.active')[0];
    if (jQuery(current_step).prev().hasClass('platform')) {
        jQuery('.process-wrap').removeClass(function(index, className) {
            return (className.match(/(^|\s)active-step-\S+/g) || []).join(' ')
        }).addClass('active-' + jQuery(current_step).prev()[0].id);
        jQuery(current_step).removeClass('active').prev().addClass('active')
    }
    if (!jQuery(current_step).prev().prev().hasClass('platform')) {
        jQuery(this).hide()
    }
})
jQuery(document).on('change', '.platform input[type=radio],.platform input[type=checkbox]', function() {
    jQuery('.error.option').remove();
    jQuery('.right-info .cal-right-data').hide();
    if (jQuery(this).attr('type') == 'radio') {
        jQuery('.platform input[type=checkbox]').prop("checked", !1)
    }
    var device_type = jQuery('.platform input[name=device_type]:checked').val();
    var app_type = jQuery('.platform input[name=app_type]:checked').val();
    var yourArray = [];
    jQuery(".platform input:checkbox[name=features]:checked").each(function() {
        yourArray.push(jQuery(this).val())
    });
    var right_html = '';
    var mail_html = '';
    if (device_type) {
        right_html += '<div class="listby"><p>Platform: </p><p><span class="txt-lineby">' + device_type + '</span></p></div>';
        mail_html += '<br>Platform: ' + device_type
    }
    if (app_type) {
        right_html += '<div class="listby"><p>Type of App: </p><p><span class="txt-lineby">' + app_type + '</span></p></div>';
        mail_html += '<br>Type of App: ' + app_type + ''
    }
    if (yourArray.length > 0) {
        right_html += '<div class="listby"><p>Features: </p><ul>';
        var i;
        mail_html += '<br>Features:';
        for (i = 0; i < yourArray.length; ++i) {
            var cnt = i + 1;
            right_html += '<li>' + cnt + '. ' + yourArray[i] + '</li>';
            mail_html += '<br>' + cnt + '. ' + yourArray[i] + ''
        }
        right_html += '</ul></div>'
    }
    if (right_html) {
        jQuery('.right-info .cal-right-data').html(right_html);
        jQuery('#app_description').val(mail_html);
        jQuery('.right-info .cal-right-data').show()
    }
})
jQuery(document).ready(function() {
    if (jQuery('#back-top-new').length > 0) {
        let calcScrollValue = () => {
            let scrollProgress = document.getElementById("back-top-new");
            let progressValue = document.getElementById("back-top-value");
            let pos = document.documentElement.scrollTop;
            let calcHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            let scrollValue = Math.round((pos * 100) / calcHeight);
            if (pos > 100) {
                scrollProgress.style.display = "grid"
            } else {
                scrollProgress.style.display = "none"
            }
            scrollProgress.addEventListener("click", () => {
                document.documentElement.scrollTop = 0
            });
            scrollProgress.style.background = `conic-gradient(#222428 ${scrollValue}%, #ffffff ${scrollValue}%)`
        };
        window.onscroll = calcScrollValue;
        window.onload = calcScrollValue
    }
});
jQuery(document).on("submit", ".write-form", function(e) {
    var $ = jQuery;
    var proceed = !0,
        message = "";
    e.preventDefault();
    var form = jQuery(this).closest("form");
    jQuery(".error").text("");
    $(form).find("input").each(function() {
        var $this = jQuery(this);
        var required = $this.attr("required");
        jQuery(this).removeClass("border_red");
        if (required) {
            if (!$.trim($this.val())) {
                var inputName = $this.data("name");
                proceed = !1;
                message = inputName;
                jQuery(this).addClass("border_red");
                jQuery(this).removeClass('valid').addClass("invalid");
                jQuery(this).closest(".form-group").find(".error").text(message)
            } else {
                var inputName = $this.data("name");
                jQuery(this).removeClass("border_red");
                jQuery(this).closest(".form-group").find(".error").text('');
                var type = $this.attr("type");
                if (type == "email") {
                    if (!isValidEmailAddress($this.val())) {
                        proceed = !1;
                        message = "Please enter valid email";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).closest(".form-group").find(".error").text(message)
                    } else {
                        jQuery(this).removeClass('invalid').addClass("valid")
                    }
                }
                if (type == "text") {
                    if (!isValidText($this.val())) {
                        proceed = !1;
                        message = "Number not allowed.";
                        jQuery(this).addClass("border_red");
                        jQuery(this).removeClass('valid').addClass("invalid");
                        jQuery(this).closest(".form-group").find(".error").text(message)
                    } else {
                        jQuery(this).removeClass('invalid').addClass("valid")
                    }
                }
            }
        }
    });
    $(form).find("textarea").each(function() {
        var $this = jQuery(this);
        var required = $this.attr("required");
        jQuery(this).removeClass("border_red");
        if (required) {
            if (!$.trim($this.val())) {
                var inputName = $this.data("name");
                proceed = !1;
                message = inputName;
                jQuery(this).addClass("border_red");
                jQuery(this).removeClass('valid').addClass("invalid");
                jQuery(this).next().text(message)
            } else {
                jQuery(this).removeClass("border_red");
                jQuery(this).removeClass('invalid').addClass("valid");
                jQuery(this).next().text("")
            }
        }
    });
    $(form).find("input[type='checkbox']").each(function() {
        var $this = jQuery(this);
        var required = $this.attr("required");
        jQuery(this).removeClass("border_red");
        jQuery(this).closest(".form-group").find(".error").text('');
        if (required) {
            if (jQuery("input:checkbox[name='interested[]']:checked").length < 1) {
                var inputName = $this.data("name");
                proceed = !1;
                message = inputName;
                jQuery(this).addClass("border_red");
                jQuery(this).removeClass('valid').addClass("invalid");
                jQuery(this).closest(".form-group").find(".error").text(message)
            } else {
                jQuery(this).removeClass('invalid').addClass("valid")
            }
        }
    });
    if (proceed) {
        $(form).find(".loader").css("display", "inline-block");
        var formData = new FormData(this);
        formData.append("action", "cayzu_request");
        $.ajax({
            type: "POST",
            dataType: "json",
            url: '',
            data: formData,
            processData: !1,
            cache: !1,
            contentType: !1,
            success: function(response) {
                $(form).find(".loader").css("display", "none");
                if (response.type == "success") {
                    $(form).find("input[type='text'],input[type='email'],input[type='tel'],input[type='file'],textarea,select").val("");
                    $(form).find("input[type='text'],input[type='email'],input[type='tel'],input[type='file'],textarea,select").removeClass("invalid").removeClass("valid").removeClass("border_red");
                    $(form).find('input[type="checkbox"]').prop('checked', !1);
                    jQuery(form).find('#submit').after('<span class="cayzu success">Thank you for your interest. We\'ll be in touch soon.</span>')
                } else {
                    jQuery(form).find('#submit').after('<span class="cayzu error">Please try again later.</span>')
                }
                setTimeout(function() {
                    jQuery(".cayzu.success,.cayzu.error").hide()
                }, 5000)
            },
        })
    }
});
jQuery(document).on('click', '.up-scroll', function() {
    jQuery(".sidemenu-list-scroll").animate({
        scrollTop: "-=160px"
    })
})
jQuery(document).on('click', '.down-scroll', function() {
    jQuery(".sidemenu-list-scroll").animate({
        scrollTop: "+=160px"
    })
})
jQuery(window).scroll(function() {
    var indexulcheck = jQuery('.sidemenu-fx .sidemenu-list li.active a').parent().index();
    if (indexulcheck > 0) {
        var totalvaluecheck = indexulcheck * 50;
        jQuery(".sidemenu-fx .sidemenu-list").scrollTop(totalvaluecheck)
    } else {
        jQuery(".sidemenu-fx .sidemenu-list").scrollTop(0)
    }
});
jQuery(document).ready(function($) {
    if (jQuery('.sidemenu-fx .sidemenu-list').length > 0) {
        var x = jQuery('.sidemenu-fx .sidemenu-list').prop('scrollHeight');
        var scrollheight = jQuery('.sidemenu-fx .sidemenu-list').height();
        var totalHeiht = x - scrollheight;
        jQuery('.sidemenu-fx .sidemenu-list').scroll(function(event) {
            scroll = jQuery('.sidemenu-fx .sidemenu-list').scrollTop();
            if (scroll > 1) {
                jQuery('#side-menutop img').css({
                    'filter': 'grayscale(0%) brightness(100%)',
                    'cursor': 'pointer'
                });
                jQuery('#side-menutop').css({
                    'cursor': 'pointer'
                })
            } else {
                jQuery('#side-menutop img').css({
                    'filter': 'grayscale(100%) brightness(190%)',
                    'cursor': 'default'
                });
                jQuery('#side-menutop').css({
                    'cursor': 'default'
                })
            }
            if (scroll == totalHeiht) {
                jQuery('#side-menubottom img').css({
                    'filter': 'grayscale(100%) brightness(190%)',
                    'cursor': 'default'
                });
                jQuery('#side-menubottom').css({
                    'cursor': 'default'
                })
            } else {
                jQuery('#side-menubottom img').css({
                    'filter': 'grayscale(0%) brightness(100%)',
                    'cursor': 'pointer'
                });
                jQuery('#side-menubottom').css({
                    'cursor': 'pointer'
                })
            }
        })
    }
});
jQuery(document).ready(function() {
    jQuery(".customurl").click(function(event) {
        jQuery("#customlinkmodal").addClass('show');
        var href = jQuery(this).attr('href');
        var title = jQuery(this).attr('title');
        jQuery('#domainlink').attr('href', href);
        jQuery('#domainname').text(title);
        event.preventDefault()
        jQuery(".customlinkmodal").css("display", "block");
        jQuery(".hs-landing-page").addClass('stet')
    })
    jQuery(".customurlhand").click(function(event) {
        jQuery("#customlinkmodal").addClass('show');
        var href = jQuery(this).attr('href');
        var title = jQuery(this).attr('title');
        jQuery('#domainlink').attr('href', href);
        jQuery('#domainname').text(title);
        event.preventDefault()
        jQuery(".customlinkmodal").css("display", "block");
        jQuery(".hs-landing-page").addClass('stet')
        var imageUrl = '/wp-content/uploads/2023/06/Hand.png';
        var imageElement = jQuery('<img class="emoji_img">');
        imageElement.attr('src', imageUrl);
        jQuery('.emoji').append(imageElement)
    })
    jQuery(".customurlhour").click(function(event) {
        jQuery("#customlinkmodal").addClass('show');
        var href = jQuery(this).attr('href');
        var title = jQuery(this).attr('title');
        jQuery('#domainlink').attr('href', href);
        jQuery('#domainname').text(title);
        event.preventDefault()
        jQuery(".customlinkmodal").css("display", "block");
        jQuery(".hs-landing-page").addClass('stet')
        var imageUrl = '/wp-content/uploads/2023/06/hourglass.png';
        var imageElement = jQuery('<img class="emoji_img">');
        imageElement.attr('src', imageUrl);
        jQuery('.emoji').append(imageElement)
    })
    jQuery("#domainlink").click(function() {
        jQuery(".hs-landing-page").removeClass('stet');
        jQuery(".customlinkmodal").css("display", "none")
        jQuery('.emoji_img').remove()
    });
    jQuery("#customlinkmodal .close").click(function() {
        jQuery("#customlinkmodal").hide();
        jQuery(".hs-landing-page").removeClass('stet')
        jQuery('.emoji_img').remove()
    })
})
if (window.location.hostname === 'www.spaceotechnologies.com') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(initGTM, 3500)
    });
    document.addEventListener('scroll', initGTMOnEvent);
    document.addEventListener('mousemove', initGTMOnEvent);
    document.addEventListener('touchstart', initGTMOnEvent)
}

function initGTMOnEvent(event) {
    initGTM();
    event.currentTarget.removeEventListener(event.type, initGTMOnEvent)
}

function initGTM() {
    if (window.gtmDidInit) {
        return !1
    }
    console.log('GTM loaded');
    window.gtmDidInit = !0;
    const script = document.createElement('script');
    script.type = 'text/javascript';
    script.async = !0;
    script.onload = () => {
        dataLayer.push({
            event: 'gtm.js',
            'gtm.start': new Date().getTime(),
            'gtm.uniqueEventId': 0
        })
    };
    script.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-WT7NL3F';
    document.head.appendChild(script)
}
jQuery(document).ready(function() {
    jQuery('#primary-menu > ul > li.menu-item-has-children').hover(function() {
        if (jQuery(this).find('.current-menu-parent').length < 1) {
            jQuery(this).find('li.menu-item-has-children:first-child').toggleClass('hover')
        }
    }, function() {
        jQuery(this).find('li.hover').removeClass('hover');
        jQuery(this).find('li.not-hover').removeClass('not-hover')
    });
    jQuery("#primary-menu ul li.menu-item-has-children ul li.menu-item-has-children").hover(function() {
        jQuery(this).siblings().removeClass("hover").addClass('not-hover');
        jQuery(this).addClass("hover").removeClass('not-hover')
    })
});
jQuery(document).ready(function() {
    if (jQuery(window).width() < 768 && jQuery('.ac-stiky-btn').length > 0) {
        const $stickyBtn = jQuery('.ac-stiky-btn');
        const pageHeight = jQuery(document).height();
        const scrollThreshold = 0.2;
        jQuery(window).on('scroll', function() {
            const scrollTop = jQuery(window).scrollTop();
            const scrollPercentage = scrollTop / (pageHeight - jQuery(window).height());
            if (scrollPercentage >= scrollThreshold && scrollPercentage < 0.98) {
                $stickyBtn.addClass('active')
            } else {
                $stickyBtn.removeClass('active')
            }
        })
    }
});
jQuery(window).scroll(function() {
    var scroll = jQuery(window).scrollTop();
    if (scroll >= 50) {
        jQuery(".site-header").addClass("active")
    } else {
        jQuery(".site-header").removeClass("active")
    }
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
