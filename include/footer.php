<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                <p class="footer-head">Contact Us</p>
                <ul>
                    <li>
                        <a href="<?php echo PHONE_HREF; ?>"><i class="fas fa-phone"></i> <?php echo PHONE; ?></a>
                    </li>
                    <li>
                        <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a>
                    </li>
                    <li>
                        <a href="https://www.google.com/search?q=raptor+mobile+apps&rlz=1C1CHBD_enPK1071PK1071&oq=raptor+mobile+apps&gs_lcrp=EgZjaHJvbWUqBwgAEAAYgAQyBwgAEAAYgAQyBwgBEAAYgAQyBwgCEAAYgAQyBwgDEAAYgAQyBwgEEAAYgAQyBggFEEUYPDIGCAYQRRg8MgYIBxBFGDzSAQgyMjA2ajBqNKgCALACAA&sourceid=chrome&ie=UTF-8" target="_blank"> <?php echo ADDRESS; ?> </a>
                    </li>
                    <li>
                        <a href="javascript:;"><?php echo ADDRESS_2; ?></a>
                    </li>
                </ul>
                <ul class="list-inline d-flex social-icons blue justify-content-center justify-content-sm-start">
                    <li class="pl-0">
                        <a href="https://www.facebook.com/raptormobileappss/" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/raptormobileapps/" target="_blank">
                        <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/company/raptor-mobile-apps/about/?viewAsMember=true" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@RaptorMobileApps" target="_blank">
                        <i class="fab fa-youtube"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                <div class="d-flex flex-column justify-content-between h-100">
                    <p class="footer-head">Subscribe to Our Newsletter</p>
                    <p>Get all the latest updates and stay up-to-date about the emerging app trends.</p>
                    <form action="">
                        <input type="text" class="form-control" placeholder="Email Address">
                        <div class="input-group-append">
                            <a href="/contact" class="btn btn-gr w-100 mt-3" type="button">Subscribe Now</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                <div class="d-flex flex-column justify-content-between h-100">
                    <p class="footer-head">Get Your Project’s Cost Estimated</p>
                    <p>Want to know the price tag on your project? Utilizing our project cost estimator, you may obtain an estimate. Get the cost information and determine whether moving forward is within your budget.</p>
                    <a href="/contact" class="btn btn-gr w-100" type="button">Get an Estimate</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<div id="footer-bottom">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-12 col-sm">
                <p>© <?php echo date('Y'); ?> <?php echo WEBSITE_NAME; ?> All rights reserved.</p>
            </div>
            <div class="col-12 col-sm text-right">
                <p>
                    <a href="/privacy-policy">Privacy Policy</a> |
                    <a href="/terms-and-conditions">Terms & Conditions</a>
                </p>
            </div>
        </div>
    </div>
</div>
<div class="back-to-top">
    <a href="javascript:void(0)">
    <i class="fa fa-angle-double-up"></i>
    </a>
</div>
<!--start Modal html -->
<div class="popup-modals">
    <div class="modal" id="modalform" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="common-heading">
                        <p class="mt0 mb0 footer-head">Get Started  Now</p>
                    </div>
                    <button type="button" class="closes" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-block fdgn2 mt10 mb10">
                        <form action="https://raptormobileapps.com/order/leadform_singup" method="post" name="feedback-form">
                            <div class="fieldsets row">
                                <div class="col-md-6"><input type="text" placeholder="Full Name" name="customer_name"></div>
                                <div class="col-md-6"><input type="email" placeholder="Email Address" name="customer_email">
                                </div>
                            </div>
                            <div class="fieldsets row">
                                <div class="col-md-6"><input type="number" placeholder="Contact Number" name="customer_phone">
                                </div>
                                <div class="col-md-12"><textarea placeholder="Message" name="msg"></textarea></div>
                            </div>
                            <div class="fieldsets mt20 pb20">
                                <button type="submit" name="send_data" class="lnk btn-main bg-btn btn-gr"
                                    data-bs-dismiss="modal">Submit <i class="fas fa-chevron-right fa-icon"></i><span
                                    class="circle"></span></button>
                                <input type="hidden" name="lead_amount" value="" class="lead_amount">
                                <input type="hidden" name="lead_package" value="" class="lead_package">
                                <input type="hidden" name="fullpageurl" value="https://raptormobileapps.com/">
                                <input type="hidden" name="pageurl" value="https://raptormobileapps.com/">
                                <input type="hidden" name="customer_ip" value="">
                                <input type="text" style="display:none;" name="lead_check">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end Modal html  -->
<?php include __DIR__ . '/project-popup.php'; ?>
<?php include __DIR__ . '/sticky-card.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.15.0/gsap.min.js"></script>

<script src="/assets/js/jquery-3.3.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.15.0/gsap.min.js"></script>

<script async src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="/assets/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="/assets/js/owl.carousel.min.js"></script>
<script src="/assets/js/particles.js"></script>
<script src="/assets/js/side-menu.js"></script>
<script src="/assets/js/parallax-scroll.js"></script>
<script src="/assets/js/circle-progress.min.js"></script>
<script src="/assets/js/custom-js.js"></script>
<script src="/chat.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo GOOGLE_RECAPTCHA_SITE_KEY; ?>"></script>
<script src="/assets/js/form_submission.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
(function () {
  var BASE = 'https://koderspedia.com/wp-content/uploads/';

  // c = category, s = tech label, i = image path
  var projects = [
    { t: 'Your Nyc Experience', c: 'webflow',     s: 'Webflow',                         i: '2025/10/14-1.png' },
    { t: 'Wedstimate',          c: 'mobile-apps', s: 'React Native, React',             i: '2025/10/21.png' },
    { t: 'Vote America',        c: 'mobile-apps', s: 'React, React Native',             i: '2025/10/4.png' },
    { t: 'V-Stream',            c: 'websites',    s: 'WordPress',                       i: '2025/10/12.png' },
    { t: 'Uncle Buck’s',        c: 'websites',    s: 'WordPress',                       i: '2025/10/8.png' },
    { t: 'Trinity Concierge',   c: 'websites',    s: 'WordPress',                       i: '2025/10/18656.png' },
    { t: 'Tax Relief Specialists', c: 'websites', s: 'WordPress',                       i: '2025/10/51.png' },
    { t: 'Sofi',                c: 'shopify',     s: 'Shopify',                         i: '2025/10/1930.png' },
    { t: 'Raw Omakase',         c: 'websites',    s: 'WordPress',                       i: '2025/10/31.png' },
    { t: 'Queen of Diamond',    c: 'mobile-apps', s: 'Gaming APP, Website',             i: '2025/10/5.png' },
    { t: 'Prefabricated Steel Building Contractor', c: 'websites', s: 'WordPress',      i: '2025/10/16133.png' },
    { t: 'Poke In The I',       c: 'mobile-apps', s: 'Gaming APP',                      i: '2025/10/6.png' },
    { t: 'Organic Produce Finder', c: 'mobile-apps', s: 'React Native',                 i: '2025/10/18661.png' },
    { t: 'Mover Of Mountains',  c: 'webflow',     s: 'Webflow',                         i: '2025/10/3.png' },
    { t: 'Mind Nourishment',    c: 'mobile-apps', s: 'Mobile App, React Native',        i: '2025/10/11.png' },
    { t: 'Lucid Aromas',        c: 'websites',    s: 'WordPress',                       i: '2025/10/18649.png' },
    { t: 'Little Kiwis',        c: 'websites',    s: 'WordPress',                       i: '2025/10/13.png' },
    { t: 'Lavish Elegance Design', c: 'shopify',  s: 'Shopify',                         i: '2025/10/1.png' },
    { t: 'J&T Supreme Clean',   c: 'websites',    s: 'WordPress',                       i: '2025/10/121.png' },
    { t: 'Intouch Medical Consult LLC', c: 'websites', s: 'WordPress',                  i: '2025/10/18648.png' },
    { t: 'I Serve LA',          c: 'websites',    s: 'WordPress',                       i: '2025/10/14.png' },
    { t: 'Honey Nail & Spa',    c: 'websites',    s: 'Wix',                             i: '2025/10/7.png' },
    { t: 'G-Brothers',          c: 'websites',    s: 'WordPress',                       i: '2025/10/2.png' },
    { t: 'ERP Solutions',       c: 'websites',    s: 'WordPress',                       i: '2025/10/10.png' },
    { t: 'Doslogistics',        c: 'webflow',     s: 'Webflow',                         i: '2025/10/8434.png' },
    { t: 'Dolphin Hearts',      c: 'mobile-apps', s: 'React Native',                    i: '2025/10/1921.png' },
    { t: 'Destinations To Explore', c: 'websites', s: 'WordPress',                      i: '2025/10/16136.png' },
    { t: 'Dermillusion The Beauty Co', c: 'shopify', s: 'Shopify',                      i: '2025/10/18646.png' },
    { t: 'Cruisimity',          c: 'mobile-apps', s: 'React Native',                    i: '2025/10/1922-1.png' },
    { t: 'Clean N Sober',       c: 'websites',    s: 'WordPress',                       i: '2025/10/4-2.png' },
    { t: 'Calm Now',            c: 'mobile-apps', s: 'Mobile APP, React Native, React', i: '2025/10/3-1.png' },
    { t: 'Angie Curvaceous Boutiq', c: 'shopify', s: 'Shopify',                         i: '2025/10/2-2.png' },
    { t: 'Angelina Quince Couture', c: 'websites', s: 'WordPress',                      i: '2025/10/6-2.png' },
    { t: 'Ali Luxury Transportation', c: 'websites', s: 'WordPress',                    i: '2025/09/9.png' }
  ];

  var wrapper = document.getElementById('owWrapper');
  if (!wrapper) return; // ye section har page pe nahi hai

  function render(cat) {
    var list = cat === 'all' ? projects : projects.filter(function (p) { return p.c === cat; });
    wrapper.innerHTML = list.map(function (p) {
      return '<div class="swiper-slide">' +
               '<img src="' + BASE + p.i + '" alt="' + p.t + '" loading="lazy">' +
               '<div class="ow-overlay"><h3>' + p.t + '</h3><p>' + p.s + '</p></div>' +
             '</div>';
    }).join('');
  }

  render('all');

  var swiper = new Swiper('#owSwiper', {
    slidesPerView: 1.1,
    spaceBetween: 24,
    grabCursor: true,
    watchOverflow: true,
    navigation: {
      nextEl: '#owSwiper .swiper-button-next',
      prevEl: '#owSwiper .swiper-button-prev'
    },
    scrollbar: {
      el: '#owScrollbar',
      draggable: true,
      hide: false
    },
    breakpoints: {
      640:  { slidesPerView: 2.1 },
      992:  { slidesPerView: 3.1 },
      1400: { slidesPerView: 3.4 }
    }
  });

  // Tabs
  var tabs = document.querySelectorAll('#owTabs a');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function (e) {
      e.preventDefault();
      tabs.forEach(function (t) { t.classList.remove('active'); });
      tab.classList.add('active');

      wrapper.style.opacity = 0;
      setTimeout(function () {
        render(tab.dataset.cat);
        swiper.update();
        swiper.slideTo(0, 0);
        wrapper.style.opacity = 1;
      }, 200);
    });
  });

  wrapper.style.transition = 'opacity .25s';
})();
</script>


<script>
(function () {
  var stats = document.querySelectorAll('#dsbStats .dsb-stat');
  stats.forEach(function (el) {
    var activate = function () {
      stats.forEach(function (s) { s.classList.remove('active'); });
      el.classList.add('active');
    };
    el.addEventListener('mouseenter', activate);
    el.addEventListener('click', activate);
  });
})();
</script>
<script>
    AOS.init();
    
    function scrollDown() {
        var vheight = $(window).height();
        $('html, body').animate({
            scrollTop: (Math.floor($(window).scrollTop() / vheight)+1) * vheight - 90
        }, 1000);  
    };
    
    $(document).ready(function(){
    
    $(".case-study nav").removeClass("navbar-dark");
    $(".case-study nav").addClass("navbar-light");
    
    $(window).bind("scroll", function () {
        if ($(this).scrollTop() > 100) {
            $(".back-to-top").fadeIn(400);
        } else {
            $('.back-to-top').fadeOut(400);
        }     
    });
    $('.back-to-top').click(function(){
        $('html, body').animate({scrollTop: '0px'}, 1000);
    }); 
    
    jQuery(window).on('scroll', function() {
    
        if($(window).scrollTop() > 100) {
                $('.scroll-wrap .scroll').removeClass('bounce');
                $('.scroll-wrap').addClass('go');
        }   
        
        if($(window).scrollTop() > 10) {
            // $("nav").addClass("active-bg");
            // $("sidebar").addClass("active-bg");
            // $(".case-study nav").addClass("navbar-dark");
            // $(".case-study nav").removeClass("navbar-light");
            
        } else {
            //remove the background property so it comes transparent again (defined in your css)
            // $("nav").removeClass("active-bg");
            // $(".case-study nav").removeClass("navbar-dark");
            // $(".case-study nav").addClass("navbar-light");
            // $(".dark-logo").hide();
            // $(".light-logo").show();
        }
        
    });
    
    
    $('#logos').owlCarousel({
        loop:true,
        margin:10,
        nav:true,
        dots:false,
        loop:true,
        autoplay:true,
        autoplayTimeout:1000,
        navText:['<i class="fa fa-chevron-left" aria-hidden="true"></i>', '<i class="fa fa-chevron-right" aria-hidden="true"></i>'],
        responsive:{
            0:{
                items:1
            },
            575:{
                items:2
            },
            768:{
                items:3
            },
            1000:{
                items:4
            }
        }
    });
    
    $(".solutions-slider").owlCarousel({
        margin: 0,
        autoHeight:false,
        items: 1,
        nav: true,
        navText:['<i class="fa fa-chevron-left" aria-hidden="true"></i>', '<i class="fa fa-chevron-right" aria-hidden="true"></i>'],
        dots: false,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:0,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:5000,
        autoplayHoverPause:true
    
    });
    
    $(".owl-slider-2").owlCarousel({
        margin: 0,
        autoHeight:false,
        items: 1,
        nav: true,
        navText:['<i class="fa fa-chevron-left" aria-hidden="true"></i>', '<i class="fa fa-chevron-right" aria-hidden="true"></i>'],
        dots: false,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:0,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:5000,
        autoplayHoverPause:true
    
    });
    
    
       $(".owl-slider-case-studies").owlCarousel({
        margin: 0,
        autoHeight:false,
        items: 1,
        nav: true,
        navText:['<i class="fa fa-chevron-left" aria-hidden="true"></i>', '<i class="fa fa-chevron-right" aria-hidden="true"></i>'],
        dots: false,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:0,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:5000,
        autoplayHoverPause:true
    
    });
    
    
    
    $(".owl-slider-4").owlCarousel({
        margin: 30,
        items: 1,
        nav: true,
        dots: false,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:30,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:5000,
    });
    
    
    $(".testimonial").owlCarousel({
        margin: 30,
        items: 1,
        responsive:{
            0:{
                margin: -30
            },
            768:{
                margin: 30
            }
        },
        nav: false,
        dots: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:30,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:1000,
    });
    
    $(".testimonials-slider").owlCarousel({
        margin: 0,
        autoHeight:false,
        items: 1,
        nav: false,
        dots: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        stagePadding:0,
        smartSpeed:450,
        touchDrag: false,
        mouseDrag: false,
        autoWidth:false,
        center: true,
        loop: true,
        autoplay:true,
        autoplayTimeout:5000,
        autoplayHoverPause:true
    
    });
    
    $(".scroll-wrap").click(function() {
        $('.scroll-wrap .scroll').removeClass('bounce');
        $(this).addClass('go');
    });
    
    });
    
    
    $('#sidebar .dropdown-menu a.dropdown-toggle').on('click', function(e) {
    if (!$(this).next().hasClass('show')) {
        $(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
    }
    var $subMenu = $(this).next(".dropdown-menu");
    $subMenu.toggleClass('show');
    
    
    $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
        $('.dropdown-submenu .show').removeClass("show");
    });
    
    
    return false;
    });
    
    
    
</script>

<script>
(function () {
  var tabs = document.querySelectorAll('#techTabs li');
  var panels = document.querySelectorAll('.tech-panel');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (t) { t.classList.remove('active'); });
      panels.forEach(function (p) { p.classList.remove('active'); });
      tab.classList.add('active');
      document.getElementById('tp-' + tab.dataset.tab).classList.add('active');
    });
  });
})();
</script>
<script>
    (function () {
  if (!document.getElementById('tmModal')) return; // testimonials sirf kuch pages pe hain

  new Swiper('#tmSwiper', {
    loop: true,
    grabCursor: true,
    slidesPerView: 1.2,
    spaceBetween: 20,
    navigation: { nextEl: '#tmNext', prevEl: '#tmPrev' },
    breakpoints: {
      576:  { slidesPerView: 2, spaceBetween: 24 },
      992:  { slidesPerView: 3, spaceBetween: 40 },
      1200: { slidesPerView: 4, spaceBetween: 76 }
    }
  });

  // Video modal
  var modal = document.getElementById('tmModal');
  var frame = document.getElementById('tmFrame');

  function openModal(url) {
    frame.src = url + (url.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1&rel=0';
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    modal.classList.remove('open');
    frame.src = '';
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.tm-card').forEach(function (card) {
    card.addEventListener('click', function (e) {
      e.preventDefault();
      openModal(card.dataset.video);
    });
  });

  document.getElementById('tmClose').addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
})();
</script>

<script>
(function () {
  var tabs = document.querySelectorAll('#indTabs li');
  var panels = document.querySelectorAll('.ind-panel');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (t) { t.classList.remove('active'); });
      panels.forEach(function (p) { p.classList.remove('active'); });
      tab.classList.add('active');
      document.getElementById('ip-' + tab.dataset.tab).classList.add('active');
    });
  });
})();
</script>
<script>
new Swiper('#exSwiper', {
  loop: true,
  loopAdditionalSlides: 3,
  grabCursor: true,
  slidesPerView: 1.1,
  spaceBetween: 0,
  speed: 1000,
  autoplay: { delay: 2500, disableOnInteraction: false, pauseOnMouseEnter: true },
  breakpoints: {
    576:  { slidesPerView: 2 },
    992:  { slidesPerView: 3 },
    1200: { slidesPerView: 4 }
  }
});
</script>

<script>
(function () {
  var items = document.querySelectorAll('#wcAcc .wc-item');

  function open(item) {
    var body = item.querySelector('.wc-body');
    item.classList.add('active');
    body.style.height = body.scrollHeight + 'px';
  }
  function close(item) {
    var body = item.querySelector('.wc-body');
    item.classList.remove('active');
    body.style.height = 0;
  }

  // default open item
  items.forEach(function (item) {
    if (item.classList.contains('active')) open(item);
  });

  items.forEach(function (item) {
    item.querySelector('.wc-head').addEventListener('click', function () {
      var isOpen = item.classList.contains('active');
      items.forEach(close);
      if (!isOpen) open(item);
    });
  });

  // keep open panel height correct on resize
  window.addEventListener('resize', function () {
    items.forEach(function (item) {
      if (item.classList.contains('active')) {
        var body = item.querySelector('.wc-body');
        body.style.height = body.scrollHeight + 'px';
      }
    });
  });
})();
</script>
</body>
<script src="https://cdn.userway.org/widget.js" data-account="Z2LkIjimQi"></script>
</html>


