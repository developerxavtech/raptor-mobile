<?php 
    $siteurl = "https://raptormobileapps.com/";
    $sitename = "Raptor Mobile Apps";
    $sitenumber = "866-841-5332";
    $tel = "866-841-5332";
    $siteemail = "info@raptormobileapps.com";
    $siteaddress = "";
    $fullpageurl = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $pageurl   = "https://$_SERVER[HTTP_HOST]";
    $category = str_replace("/","",$_SERVER['REQUEST_URI']);
    $base_url = "<?php echo $siteurl; ?>";
    $document_root = $_SERVER['DOCUMENT_ROOT']."/";
?>

<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="title" content="Top Mobile App Developers & Designers | <?php echo $sitename; ?>">
        <meta name="description" content="<?php echo $sitename; ?> is an award winning mobile app Development Company with professional mobile app developers to build your application.">
        <meta name="robots" content="noindex, nofollow, noarchive"/>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <link rel="stylesheet" href="https://unpkg.com/swiper@6.4.9/swiper-bundle.min.css">
        <link rel="shortcut icon" href="https://raptormobileapps.com/assets/images/favv.png" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet">
        <title>Top Mobile App Developers & Designers | <?php echo $sitename; ?></title>
        <link href="assets/css/new/style.css" rel="stylesheet">
        <link href="assets/css/new/slick.css" rel="stylesheet">
        <!-- Start VWO defer SmartCode -->
        <script type='text/javascript'>
            window._vwo_code = window._vwo_code || (function () {
                var account_id = 547218,
                    settings_tolerance = 2000,
                    library_tolerance = 2500,
                    use_existing_jquery = false,
                    is_spa = 1,
                    hide_element = 'body',
                    /* DO NOT EDIT BELOW THIS LINE */
                    f = false, d = document, code = {
                        use_existing_jquery: function () {
                            return use_existing_jquery;
                        }, library_tolerance: function () {
                            return library_tolerance;
                        }, finish: function () {
                            if (!f) {
                                f = true;
                                var a = d.getElementById('_vis_opt_path_hides');
                                if (a) a.parentNode.removeChild(a);
                            }
                        }, finished: function () {
                            return f;
                        }, load: function (a) {
                            var b = d.createElement('script');
                            b.src = a;
                            b.type = 'text/javascript';
                            b.innerText;
                            b.onerror = function () {
                                _vwo_code.finish();
                            };
                            d.getElementsByTagName('head')[0].appendChild(b);
                        }, init: function () {
                            window.settings_timer = setTimeout(function () {
                                _vwo_code.finish()
                            }, settings_tolerance);
                            var a = d.createElement('style'),
                                b = hide_element ? hide_element + '{opacity:0 !important;filter:alpha(opacity=0) !important;background:none !important;}' : '',
                                h = d.getElementsByTagName('head')[0];
                            a.setAttribute('id', '_vis_opt_path_hides');
                            a.setAttribute('type', 'text/css');
                            if (a.styleSheet) a.styleSheet.cssText = b; else a.appendChild(d.createTextNode(b));
                            h.appendChild(a);
                            this.load('https://dev.visualwebsiteoptimizer.com/j.php?a=' + account_id + '&u=' + encodeURIComponent(d.URL) + '&f=' + (+is_spa) + '&r=' + Math.random());
                            return settings_timer;
                        }
                    };
                window._vwo_settings_timer = code.init();
                return code;
            }());
        </script>
        <!-- End VWO defer SmartCode -->
        <style>
            html {
            scroll-behavior: smooth;
            }
            @font-face {
            font-family: 'Trump Gothic East';
            src: url(assets/fonts/fonts123/TrumpGothicEast.woff2) format('woff2'),
            url(assets/fonts/fonts123/TrumpGothicEast.woff) format('woff');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
            }
            @font-face {
            font-family: 'Trump Gothic East';
            src: url(assets/fonts/fonts123/TrumpGothicEast-Bold.woff2) format('woff2'),
            url(assets/fonts/fonts123/TrumpGothicEast-Bold.woff) format('woff');
            font-weight: bold;
            font-style: normal;
            font-display: swap;
            }
            .sticky_btn {
            letter-spacing: 1px;
            /* position: fixed; */
            top: 48%;
            right: -38px;
            z-index: 999999;
            background-color: #fff;
            border-radius: 3px;
            height: 35px;
            padding: 0 16px;
            color: #ee5122;
            font-size: 14px;
            display: inline-flex;
            font-family: 'Poppins', sans-serif;
            align-items: center;
            font-weight: 500;
            margin-left: 25px;
            }
            .sticky_btn:hover {
            text-decoration: none;
            color: initial;
            }
            .sticky_btn svg {
            height: 12px;
            fill: #ee5122;
            margin-right: 6px;
            }
            /* Style the buttons */
            .myDIV {
            position: fixed;
            visibility: hidden;
            opacity: 0;
            top: 0;
            right: 0;
            left: 0;
            z-index: 10;
            background-color: #111517;
            height: 100%;
            width: 100%;
            transition: opacity .3s ease, visibility .3s ease;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            -ms-flex-pack: justify;
            justify-content: space-between;
            }
            .myDIV.active {
            visibility: visible;
            opacity: 1;
            }
            .header {
            position: absolute;
            top: 0;
            z-index: 100;
            /*background: rgba(17, 21, 23, .2);*/
            height: 80px;
            /*transform: translate3d(0, 0%, 0);*/
            width: 100%;
            }
            .menus .navbar__opener {
            display: inline-block;
            width: 64px;
            height: 48px;
            position: relative;
            transform: rotate(0deg);
            cursor: pointer;
            position: absolute;
            top: -20px;
            right: 14px;
            z-index: 100;
            background: transparent;
            border: 0;
            }
            .menuss .navbar__opener {
            display: inline-block;
            width: 64px;
            height: 48px;
            position: relative;
            transform: rotate(0deg);
            cursor: pointer;
            position: absolute;
            top: 20px;
            right: 14px;
            z-index: 100;
            background: transparent;
            border: 0;
            }
            .navbar__opener span {
            display: block;
            position: absolute;
            height: 3px;
            width: 32px;
            opacity: 1;
            left: 16px;
            transform: rotate(0deg);
            transition: .25s ease-in-out, background-color .3s ease-out;
            background: #fff;
            }
            .navbar__opener span:first-child {
            top: 13px;
            }
            .navbar__opener span:nth-child(2), .navbar__opener span:nth-child(3) {
            top: 21px;
            }
            .navbar__opener span:nth-child(4) {
            top: 29px;
            }
            .navbar__opener:hover span {
            background: #ee5122 !important;
            }
            .myDIV.active .navbar--opened.navbar__opener span:first-child, .myDIV.active .navbar--opened.navbar__opener span:nth-child(4) {
            top: 21px;
            width: 0;
            left: 50%;
            }
            .myDIV.active .navbar--opened.navbar__opener span:first-child, .myDIV.active .navbar--opened.navbar__opener span:nth-child(4) {
            top: 21px;
            width: 0;
            left: 50%;
            }
            .myDIV.active .navbar--opened.navbar__opener span:nth-child(2) {
            transform: rotate(45deg);
            }
            .myDIV.active .navbar--opened.navbar__opener span:nth-child(3) {
            transform: rotate(-45deg);
            }
            .menuss .myDIV {
            padding-left: 60%;
            padding-top: 6.875rem;
            }
            .banner_section {
            display: block;
            background-color: #111517;
            background-position: 50%;
            background-size: cover;
            height: 100vh;
            }
            .hero__bg-video {
            min-width: 100%;
            height: 100%;
            position: absolute;
            left: 0;
            z-index: 0;
            overflow: hidden;
            display: none;
            visibility: hidden;
            }
            .hero__bg-video video {
            min-width: 100vw;
            min-height: 560px;
            height: 100%;
            position: absolute;
            left: 50%;
            transform: translate3d(-50%, 0, 0);
            }
            .banner_section h1 {
            font-family: 'Trump Gothic East';
            font-size: 90px;
            line-height: 100px;
            font-weight: bold;
            color: #fff;
            text-transform: uppercase;
            }
            .banner_section p {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 24px;
            line-height: 34px;
            color: #fff;
            margin-bottom: 30px;
            }
            /*testimonial slider*/
            .testimonial-wrapper {
            background: #fff;
            padding: 20px 0 0px 0;
            }
            .our-testimonial {
            color: #2a2a2a;
            z-index: 1;
            letter-spacing: 1px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            font-family:'Poppins', sans-serif;
            padding-left: 90px;
            }
            .our-testimonial div::after {
            background-color: #ee3824;
            content: "";
            height: 2px;
            position: absolute;
            top: 8px;
            left: 15px;
            width: 70px;
            }
            h2.tti-top {
            margin-bottom: 40px;
            padding-top: 20px;
            color: #2a2a2a;
            margin-top: 0;
            }
            .home-badges-slider .slick-next.slick-arrow:before, .home-test-slider .slick-next.slick-arrow:before {
            background: url(assets/images-new/arrow.svg) no-repeat!important;
            content: "";
            width: 50px;
            height: 13px;
            display: block;
            transform: rotate(
            180deg
            );
            cursor: pointer;
            outline: 0;
            }
            .home-badges-slider .slick-prev.slick-arrow:before, .home-test-slider .slick-prev.slick-arrow:before {
            background: url(assets/images-new/arrow.svg) no-repeat!important;
            content: "";
            width: 50px;
            height: 13px;
            display: block;
            cursor: pointer;
            outline: 0;
            }
            .home-test-slider .slick-prev.slick-arrow {
            position: absolute;
            right: 600px;
            bottom: -40px;
            background: 0 0;
            border: 0;
            font-size: 0;
            transition: linear .3s;
            }
            .home-test-slider .slick-next.slick-arrow {
            position: absolute;
            right: 530px;
            background: 0 0;
            border: 0;
            font-size: 0;
            transition: linear .3s;
            bottom: -40px;
            }
            .home-test-slider .tst-sec {
            position: relative;
            width: 370px;
            transition: linear .3s;
            }
            .content-test, .home-test-slider .tst-sec:before {
            z-index: 9;
            }
            .content-test {
            width: 370px;
            height: 85px;
            background: 0 0;
            position: absolute;
            bottom: 0;
            padding: 15px 15px;
            opacity: 1;
            transition: linear .3s;
            }
            .content-test h4 {
            color: #fff;
            font-size: 24px;
            font-family:'Poppins', sans-serif; font-weight:600;
            margin: 0 0 5px 0;
            }
            .content-test p {
            color: #fff;
            font-size: 16px;
            font-family: 'Poppins', sans-serif; font-weight:400;
            margin: 0;
            line-height: normal;
            }
            .content-test p span {
            color: #fff;
            font-size: 14px;
            font-family: 'Poppins', sans-serif; font-weight:600;
            margin: 0;
            line-height: normal;
            }
            .home-test-slider .play-icon {
            position: absolute;
            right: 15px;
            bottom: 15px;
            text-transform: capitalize;
            }
            .home-test-slider p.desc-txt {
            color: #666;
            font-size: 15px;
            font-family: 'Poppins', sans-serif; font-weight:400;
            margin: 10px 0;
            padding: 0 5px 0 5px;
            line-height: 22px;
            width: 370px;
            }
            button:focus {
            outline: 0px dotted;
            outline: 0px auto -webkit-focus-ring-color;
            }
            /*slider end*/
            /*second slider start*/
            .home-badges-slider .slick-next.slick-arrow,.home-badges-slider .slick-prev.slick-arrow{bottom:-30px;}
            .badges-section .item-badge {
            background: #fff;
            text-align: center;
            margin: 20px;
            padding: 40px 20px;
            box-shadow: 3px 4px 15px 0 rgb(40 37 38 / 20%);
            transition: linear .3s;
            border-radius: 15px;
            }
            .badges-section .item-badge a {
            color: #061327;
            text-decoration: none;
            outline: 0;
            }.badges-section .item-badge img {
            margin: auto;
            width: 217px;
            height: 140px;
            }
            .badges-section .item-badge .badge-content {
            height: 100px;
            margin-top: 20px;
            }
            .badges-section .item-badge .badge-content h5 {
            font-size: 16px;
            line-height: normal;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: #061327;
            }
            .badges-section .item-badge .badge-content p {
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 300;
            line-height: 22px;
            color: #061327;
            }
            .badges-section .slick-track .slick-slide:nth-of-type(even) {
            margin-top: 50px;
            }
            /*second slider end*/
            @media  screen and (min-aspect-ratio: 16/9) {
            .banner_section video {
            height: auto;
            width: 100%;
            top: 50%;
            transform: translate3d(-50%, -50%, 0);
            }
            }
            @media  screen and (min-aspect-ratio: 16/9) {
            .banner_section video {
            height: auto;
            width: 100%;
            top: 50%;
            transform: translate3d(-50%, -50%, 0);
            }
            }
            @media  screen and (min-width: 48em) {
            .hero__bg-video {
            display: block;
            visibility: visible;
            opacity: 0;
            transition: opacity 1s ease;
            }
            .hero__bg-video.playing {
            opacity: .095;
            }
            }
            @media  screen and (min-aspect-ratio: 16/9) {
            .hero__bg-video video {
            height: auto;
            width: 100%;
            top: 50%;
            transform: translate3d(-50%, -50%, 0);
            }
            }
            a.btn_new {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            letter-spacing: 2px;
            text-decoration: none;
            text-align: center;
            padding: 16px 0 15px;
            text-transform: uppercase;
            border: 2px solid transparent;
            border-radius: 2px;
            transition: background-color .3s, color .3s, border-color .3s;
            background-size: 200% 100%;
            background-position: 100%;
            width: 100%;
            color: #fff;
            }
            a.btn_new {
            font-size: 15px;
            padding: 10px 0 10px;
            background-color: #ee5122;
            display: inline-block;
            width: 250px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            }
            a.btn_new:hover {
            background-image: linear-gradient(to right, #ed3823, #ed3823 50%, #ed3823 50%);
            color: #fff;
            transition: all 0.3s cubic-bezier(0, 0, 0.23, 1);
            background-position: 0%;
            }
            .paly-btn {
            text-align: center;
            }
            .modal_div {
            cursor: pointer;
            }
            .paly-btn svg {
            width: 120px;
            height: 120px;
            }
            .paly-btn svg path {
            fill: #ee5122;
            }
            .paly-btn:hover svg path {
            fill: #ed3823;
            }
            #ClutchPopUp .video__el {
            width: 100%;
            height: 100%;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 1200px;
            margin: 1.75rem auto;
            }
            .modal-content {
            background: #000;
            }
            #ContactPopUp .modal-dialog {
            max-width: 500px;
            margin: 1.75rem auto;
            }
            #ClutchPopUp iframe {
            height: 700px;
            border: 2px solid #fff;
            }
            .foooter_banner {
            position: absolute;
            bottom: 0px;
            left: 0px;
            width: 100%;
            padding: 20px 0px;
            }
            .foooter_banner ul {
            margin: 0px;
            padding: 0px;
            list-style: none;
            }
            .foooter_banner ul.awards {
            text-align: right;
            }
            .foooter_banner ul li {
            display: inline-block;
            margin-right: 20px;
            }
            .foooter_banner ul li:first-child {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: normal;
            color: #fff;
            text-transform: capitalize;
            letter-spacing: 1px;
            }
            .swiper-container {
            height: 100vh;
            }
            .content_main h2 {
            font-family: 'Trump Gothic East';
            font-size: 100px;
            line-height: 110px;
            font-weight: bold;
            text-transform: uppercase;
            }
            .content_main p {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 22px;
            line-height: 32px;
            margin-bottom: 30px;
            }
            .case_name {
            font-family: 'Trump Gothic East';
            font-size: 30px;
            line-height: 40px;
            letter-spacing: 1px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            }
            .content_main a {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 20px;
            text-transform: uppercase;
            text-decoration: none;
            }
            .content_main svg {
            width: 30px;
            height: 30px;
            border-radius: 50px;
            padding: 5px;
            position: relative;
            top: 8px;
            margin-right: 10px;
            }
            .serivces h3 {
            font-family: 'Trump Gothic East';
            font-size: 100px;
            line-height: 110px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
            }
            h3.test_title {
            font-family: 'Trump Gothic East';
            font-size: 100px;
            line-height: 110px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
            text-align: left;
            }
            .serivces p {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 24px;
            line-height: 34px;
            font-weight: normal;
            margin-bottom: 30px;
            }
            .serivces a {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 20px;
            text-transform: uppercase;
            text-decoration: none;
            color: #000000;
            cursor: pointer;
            }
            .serivces svg {
            width: 30px;
            height: 30px;
            border-radius: 50px;
            padding: 5px;
            position: relative;
            top: 5px;
            margin-right: 10px;
            background: #000000;
            }
            .serivces svg path {
            fill: #fff;
            }
            .slide1 .content_main a, .slide1 .case_name, .slide1 .content_main h2, .slide1 .content_main p {
            color: #ff209a;
            }
            .slide1 .content_main svg {
            background: #ff209a;
            }
            .slide1 .content_main svg path {
            fill: #2b027e;
            }
            .slide2 .content_main a, .slide2 .case_name, .slide2 .content_main h2, .slide2 .content_main p {
            color: #2e3192;
            }
            .slide2 .content_main svg {
            background: #2e3192;
            }
            .slide2 .content_main svg path {
            fill: #4ce49b;
            }
            .slide3 .content_main a, .slide3 .case_name, .slide3 .content_main h2, .slide3 .content_main p {
            color: #fff;
            }
            .slide3 .content_main svg {
            background: #fff;
            }
            .slide3 .content_main svg path {
            fill: #ff9000;
            }
            .slide7 .content_main a, .slide7 .case_name, .slide7 .content_main h2, .slide7 .content_main p {
            color: #f99f00;
            }
            .slide7 .content_main svg {
            background: #f99f00;
            }
            .slide7 .content_main svg path {
            fill: #002b66;
            }
            .slide8 .content_main a, .slide8 .case_name, .slide8 .content_main h2, .slide8 .content_main p {
            color: #ffbe00;
            }
            .slide8 .content_main svg {
            background: #ffbe00;
            }
            .slide8 .content_main svg path {
            fill: #510a1c;
            }
            .slide9 .content_main a, .slide9 .case_name, .slide9 .content_main h2, .slide9 .content_main p {
            color: #47cdeb;
            }
            .slide9 .content_main svg {
            background: #47cdeb;
            }
            .slide9 .content_main svg path {
            fill: #1e212a;
            }
            .page-viewport {
            /*left: calc(50% + 4.575rem);*/
            /*top: calc(50% - 16.0125rem);*/
            width: 350px;
            height: 675px;
            visibility: visible;
            pointer-events: unset;
            background: none;
            }
            .viewport {
            position: absolute;
            left: 25px;
            top: 12px;
            right: 0px;
            bottom: 0px;
            z-index: 1;
            overflow: hidden;
            border-radius: .625rem;
            }
            .page-viewport:before {
            content: '';
            position: absolute;
            background-size: 100% 100% !important;
            left: 40px;
            top: 10px;
            width: 40rem;
            height: 40rem;
            }
            .page-viewport:before {
            background: url("assets/images-new/landing/clutch/Bg.png") no-repeat;
            }
            .slide9 .page-viewport:before {
            background: url("assets/images-new/landing/clutch/Bg.png") no-repeat;
            }
            .viewport video {
            position: absolute;
            top: 0;
            left: 180px;
            right: 0;
            bottom: 0;
            object-fit: cover;
            object-position: center;
            display: block;
            text-align: center;
            width: 300px;
            height: 653px;
            opacity: 1;
            border-radius: 20px;
            }
            .slide9 .viewport video {
            position: absolute;
            left: 50px;
            top: 120px;
            right: 0;
            bottom: 0;
            object-fit: cover;
            object-position: center;
            display: block;
            text-align: center;
            width: 630px;
            height: 375px;
            opacity: 1;
            border-radius: 0px;
            }
            .phone-mask {
            position: absolute;
            left: 180px;
            top: 0px;
            width: 350px;
            height: 675px;
            background-size: 100% 100%;
            z-index: 2;
            pointer-events: none;
            fill: #222e35;
            }
            .mac-mask {
            position: absolute;
            left: 75px;
            top: 120px;
            width: 630px;
            height: 545px;
            background-size: 100% 100%;
            z-index: 2;
            pointer-events: none;
            fill: #222e35;
            }
            .serivce_item h4 a {
            font-family: 'Trump Gothic East';
            font-size: 28px;
            line-height: 34px;
            font-weight: bold;
            text-transform: capitalize;
            color: #000;
            margin-top: 20px;
            text-decoration: none;
            display: block;
            }
            .serivce_item h4 a:hover {
            color: #d62421;
            }
            .serivce_item .item_list {
            background: #fff;
            padding: 20px 50px;
            box-shadow: 0px 7px 21px 0px rgba(8, 0, 49, 0.08);
            border-radius: 20px;
            }
            .serivce_item .item_list a {
            display: block;
            transition: 1s all;
            }
            .serivce_item .item_list:hover {
            box-shadow: 0px 7px 21px 0px rgb(8 0 49 / 45%);
            }
            .serivce_item .item_list:hover img {
            transform: scale(1.1);
            transition: 1s all;
            }
            .content_test p {
            color: #000;
            font-family: 'Trump Gothic East';
            font-size: 72px;
            line-height: 85px;
            font-weight: normal;
            margin-bottom: 30px;
            letter-spacing: 1px;
            }
            .content_test .test_name {
            color: #000;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 20px;
            line-height: 30px;
            font-weight: bold;
            margin-bottom: 30px;
            position: relative;
            }
            .content_test .test_name span {
            display: block;
            font-weight: normal;
            }
            .test_name svg {
            width: 50px;
            height: 50px;
            margin-left: 30px;
            position: absolute;
            top: 0px;
            }
            .swiper-container1 {
            width: 100%;
            height: 100%;
            }
            .swiper-container1 .swiper-slide {
            font-size: 18px;
            background: #fff;
            /* Center slide text vertically */
            display: -webkit-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            -webkit-justify-content: center;
            justify-content: center;
            -webkit-box-align: center;
            -ms-flex-align: center;
            -webkit-align-items: center;
            align-items: center;
            }
            .swiper-button-next {
            right: unset;
            left: 17%;
            top: 74%;
            outline: none;
            }
            .swiper-button-prev {
            right: unset;
            left: 15%;
            top: 74%;
            outline: none;
            }
            .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
            color: #000;
            }
            .swiper-button-next:hover:after, .swiper-button-prev:hover:after {
            color: #d62421;
            }
            .footer_add h5 {
            font-family: 'Trump Gothic East';
            font-size: 100px;
            line-height: 110px;
            font-weight: bold;
            color: #fff;
            text-transform: uppercase;
            margin-bottom: 20px;
            letter-spacing: 5px;
            text-decoration: none;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #ee5122, #d62421 50%, #fff 50%);
            background-size: 200% 100%;
            letter-spacing: 2px;
            background-position: 100%;
            }
            .footer_add h5:hover {
            transition: all 0.3s cubic-bezier(0, 0, 0.23, 1);
            background-position: 0%;
            }
            .footer_add p {
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 18px;
            line-height: 26px;
            margin-bottom: 20px;
            padding-right: 50px;
            }
            .mb-50 {
            margin-bottom: 10px;
            }
            .main_menu {
            padding: 20px 0px;
            margin: 0px;
            list-style: none;
            position: absolute;
            width: 100%;
            text-align: center;
            }
            .main_menu li {
            display: inline-block;
            }
            .main_menu li a {
            font-size: 24px;
            line-height: 1.1875rem;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            font-family: 'Trump Gothic East';
            color: #d7a150;
            text-decoration: none;
            padding: 20px 19px;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #d62421, #ee5122 50%, #fff 50%);
            background-size: 200% 100%;
            background-position: 100%;
            font-weight: bold;
            }
            .main_menu li a:hover {
            transition: all 0.3s cubic-bezier(0, 0, 0.23, 1);
            background-position: 0%;
            }
            a {
            cursor: pointer;
            text-decoration: none;
            }
            .modal-content .contact--clutch {
            border: 2px solid #fff;
            }
            .contact--clutch h3 {
            color: #fff;
            font-family: 'Trump Gothic East';
            font-size: 54px;
            line-height: 70px;
            font-weight: bold;
            margin-bottom: 10px;
            }
            .contact--clutch p {
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 20px;
            line-height: 30px;
            margin-bottom: 20px;
            }
            .contact--clutch {
            padding: 50px;
            }
            .clutch-div input {
            width: 100%;
            height: 60px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: 16px;
            margin-bottom: 20px;
            background: transparent;
            border: 0px;
            border-bottom: 1px solid #f1f2f659;
            outline: none;
            }
            .clutch-div textarea {
            width: 100%;
            height: 180px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: 16px;
            margin-bottom: 20px;
            background: transparent;
            border: 0px;
            border-bottom: 1px solid #f1f2f659;
            outline: none;
            }
            .clutch-div ::-webkit-input-placeholder { /* Edge */
            color: #fff;
            }
            .clutch-div :-ms-input-placeholder { /* Internet Explorer 10-11 */
            color: #fff;
            }
            .clutch-div ::placeholder {
            color: #fff;
            }
            .clutch-div input[type="submit"] {
            font-size: 18px;
            padding: 0px 0 0px;
            background-color: #ee5122;
            display: inline-block;
            width: 230px;
            border-bottom: 0px;
            text-transform: uppercase;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            height: 50px;
            }
            .clutch-div input[type="submit"]:hover {
            background-color: #ed3823;
            color: #fff;
            }
            .copyright {
            position: absolute;
            bottom: 0px;
            width: 100%;
            padding-top: 20px;
            padding-bottom: 20px;
            border-top: 1px solid #f1f2f659;
            }
            .copyright p {
            color: #f1f2f6;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: 16px;
            margin-bottom: 0px;
            text-transform: capitalize;
            }
            /* Change Autocomplete styles in Chrome*/
            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            textarea:-webkit-autofill,
            textarea:-webkit-autofill:hover,
            textarea:-webkit-autofill:focus,
            select:-webkit-autofill,
            select:-webkit-autofill:hover,
            select:-webkit-autofill:focus {
            border-bottom: 1px solid #f1f2f659;
            -webkit-text-fill-color: #fff;
            -webkit-box-shadow: none;
            transition: background-color 5000s ease-in-out 0s;
            }
            /* Change Autocomplete styles in Chrome*/
            .new_style input:-webkit-autofill,
            .new_style input:-webkit-autofill:hover,
            .new_style input:-webkit-autofill:focus,
            .new_style textarea:-webkit-autofill,
            .new_style textarea:-webkit-autofill:hover,
            .new_style textarea:-webkit-autofill:focus,
            .new_style select:-webkit-autofill,
            .new_style select:-webkit-autofill:hover,
            .new_style select:-webkit-autofill:focus {
            border-bottom: 1px solid #f1f2f659;
            -webkit-text-fill-color: #000;
            -webkit-box-shadow: none;
            transition: background-color 5000s ease-in-out 0s;
            }
            .new_style .clutch-div input[type="submit"] {
            color: #fff;
            }
            .swiper-slide-active .appearText {
            animation: appearText 1s cubic-bezier(0.32, 0.62, 0.43, 0.74);
            display: inline-block;
            }
            .swiper-slide-active .vaweText {
            animation: vaweText 1s cubic-bezier(0.32, 0.62, 0.43, 0.74);
            display: inline-block;
            }
            @keyframes  appearText {
            0% {
            transform: translateY(8px);
            opacity: 0;
            }
            50% {
            transform: translateY(8px);
            opacity: 0;
            }
            100% {
            transform: translateY(0px);
            opacity: 1;
            }
            }
            @keyframes  vaweText {
            0% {
            transform: translateY(8px);
            opacity: 0;
            }
            100% {
            transform: translateY(0px);
            opacity: 1;
            }
            }
            .container {
            max-width: 1400px;
            }
            .top_menu {
            margin: 0px;
            list-style: none;
            padding: 0px;
            }
            .top_menu li {
            display: block;
            }
            .top_menu li, .top_menu li a {
            display: block;
            font-family: 'Trump Gothic East';
            font-weight: bold;
            font-size: 70px;
            text-transform: uppercase;
            line-height: 1.22;
            color: #fff;
            letter-spacing: 5px;
            cursor: pointer;
            }
            .top_menu li span {
            text-decoration: none;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #ee5122, #d62421 50%, #fff 50%);
            background-size: 200% 100%;
            letter-spacing: 2px;
            background-position: 100%;
            }
            .top_menu li:hover span {
            transition: all 0.3s cubic-bezier(0, 0, 0.23, 1);
            background-position: 0%;
            }
            .top_menu li a {
            display: block;
            font-family: 'Trump Gothic East';
            font-weight: bold;
            font-size: 70px;
            text-transform: uppercase;
            line-height: 1.22;
            color: #fff;
            letter-spacing: 5px;
            text-decoration: none;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #ee5122, #d62421 50%, #fff 50%);
            background-size: 200% 100%;
            letter-spacing: 2px;
            background-position: 100%;
            }
            .top_menu li .submenu {
            list-style: none;
            padding: 0px;
            margin: 0px;
            height: 0px;
            opacity: 0;
            visibility: hidden;
            }
            .top_menu li:hover .submenu {
            display: block;
            height: auto;
            opacity: 1;
            visibility: visible;
            }
            .submenu li a {
            display: block;
            font-family: 'Trump Gothic East';
            font-weight: bold;
            font-size: 20px;
            text-transform: uppercase;
            line-height: 1.22;
            margin-left: 30px;
            color: #d7a150;
            text-decoration: none;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #ee5122, #d62421 50%, #fff 50%);
            background-size: 200% 100%;
            letter-spacing: 2px;
            background-position: 100%;
            }
            .top_menu li a:hover {
            transition: all 0.3s cubic-bezier(0, 0, 0.23, 1);
            background-position: 0%;
            }
            .mobile_class .contact_div {
            display: none;
            }
            .mobile_class .contact--clutch {
            display: block;
            }
            .close_btn {
            position: absolute;
            top: -10px;
            right: -10px;
            background: red;
            color: #fff;
            border-radius: 50px;
            font-size: 12px;
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            font-weight: bold;
            display: none;
            }
            .modal-backdrop.show {
            opacity: 1;
            }
            .modal-backdrop {
            background-color: #2b2b2b;
            }
            .link_to_project.btn--proposal {
            z-index: 9999999;
            color: #fff;
            -webkit-transform: rotate(
            90deg
            );
            -ms-transform: rotate(90deg);
            transform: rotate(
            90deg
            );
            letter-spacing: 2px;
            position: absolute;
            right: -156px;
            top: 200px;
            font-size: 30px;
            font-family: 'Trump Gothic East';
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            }
            .slide1 .link_to_project div#hulk:after, .slide1 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #ff209a 50%, #ffffff00 50%);
            }
            .slide1 .link_to_project div#hulk:before, .slide1 .link_to_project div#hulk:before {
            background-color: #ff209a;
            }
            .slide1 .link_to_project div#hulk {
            color: #ff209a;
            }
            .slide1 .link_to_project .sticky_btn {
            background-color: #ff209a;
            color: #fff;
            }
            .slide1 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .slide2 .link_to_project div#hulk:after, .slide2 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #2e3192 50%, #ffffff00 50%);
            }
            .slide2 .link_to_project div#hulk:before, .slide2 .link_to_project div#hulk:before {
            background-color: #2e3192;
            }
            .slide2 .link_to_project div#hulk {
            color: #2e3192;
            }
            .slide2 .link_to_project .sticky_btn {
            background-color: #2e3192;
            color: #fff;
            }
            .slide2 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .slide4 .link_to_project div#hulk:after, .slide5 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #000 50%, #ffffff00 50%);
            }
            .slide4 .link_to_project div#hulk:before, .slide5 .link_to_project div#hulk:before {
            background-color: #000;
            }
            .slide4 .link_to_project div#hulk, .slide5 .link_to_project div#hulk {
            color: #000;
            }
            .slide4 .link_to_project .sticky_btn, .slide5 .link_to_project .sticky_btn {
            background-color: #000;
            color: #fff;
            }
            .slide4 .link_to_project .sticky_btn svg, .slide5 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .slide6.new_style .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #000 50%, #ffffff00 50%);
            }
            .slide6.new_style .link_to_project div#hulk:before {
            background-color: #000;
            }
            .slide6.new_style .link_to_project div#hulk {
            color: #000;
            }
            .slide6.new_style .contact--clutch h3, .slide6.new_style .contact--clutch p {
            color: #000;
            }
            .slide6.new_style .clutch-div input, .slide6.new_style .clutch-div textarea {
            color: #000;
            border-bottom: 1px solid #d7d7d7;
            }
            .slide6.new_style .clutch-div input[type="submit"] {
            color: #000;
            }
            .slide6.new_style .clutch-div ::-webkit-input-placeholder { /* Edge */
            color: #333;
            }
            .slide6.new_style .clutch-div :-ms-input-placeholder { /* Internet Explorer 10-11 */
            color: #333;
            }
            .slide6.new_style .clutch-div ::placeholder {
            color: #333;
            }
            .slide6.new_style .copyright p {
            color: #333;
            }
            .slide6.new_style .footer_add {
            text-align: center;
            }
            .slide6.new_style .footer_add img {
            height: 500px;
            }
            .slide7 .link_to_project div#hulk:after, .slide7 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #f99f00 50%, #ffffff00 50%);
            }
            .slide7 .link_to_project div#hulk:before, .slide7 .link_to_project div#hulk:before {
            background-color: #f99f00;
            }
            .slide7 .link_to_project div#hulk, .slide7 .link_to_project div#hulk {
            color: #f99f00;
            }
            .slide7 .link_to_project .sticky_btn {
            background-color: #f99f00;
            color: #fff;
            }
            .slide7 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .slide8 .link_to_project div#hulk:after, .slide8 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #ffbe00 50%, #ffffff00 50%);
            }
            .slide8 .link_to_project div#hulk:before, .slide8 .link_to_project div#hulk:before {
            background-color: #ffbe00;
            }
            .slide8 .link_to_project div#hulk, .slide8 .link_to_project div#hulk {
            color: #ffbe00;
            }
            .slide8 .link_to_project .sticky_btn {
            background-color: #ffbe00;
            color: #fff;
            }
            .slide8 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .slide9 .link_to_project div#hulk:after, .slide9 .link_to_project div#hulk:after {
            background: linear-gradient(to top left, #47cdeb 50%, #ffffff00 50%);
            }
            .slide9 .link_to_project div#hulk:before, .slide9 .link_to_project div#hulk:before {
            background-color: #47cdeb;
            }
            .slide9 .link_to_project div#hulk, .slide9 .link_to_project div#hulk {
            color: #47cdeb;
            }
            .slide9 .link_to_project .sticky_btn {
            background-color: #47cdeb;
            color: #fff;
            }
            .slide9 .link_to_project .sticky_btn svg{
            fill: #fff;
            }
            .link_to_project div#hulk {
            color: #fff;
            font-size: 30px;
            font-family: 'Trump Gothic East';
            font-weight: bold;
            float: left;
            }
            .link_to_project div#hulk:before, .link_to_project div#hulk:before {
            content: '';
            position: absolute;
            left: 0;
            top: 9px;
            height: 2px;
            width: 50px;
            background-color: #fff;
            border-radius: 5px;
            transform: translateY(-11%);
            top: 50%;
            }
            .link_to_project div#hulk:after, .link_to_project div#hulk:after {
            content: '';
            position: absolute;
            left: 46px;
            top: 50%;
            height: 6px;
            width: 6px;
            background: linear-gradient(to top left, #fff 50%, #ffffff00 50%);
            transform: rotate(
            -45deg
            )translateY(-50%);
            }
            .link_to_project {
            font-family: 'Trump Gothic East';
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 0.2px;
            line-height: 20px;
            padding-left: 60px;
            position: relative;
            text-transform: uppercase;
            }
            .form_box {
            padding: 15px;
            border-radius: 15px;
            background: rgba(249, 249, 249, 0.89);
            /*width: 90%;*/
            font-family: 'Poppins', sans-serif;
            margin-left: auto;
            margin-right: 15px;
            }
            .form_box form {
            padding: 30px 15px;
            background: #f9f9f9;
            box-shadow: 10px 16px 76.5px 13.5px rgba(0, 0, 0, 0.2);
            margin: auto;
            border-radius: 15px;
            }
            .form_box .form_sec input, .form_box .form_sec textarea {
            width: 100%;
            height: 50px;
            border: 0px;
            border-bottom: 1px solid #c7c7c7;
            margin-bottom: 20px;
            background-color: transparent;
            font-size: 15px;
            padding-left: 10px;
            color: #747474;
            outline: none;
            }
            .form_box h4 {
            font-size: 32px;
            font-weight: 700;
            line-height: 40px;
            margin-top: 0px;
            margin-bottom: 20px;
            text-align: center;
            text-transform: uppercase;
            color: #1f1f26;
            font-family: 'Trump Gothic East';
            }
            .form_box .form_btn {
            text-align: center;
            }
            .form_box .form_btn input {
            border: 0 solid #ee3824;
            padding: 0 35px;
            height: 40px;
            line-height: 40px;
            font-size: 14px;
            letter-spacing: 1px;
            text-decoration: none;
            color: #fff !important;
            font-weight: 500;
            text-transform: uppercase;
            transition: linear .3s;
            background: #ee5122;
            border-radius: 3px;
            display: inline-block;
            text-align: center;
            outline: none;
            }
            @media (min-width: 1461px) and (max-width: 1700px) {
            .item_list img {
            height: 100px;
            }
            .clutch-div input {
            height: 40px;
            }
            .serivce_item h4 a {
            font-size: 22px;
            line-height: 30px;
            }
            .clutch-div textarea {
            width: 100%;
            height: 100px;
            }
            .clutch-div input[type="submit"] {
            line-height: 20px;
            }
            .footer_add h5 {
            font-family: 'Trump Gothic East';
            font-size: 60px;
            line-height: 60px;
            margin-bottom: 10px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 74%;
            left: 10%;
            }
            .content_test p {
            font-size: 50px;
            line-height: 70px;
            }
            .swiper-button-prev {
            top: 74%;
            left: 7%;
            }
            .footer_add p {
            font-size: 22px;
            line-height: 30px;
            }
            }
            @media (min-width: 1201px) and (max-width: 1460px) {
            .container {
            max-width: 1260px;
            }
            .item_list img {
            height: 90px;
            }
            .clutch-div input {
            height: 40px;
            margin-bottom: 15px;
            font-size: 16px;
            }
            .clutch-div textarea {
            height: 100px;
            margin-bottom: 15px;
            font-size: 16px;
            }
            .clutch-div input[type="submit"] {
            height: 40px;
            font-size: 20px;
            margin-bottom: 0px;
            line-height: 18px;
            }
            .footer_add h5 {
            font-size: 50px;
            line-height: 50px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 80%;
            left: 10%;
            }
            .swiper-button-prev {
            top: 80%;
            left: 7%;
            }
            .banner_section h1 {
            font-size: 70px;
            line-height: 80px;
            padding-right: 160px;
            }
            .banner_section p {
            font-size: 20px;
            line-height: 30px;
            padding-right: 160px;
            }
            .content_main h2, .serivces h3 {
            font-size: 80px;
            line-height: 90px;
            }
            h3.test_title {
            font-size: 80px;
            line-height: 90px;
            }
            .content_main p, .serivces p {
            font-size: 20px;
            line-height: 30px;
            }
            .phone-mask, .page-viewport {
            width: 300px;
            height: 553px;
            }
            .viewport video {
            width: 250px;
            height: 535px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 430px;
            height: 245px;
            top: 0px;
            left: 80px;
            }
            .slide9 .page-viewport:before {
            top: -90px;
            }
            .slide9 .viewport video {
            width: 480px;
            height: 284px;
            top: 0px;
            left: 55px
            }
            .paly-btn {
            text-align: left;
            }
            .page-viewport:before {
            width: 30rem;
            height: 30rem;
            left: 90px;
            }
            .viewport {
            top: 8px;
            }
            .serivce_item h4 a {
            font-size: 22px;
            line-height: 26px;
            margin-top: 10px;
            }
            .content_test p {
            font-size: 42px;
            line-height: 60px;
            }
            .menuss .myDIV {
            padding-left: 60%;
            padding-top: 60px;
            }
            .footer_add p {
            font-size: 16px;
            line-height: 20px;
            padding-right: 80px;
            }
            .contact--clutch h3 {
            font-size: 44px;
            line-height: 55px;
            margin-bottom: 0;
            }
            .contact--clutch p {
            font-size: 20px;
            line-height: 28px;
            margin-bottom: 10px;
            }
            .copyright p {
            font-size: 16px;
            line-height: 16px;
            }
            .copyright {
            padding-top: 15px;
            padding-bottom: 15px;
            }
            .main_menu {
            padding: 0px 0px;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 800px;
            }
            #ClutchPopUp iframe {
            height: 450px;
            }
            .mobile_class .contact--clutch {
            width: 80%;
            padding: 0px;
            }
            }
            @media (min-width: 901px) and (max-width: 1200px) {
            .container {
            max-width: 940px;
            }
            .item_list img {
            height: 90px;
            }
            .clutch-div input {
            height: 40px;
            margin-bottom: 15px;
            font-size: 14px;
            }
            .clutch-div textarea {
            height: 100px;
            margin-bottom: 15px;
            font-size: 14px;
            }
            .clutch-div input[type="submit"] {
            height: 40px;
            font-size: 16px;
            margin-bottom: 0px;
            line-height: 18px;
            }
            .footer_add h5 {
            font-size: 50px;
            line-height: 50px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 75%;
            left: 10%;
            }
            .swiper-button-prev {
            top: 75%;
            left: 7%;
            }
            .banner_section h1 {
            font-size: 80px;
            line-height: 90px;
            padding-right: 160px;
            }
            .banner_section p {
            font-size: 20px;
            line-height: 30px;
            padding-right: 160px;
            }
            .content_main h2, .serivces h3 {
            font-size: 80px;
            line-height: 90px;
            }
            h3.test_title {
            font-size: 80px;
            line-height: 90px;
            }
            .content_main p, .serivces p {
            font-size: 20px;
            line-height: 30px;
            }
            .phone-mask, .page-viewport {
            width: 300px;
            height: 553px;
            left: 95px;
            }
            .viewport video {
            width: 250px;
            height: 535px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 430px;
            height: 245px;
            top: 0px;
            left: 80px;
            }
            .slide9 .viewport video {
            width: 390px;
            height: 245px;
            top: 0px;
            left: 110px;
            }
            .paly-btn {
            text-align: left;
            }
            .page-viewport:before {
            width: 30rem;
            height: 30rem;
            left: -15px;
            }
            .viewport {
            top: 8px;
            left: -60px;
            }
            .serivce_item h4 a {
            font-size: 22px;
            line-height: 26px;
            margin-top: 10px;
            }
            .content_test p {
            font-size: 52px;
            line-height: 70px;
            }
            .contact--clutch {
            padding: 20px;
            }
            .footer_add p {
            font-size: 20px;
            line-height: 24px;
            padding-right: 40px;
            }
            .contact--clutch h3 {
            font-size: 44px;
            line-height: 55px;
            margin-bottom: 0;
            }
            .contact--clutch p {
            font-size: 20px;
            line-height: 28px;
            margin-bottom: 10px;
            }
            .copyright p {
            font-size: 16px;
            line-height: 16px;
            }
            .copyright {
            padding-top: 15px;
            padding-bottom: 15px;
            }
            .main_menu {
            padding: 0px 0px;
            }
            #ClutchPopUp iframe {
            height: 500px;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 800px;
            }
            }
            @media (min-width: 768px) and (max-width: 900px) {
            .slick-slide img { 
            height: 250px;
            }
            .container {
            max-width: 720px;
            }
            .sticky_btn {
            right: -47px;
            height: 35px;
            padding: 0px 14px;
            font-size: 14px;
            }
            .link_to_project.btn--proposal {
            right: -75px;
            }
            .item_list img {
            height: 90px;
            }
            .clutch-div input {
            height: 40px;
            margin-bottom: 15px;
            font-size: 14px;
            }
            .clutch-div textarea {
            height: 100px;
            margin-bottom: 15px;
            font-size: 14px;
            }
            .clutch-div input[type="submit"] {
            height: 40px;
            font-size: 16px;
            margin-bottom: 0px;
            line-height: 18px;
            }
            .footer_add h5 {
            font-size: 50px;
            line-height: 50px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 75%;
            left: 10%;
            }
            .swiper-button-prev {
            top: 75%;
            left: 7%;
            }
            .banner_section h1 {
            font-size: 40px;
            line-height: 60px;
            padding-right: 0px;
            }
            .banner_section p {
            font-size: 17px;
            line-height: 24px;
            padding-right: 0px;
            }
            .content_main h2, .serivces h3 {
            font-size: 40px;
            line-height: 60px;
            }
            .content_main a { 
            font-size: 16px;}
            h3.test_title {
            font-size: 60px;
            line-height: 70px;
            }
            .badges-section .slick-track .slick-slide:nth-of-type(even) {
            margin-top: 0;
            }
            .badges-section .item-badge .badge-content h5 {
            font-size: 14px; 
            }
            .badges-section .item-badge .badge-content p{ font-size: 13px;line-height:19px; }
            .content_main p, .serivces p {
            font-size: 16px;
            line-height: 26px;
            }
            .phone-mask, .page-viewport {
            width: 300px;
            height: 523px;
            left: 50px;
            }
            .viewport video {
            width: 244px;
            height: 505px;
            left: 175px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 340px;
            height: 290px;
            left: 10px;
            top: 0px;
            }
            .slide9 .viewport video {
            width: 340px;
            height: 195px;
            top: 0px;
            left: 110px;
            }
            .paly-btn {
            text-align: left;
            }
            .page-viewport:before {
            width: 30rem;
            height: 30rem;
            left: -15px;
            }
            .viewport {
            top: 8px;
            left: -100px;
            }
            .serivce_item h4 a {
            font-size: 22px;
            line-height: 26px;
            margin-top: 10px;
            }
            .content_test p {
            font-size: 52px;
            line-height: 70px;
            }
            .contact--clutch {
            padding: 20px;
            }
            .footer_add p {
            font-size: 16px;
            line-height: 22px;
            padding-right: 15px;
            }
            .contact--clutch h3 {
            font-size: 44px;
            line-height: 55px;
            margin-bottom: 0;
            }
            .contact--clutch p {
            font-size: 16px;
            line-height: 22px;
            margin-bottom: 10px;
            }
            .copyright p {
            font-size: 16px;
            line-height: 16px;
            }
            .copyright {
            padding-top: 15px;
            padding-bottom: 15px;
            }
            #ClutchPopUp iframe {
            height: 400px;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 600px;
            }
            .foooter_banner ul li {
            margin-right: 25px;
            }
            .foooter_banner ul, .foooter_banner ul.awards {
            text-align: center;
            margin-bottom: 10px;
            }
            .menuss .myDIV {
            padding-left: 20%;
            padding-top: 100px;
            }
            }
            @media (min-width: 550px) and (max-width: 767px) {
            .sticky_btn {
            top: 24px;
            right: 20px;
            height: 35px;
            padding: 0 17px;
            font-size: 14px;
            transform: initial;
            }
            .link_to_project div#hulk {
            display: none;
            }
            .link_to_project.btn--proposal {
            transform: initial !important;
            right: 15px;
            top: 25px;
            }
            .close_btn {
            display: block;
            }
            .container {
            max-width: 720px;
            }
            .item_list img {
            height: 90px;
            }
            .clutch-div input {
            height: 40px;
            margin-bottom: 15px;
            font-size: 13px;
            }
            .clutch-div textarea {
            height: 100px;
            margin-bottom: 15px;
            font-size: 13px;
            }
            .clutch-div input[type="submit"] {
            height: 40px;
            font-size: 13px;
            margin-bottom: 0px;
            line-height: 18px;
            }
            .footer_add h5 {
            font-size: 30px;
            line-height: 30px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 78%;
            left: 10%;
            }
            .swiper-button-prev {
            left: 3%;
            top: 78%;
            }
            .banner_section h1 {
            font-size: 70px;
            line-height: 75px;
            padding-right: 0px;
            text-align: center;
            }
            .banner_section p {
            font-size: 18px;
            line-height: 24px;
            padding-right: 0px;
            text-align: center;
            }
            a.btn_new {
            font-size: 15px;
            padding: 5px 0px;
            width: 240px;
            margin: auto;
            display: block;
            }
            .content_main h2, .serivces h3 {
            font-size: 45px;
            line-height: 55px;
            }
            h3.test_title {
            font-size: 45px;
            line-height: 55px;
            }
            .content_main p, .serivces p {
            font-size: 18px;
            line-height: 24px;
            margin-bottom: 10px;
            }
            .case_name {
            font-size: 23px;
            line-height: 35px;
            margin-bottom: 10px;
            }
            .phone-mask, .page-viewport {
            width: 454px;
            height: 395px;
            left: 95px;
            }
            .viewport video {
            width: 182px;
            height: 390px;
            border-radius: 20px;
            left: 280px;
            }
            .paly-btn {
            text-align: center;
            margin-top: 70px !important;
            }
            .page-viewport:before {
            width: 25rem;
            height: 25rem;
            left: 125px;
            }
            .viewport {
            top: 3px;
            left: -50px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 435px;
            height: 335px;
            left: 109px;
            top: 0px;
            margin: 0 auto;
            }
            .slide9 .viewport video {
            width: 435px;
            height: 235px;
            top: 0px;
            left: 159px;
            }
            .serivce_item h4 a {
            font-size: 26px;
            line-height: 30px;
            margin-top: 10px;
            }
            .content_test p {
            font-size: 30px;
            line-height: 40px;
            }
            .footer_add p {
            font-size: 15px;
            line-height: 20px;
            padding-right: 0px;
            }
            .contact--clutch h3 {
            font-size: 55px;
            line-height: 65px;
            margin-bottom: 0;
            }
            .contact--clutch p {
            font-size: 16px;
            line-height: 24px;
            margin-bottom: 10px;
            }
            .copyright p {
            font-size: 15px;
            line-height: 15px;
            }
            .copyright {
            padding-top: 15px;
            padding-bottom: 15px;
            }
            .content_test .test_name {
            font-size: 18px;
            line-height: 24px;
            }
            .test_name svg {
            width: 30px;
            height: 30px;
            }
            #ClutchPopUp iframe {
            height: 300px;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 300px;
            }
            .foooter_banner ul li {
            margin-right: 25px;
            }
            .foooter_banner ul, .foooter_banner ul.awards {
            text-align: center;
            margin-bottom: 10px;
            }
            .foooter_banner {
            display: none;
            }
            .paly-btn svg {
            width: 100px;
            height: 100px;
            }
            .banner_section {
            padding: 120px 0px 0px;
            }
            .content_main svg, .serivces svg {
            width: 20px;
            height: 20px;
            top: 3px;
            }
            .content_main a, .serivces a {
            font-size: 16px;
            }
            .serivce_item .item_list {
            padding: 0px 0px;
            box-shadow: unset;
            border-radius: 20px;
            }
            .item_list img {
            display: none;
            }
            .mobile_class .contact_div {
            display: block;
            background: #fff;
            width: 150px;
            margin: -70px auto;
            height: 40px;
            text-align: center;
            line-height: 40px;
            border-radius: 2px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            background-color: #ee5122;
            color: #fff;
            }
            .mobile_class .contact--clutch {
            display: none;
            }
            .contact--clutch {
            padding: 30px;
            }
            #ContactPopUp .modal-dialog {
            max-width: 420px;
            margin: 1.75rem auto;
            }
            .menus .myDIV {
            padding-left: 0%;
            padding-top: 100px;
            }
            .top_menu li a, .top_menu li, .top_menu li span {
            font-size: 30px;
            }
            .menuss .myDIV {
            padding-left: 20px;
            padding-top: 100px;
            }
            .submenu li a {
            font-size: 18px;
            }
            }
            @media (min-width: 0px) and (max-width: 549px) {
            .home-test-slider .play-icon { 
            right: 80px;
            bottom: 10px;
            }
            .home-test-slider {
            margin: 0 13px;
            }
            .tst-sec img {
            height: 315px;
            margin-left: 0!important;
            }
            .home-test-slider .slick-next.slick-arrow {
            right: 150px;
            bottom: -10px;
            }
            .badges-section .slick-track .slick-slide:nth-of-type(even) {
            margin-top: 0;
            }
            .home-test-slider .slick-prev.slick-arrow { 
            right: 220px;
            bottom: -10px;}
            .form_box h4 {
            font-size: 25px;
            margin-bottom: 10px;
            line-height: 36px;
            }
            .form_box .form_sec input, .form_box .form_sec textarea {
            height: 40px;
            margin-bottom: 10px;
            font-size: 12px;
            }
            .banner_section h1 {
            font-size: 32px;
            }
            .banner_section {
            padding: 60px 0px 0px;
            }
            .form_box {
            padding: 5px;
            margin-right: 0;
            }
            .form_box form {
            padding: 15px 15px;
            margin-right: 0;
            }
            .form_box h4 {
            font-size: 30px;
            margin-bottom: 10px;
            }
            .sticky_btn {
            top: 27px;
            right: 15px;
            height: 24px;
            padding: 0 8px;
            font-size: 10px;
            transform: initial;
            }
            .sticky_btn svg {
            height: 10px;
            margin-right: 4px;
            }
            .link_to_project div#hulk {
            display: none;
            }
            .link_to_project.btn--proposal {
            transform: initial !important;
            right: 15px;
            top: 29px;
            }
            .close_btn {
            display: block;
            }
            .container {
            max-width: 720px;
            }
            .item_list img {
            height: 90px;
            }
            .clutch-div input {
            height: 40px;
            margin-bottom: 15px;
            font-size: 13px;
            }
            .clutch-div textarea {
            height: 100px;
            margin-bottom: 15px;
            font-size: 13px;
            }
            .clutch-div input[type="submit"] {
            height: 40px;
            font-size: 13px;
            margin-bottom: 0px;
            line-height: 18px;
            }
            .footer_add h5 {
            font-size: 30px;
            line-height: 30px;
            }
            .mb-50 {
            margin-bottom: 0px;
            }
            .swiper-button-next {
            top: 78%;
            left: 10%;
            }
            .swiper-button-prev {
            left: 3%;
            top: 78%;
            }
            .banner_section h1 {
            font-size: 50px;
            line-height: 55px;
            padding-right: 0px;
            text-align: center;
            }
            .banner_section p {
            font-size: 16px;
            line-height: 22px;
            padding-right: 0px;
            text-align: center;
            }
            a.btn_new {
            font-size: 14px;
            padding: 5px 0px;
            width: 240px;
            margin: auto;
            display: block;
            }
            .content_main h2, .serivces h3 {
            font-size: 35px;
            line-height: 45px;
            }
            h3.test_title {
            font-size: 35px;
            line-height: 45px;
            }
            .content_main p, .serivces p {
            font-size: 16px;
            line-height: 22px;
            margin-bottom: 10px;
            }
            .case_name {
            font-size: 20px;
            line-height: 30px;
            margin-bottom: 10px;
            }
            .phone-mask, .page-viewport {
            width: 204px;
            height: 285px;
            left: 95px;
            }
            .viewport video {
            width: 135px;
            height: 280px;
            border-radius: 15px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 345px;
            height: 275px;
            left: 40px;
            top: 0px;
            }
            .slide9 .viewport video {
            width: 345px;
            height: 195px;
            top: 0px;
            left: 90px;
            }
            .paly-btn {
            text-align: center;
            margin-top: 70px !important;
            }
            .page-viewport:before {
            width: 18rem;
            height: 18rem;
            left: 50px;
            }
            .viewport {
            top: 3px;
            left: -50px;
            }
            .serivce_item h4 a {
            font-size: 22px;
            line-height: 26px;
            margin-top: 10px;
            }
            .content_test p {
            font-size: 30px;
            line-height: 40px;
            }
            .footer_add p {
            font-size: 13px;
            line-height: 18px;
            padding-right: 0px;
            }
            .contact--clutch h3 {
            font-size: 44px;
            line-height: 55px;
            margin-bottom: 0;
            }
            .contact--clutch p {
            font-size: 13px;
            line-height: 18px;
            margin-bottom: 10px;
            }
            .copyright p {
            font-size: 13px;
            line-height: 13px;
            }
            .copyright {
            padding-top: 15px;
            padding-bottom: 15px;
            }
            .content_test .test_name {
            font-size: 15px;
            line-height: 22px;
            }
            .test_name svg {
            width: 30px;
            height: 30px;
            }
            #ClutchPopUp iframe {
            height: 300px;
            }
            #ClutchPopUp .modal-dialog {
            max-width: 300px;
            }
            .foooter_banner ul li {
            margin-right: 25px;
            }
            .foooter_banner ul, .foooter_banner ul.awards {
            text-align: center;
            margin-bottom: 10px;
            }
            .foooter_banner {
            display: none;
            }
            .paly-btn svg {
            width: 60px;
            height: 60px;
            }
            .banner_section {
            padding: 120px 0px 0px;
            }
            .content_main svg, .serivces svg {
            width: 20px;
            height: 20px;
            top: 3px;
            }
            .content_main a, .serivces a {
            font-size: 16px;
            }
            .serivce_item .item_list {
            padding: 0px 0px;
            box-shadow: unset;
            border-radius: 20px;
            }
            .item_list img {
            display: none;
            }
            .mobile_class .contact_div {
            display: block;
            background: #fff;
            width: 150px;
            margin: -70px auto;
            height: 40px;
            text-align: center;
            line-height: 40px;
            border-radius: 2px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            background-color: #ee5122;
            color: #fff;
            }
            .mobile_class .contact--clutch {
            display: none;
            }
            .contact--clutch {
            padding: 30px;
            }
            #ContactPopUp .modal-dialog {
            max-width: 290px;
            margin: 1.75rem auto;
            }
            .menus .myDIV {
            padding-left: 0%;
            padding-top: 100px;
            }
            .top_menu li a, .top_menu li, .top_menu li span {
            font-size: 30px;
            }
            .menuss .myDIV {
            padding-left: 20px;
            padding-top: 100px;
            }
            .submenu li a {
            font-size: 18px;
            }
            .banner_section h1 {
            font-size: 33px;
            display: block !important;
            text-align: center;
            }
            }
            @media (min-width: 360px) and (max-width: 400px) {
            .form_box .form_sec input, .form_box .form_sec textarea {
            height: 40px;
            margin-bottom: 10px;
            font-size: 12px;
            }
            .banner_section {
            padding: 60px 0px 0px;
            }
            .form_box {
            padding: 5px;
            margin-right: 0;
            }
            .form_box h4 {
            font-size: 25px;
            margin-bottom: 10px;
            line-height: 36px;
            }
            .form_box form {
            padding: 15px 15px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 320px;
            height: 275px;
            left: 25px;
            top: 0px;
            }
            .slide9 .viewport video {
            width: 320px;
            height: 195px;
            top: 0px;
            left: 95px;
            }
            .phone-mask, .page-viewport {
            width: 204px;
            height: 285px;
            left: 76px;
            }
            .viewport video {
            width: 135px;
            height: 280px;
            border-radius: 15px;
            }
            .page-viewport:before {
            width: 18rem;
            height: 18rem;
            left: 30px;
            }
            .viewport {
            top: 3px;
            left: -70px;
            }
            }
            @media (min-width: 0px) and (max-width: 359px) {
            .form_box .form_sec input, .form_box .form_sec textarea {
            height: 40px;
            margin-bottom: 10px;
            font-size: 12px;
            }
            .banner_section h1 {
            font-size: 30px;
            display: block !important;
            text-align: center;
            }
            .form_box h4 {
            font-size: 25px;
            margin-bottom: 10px;
            line-height: 36px;
            }
            .banner_section {
            padding: 60px 0px 0px;
            }
            .form_box {
            padding: 5px;
            margin-right: 0;
            }
            .form_box form {
            padding: 15px 15px;
            }
            .slide9 .mac-mask, .slide9 .page-viewport {
            width: 300px;
            height: 275px;
            left: 10px;
            top: 0px;
            }
            .slide9 .viewport video {
            width: 300px;
            height: 195px;
            top: 0px;
            left: 110px;
            }
            .phone-mask, .page-viewport {
            width: 204px;
            height: 285px;
            left: 46px;
            }
            .viewport video {
            width: 135px;
            height: 280px;
            border-radius: 15px;
            }
            .page-viewport:before {
            width: 15rem;
            height: 15rem;
            left: 30px;
            }
            .viewport {
            top: 3px;
            left: -100px;
            }
            }
        </style>
    </head>
    <body>
        <section class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide slide0">
                    <section class="banner_section">
                        <section class="header" id="header12">
                            <div class="container-fluid h-100">
                                <div class="row h-100">
                                    <div class="col-6 mt-auto mb-auto">
                                        <a href="/" class="logo">
                                        <img src="https://raptormobileapps.com/assets/images/logo.png"
                                            alt="img01"
                                            class="img-fluid"/>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-9 col-xl-8 m-auto">
                                    <h1 class="vaweText">Top Mobile App Developers & Designers</h1>
                                    <p class="appearText">We have certified mobile app developers and designers that create top mobile applications and bring your Android and iOS mobile app ideas to life. Call us now and get a free estimate.</p>
                                    <a href="#" class="btn_new contact_div">
                                    Let’s Talk
                                    </a>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-4 my-auto">
                                    <div class="spacer d-block d-sm-block d-md-none" style="margin-top: 15px;"></div>
                                    <div class="form_box">
                                        <form id="contact_form" action="submit_contact_form" method="POST">
                                            <input type="hidden" name="_token" value="OC0kKwUS58Xe8UEbnOvYX85ygh9luhQXrMCaHViw">                                    
                                            <h4>Talk To Our Hand-Picked Developer</h4>
                                            <div class="form_sec">
                                                <input type="text" name="name" placeholder="Your Name" required>
                                            </div>
                                            <div class="form_sec">
                                                <input type="email" name="email" placeholder="Your Email" required>
                                            </div>
                                            <div class="form_sec">
                                                <input type="tel" class="phone-num" name="number" placeholder="469-600-0596"
                                                    required
                                                    onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57">
                                            </div>
                                            <div class="form_btn">
                                                <input type="hidden" name="recaptcha_response" id="recaptchaResponse10">
                                                <input type="hidden" name="form_path" value="lp2 app development">
                                                <input type="hidden" name="client_ip" class="client_ip" /> 
                                                <input type="submit" name="submit" value="Let's Discuss">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="foooter_banner d-none d-sm-none d-md-none d-lg-block">
                            <div class="container h-100">
                                <div class="row  h-100">
                                    <div class="col-12 col-md-12 col-lg-6 m-auto">
                                        <ul>
                                            <li>Trusted By :</li>
                                            <li>
                                                <img src="assets/images-new/landing/clutch/icon1.png"
                                                    alt="icon1"
                                                    class="img-fluid"/>
                                            </li>
                                            <li><img src="assets/images-new/landing/clutch/icon2.png"
                                                alt="icon2"
                                                class="img-fluid"/></li>
                                            <li><img src="assets/images-new/landing/clutch/icon3.png"
                                                alt="icon3"
                                                class="img-fluid"/></li>
                                            <li><img src="assets/images-new/landing/clutch/icon4.png"
                                                alt="icon4"
                                                class="img-fluid"/></li>
                                        </ul>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-6  m-auto">
                                        <ul class="awards">
                                            <li>Awards :</li>
                                            <li>
                                                <img src="assets/images-new/landing/clutch/icon_1.png"
                                                    alt="icon1"
                                                    class="img-fluid"/>
                                            </li>
                                            <li><img src="assets/images-new/landing/clutch/icon_2.png"
                                                alt="icon2"
                                                class="img-fluid"/></li>
                                            <li><img src="assets/images-new/landing/clutch/icon_3.png"
                                                alt="icon3"
                                                class="img-fluid"/></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="link_to_project btn--proposal">
                            <div id="hulk" class="contact_div">Get Proposal</div>
                            <a href="tel:8003629239" class="sticky_btn">
                                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                    <g>
                                        <g>
                                            <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                                c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                                c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                                l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                        </g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                </svg>
                                <?php echo $sitenumber; ?>
                            </a>
                        </div>
                    </section>
                </div>
                <div class="swiper-slide slide1" style="background: #2b027e;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">Button Smasher</div>
                                    <h2 class="vaweText">A Showstopper at E3 2019</h2>
                                    <p class="appearText">Before it went live, ButtonSmasher stood next to giants like EA and
                                        Epic Games, providing insights into the gaming world like never before, through smart
                                        algorithms.
                                    </p>
                                    <a href="case-studies/buttonsmasher" target="_blank">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        VIEW Case Study
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio1.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="phone-mask"
                                        src="assets/images-new/landing/clutch/iphone-img.svg"
                                        alt="iphone-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide2" style="background: #4ce49b;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">i REMEMBERED</div>
                                    <h2 class="vaweText">85% User Retention Rate</h2>
                                    <p class="appearText">A communication automation solution, I Remembered has a 52% daily user
                                        activity, with over 65% of people using the in-app messages. +47% customer lifetime
                                        value, -43% user acquisition cost.
                                    </p>
                                    <a href="case-studies/iremembered" target="_blank">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        VIEW Case Study
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio2.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="phone-mask"
                                        src="assets/images-new/landing/clutch/iphone-img.svg"
                                        alt="iphone-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide3" style="background: #ff9000;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">PICTURE PICK</div>
                                    <h2 class="vaweText">73% Weekly Active Users</h2>
                                    <p class="appearText">With over a 90% consumer satisfaction rate and 77% user-retention,
                                        Picture pick has packaged entertainment and earnings into one dynamic platform.
                                    </p>
                                    <a href="case-studies/picture-pick" target="_blank">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        VIEW Case Study
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio3.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="phone-mask"
                                        src="assets/images-new/landing/clutch/iphone-img.svg"
                                        alt="iphone-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide7" style="background: #002b66;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">PAPP</div>
                                    <h2 class="vaweText">170x increase in early adopters</h2>
                                    <p class="appearText">In its pre-launch phase, PAPP was able to generate thousands of dollars in funding, due to their high rates of early adopters and collaborators in helping build communities.</p>
                                    <a href="case-studies/papp-app-new2" target="_blank">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        VIEW Case Study
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio4.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="phone-mask"
                                        src="assets/images-new/landing/clutch/iphone-img.svg"
                                        alt="iphone-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide8" style="background: #510a1c;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">NODA</div>
                                    <h2 class="vaweText">250% increase in ROI</h2>
                                    <p class="appearText">With a 40% increase in Average Revenue per User and 200% increase in open rate, NODA is one of the hottest music streaming platforms in the market.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio5.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="phone-mask"
                                        src="assets/images-new/landing/clutch/iphone-img.svg"
                                        alt="iphone-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide9" style="background: #1e212a;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100 ">
                        <div class="row h-100">
                            <div class="col-12 col-md-6 col-lg-5 m-auto">
                                <div class="content_main">
                                    <div class="case_name">Oz Leasing</div>
                                    <h2 class="vaweText">465x Return on Investments</h2>
                                    <p class="appearText">With a 400% increase in daily unique users, OzLeasing revolutionized the automotive industry
                                        to become a multi-million dollar giant in just 2 years.
                                    </p>
                                    <a href="case-studies/Oz-Leasing" target="_blank">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        VIEW Case Study
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 m-auto offset-lg-1">
                                <div class="page-viewport">
                                    <div class="viewport" data-target="video" data-mute="false">
                                        <video id="main_video" autoplay="" loop="" muted="" playsinline="">
                                            <source src="assets/images-new/landing/clutch/vedio6.mp4"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                    <img class="mac-mask"
                                        src="assets/images-new/landing/clutch/mac.png"
                                        alt="mac-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide4">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100">
                        <div class="row h-100">
                            <div class="col-12 col-md-5 col-lg-5 m-auto">
                                <div class="serivces">
                                    <h3 class="vaweText">App Development Stack</h3>
                                    <p class="appearText">Our hand-picked mobile app experts are ready to work on the most in-demand technologies and you can choose any of them from the ones mentioned. </p>
                                    <a href="#" class="contact_div">
                                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            viewBox="0 0 493.356 493.356"
                                            style="enable-background:new 0 0 493.356 493.356;"
                                            xml:space="preserve">
                                            <path d="M490.498,239.278l-109.632-99.929c-3.046-2.474-6.376-2.95-9.993-1.427c-3.613,1.525-5.427,4.283-5.427,8.282v63.954H9.136
                                                c-2.666,0-4.856,0.855-6.567,2.568C0.859,214.438,0,216.628,0,219.292v54.816c0,2.663,0.855,4.853,2.568,6.563
                                                c1.715,1.712,3.905,2.567,6.567,2.567h356.313v63.953c0,3.812,1.817,6.57,5.428,8.278c3.62,1.529,6.95,0.951,9.996-1.708
                                                l109.632-101.077c1.903-1.902,2.852-4.182,2.852-6.849C493.356,243.367,492.401,241.181,490.498,239.278z"/>
                                        </svg>
                                        Let's Get Started
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 col-md-7 col-lg-6 m-auto offset-lg-1 serivce_item">
                                <div class="row h-md-100">
                                    <img src="assets/images-new/tech-stack.png" alt="Tech stack" class="img-fluid" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide5" style="background: #fafafa;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="swiper-container1">
                        <section class="testimonial-wrapper">
                            <div class="container h-100">
                                <div class="row align-items-center">
                                    <div class="col-11 m-auto p-0 ">
                                        <div class="our-testimonial">
                                            <div>TESTIMONIALS</div>
                                        </div>
                                        <h3 class="vaweText test_title">Our Clients Love Our Work!</h3>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-11 col-xl-121 m-auto p-0">
                                        <div class="home-test-slider">
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/L357ahSjWhc">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/10.jpg"
                                                        alt="JR-Ridge"/>
                                                    <div class="content-test">
                                                        <h4>JR Ridge</h4>
                                                        <p>Guardian Angel, <span>Co-Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“They love creating apps to help better the world, help better the
                                                    society, so they immediately had a connection with my idea."
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/j0SYqokb6MQ">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/9.jpg"
                                                        alt="Cristina Cabrera"/>
                                                    <div class="content-test">
                                                        <h4>Cristina Cabrera</h4>
                                                        <p>The Veteran App, <span>Co-Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“<?php echo $sitename; ?> has been amazing…it’s a very big project so they break it down
                                                    into chunks and just perform. I can’t recommend them enough.”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/avHAGoKOxIE">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/3.jpg"
                                                        alt="Sara Johnson"/>
                                                    <div class="content-test">
                                                        <h4>Jasica Gray</h4>
                                                        <p>Lavish Loc <span> (Co-founder)</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“Anything that I asked them to do, they went above and beyond to make
                                                    sure that it happened”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/VFn3HLQpd7I">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/1.jpg"
                                                        alt="Bob Gamon" />
                                                    <div class="content-test">
                                                        <h4>Bob Gamon</h4>
                                                        <p>TalPool Holdings, <span>Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">"They have been instrumental (in developing our application and website)
                                                    and their experience is unsurpassable"
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/zlYEkKeJouo">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/2.jpg"
                                                        alt="Sara Johnson"/>
                                                    <div class="content-test">
                                                        <h4>Sara Johnson</h4>
                                                        <p>Lead Lab Media, <span> Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“In the end, it turned out to be a beautiful site and they really
                                                    elevated the
                                                    look.” 
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp"  class="modal_div"
                                                data-src="https://www.youtube.com/embed/-OJ3gl5iVSI">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/8.jpg"
                                                        alt="Maxim Olivson" />
                                                    <div class="content-test">
                                                        <h4>Maxim Olivson</h4>
                                                        <p>Smart ID, <span>Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt"> “All the changes I wanted were analyzed, discussed and assessed which
                                                    shows how involved
                                                    the team was.”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/VLRMD0wUhLU">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/4.jpg"
                                                        alt="Michael Oz"/>
                                                    <div class="content-test">
                                                        <h4>Michael Oz</h4>
                                                        <p>Oz Leasing, <span>Owner</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“These guys are amazing...they’re very responsive…truly the best
                                                    experience I’ve had”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/ddEymr0wJ0g">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/5.jpg"
                                                        alt="Sara Johnson"/>
                                                    <div class="content-test">
                                                        <h4>Sanjana</h4>
                                                        <p>Dream Energy Solution, <span> Owner</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“The website looks great, it’s very contemporary...I’m very happy with
                                                    the way it turned out”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/TSKiIAiRZww">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/6.jpg"
                                                        alt="Sara Johnson"/>
                                                    <div class="content-test">
                                                        <h4>Jeremy Bonilla</h4>
                                                        <p>IRemembered, <span> Founder </span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“The transaction has just been so smooth…Everything that I put into
                                                    paper, they put into play”
                                                </p>
                                            </div>
                                            <div data-toggle="modal" data-target="#ClutchPopUp" class="modal_div"
                                                data-src="https://www.youtube.com/embed/MOuga51QtcY">
                                                <div class="tst-sec">
                                                    <img class="lazy" src="assets/images-new/testimonials/7.jpg"
                                                        alt="Sara Johnson"/>
                                                    <div class="content-test">
                                                        <h4>Ciaran Doherty</h4>
                                                        <p>Picture Pick, <span>Owner & Founder</span></p>
                                                        <div class="play-icon">
                                                            <svg version="1.1" class="play-icons" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                                viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                                xml:space="preserve" width="54" height="54">
                                                                <g>
                                                                    <path d="M256,0C114.833,0,0,114.844,0,256s114.833,256,256,256s256-114.844,256-256S397.167,0,256,0z M256,490.667
                                                                        C126.604,490.667,21.333,385.396,21.333,256S126.604,21.333,256,21.333S490.667,126.604,490.667,256S385.396,490.667,256,490.667
                                                                        z" fill="#fff"/>
                                                                    <path d="M357.771,247.031l-149.333-96c-3.271-2.135-7.5-2.25-10.875-0.396C194.125,152.51,192,156.094,192,160v192
                                                                        c0,3.906,2.125,7.49,5.563,9.365c1.583,0.865,3.354,1.302,5.104,1.302c2,0,4.021-0.563,5.771-1.698l149.333-96
                                                                        c3.042-1.958,4.896-5.344,4.896-8.969S360.813,248.99,357.771,247.031z M213.333,332.458V179.542L332.271,256L213.333,332.458z"
                                                                        fill="#fff"
                                                                        />
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="desc-txt">“They really had a good grasp of what needed to get done. We felt they
                                                    really cared about the end product”
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <div class="swiper-slide slide7" style=" ">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container-fluid h-100 badges-section">
                        <div class="row align-items-center ">
                            <div class="col-10 m-auto">
                                <div class="our-testimonial">
                                    <div>Awards</div>
                                </div>
                                <h3 class="vaweText test_title">Awards & Recognitions</h3>
                            </div>
                            <div class="col-12 p-0">
                                <div class="home-badges-slider">
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="Expertise 2022" class="lazy" src="assets/images-new/badges/experties2022.png" data-srcset="assets/images-new/badges/experties2022@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Best Mobile App Developers in Brooklyn</h5>
                                                    <p>Ranked as one of the Top Mobile  App Developers in Brooklyn.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="top-entertainment-developer" class="lazy"  src="assets/images-new/badges/top-entertainment-developer.png" data-srcset="assets/images-new/badges/top-entertainment-developer@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Entertainment App Developers 2021</h5>
                                                    <p>We're mentioned as the Top entertainment app developers in Entertainment and Music Industry list.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="Timmy Awards" class="lazy"  src="assets/images-new/badges/timmy-award.png" data-srcset="assets/images-new/badges/timmy-award@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Timmy Awards Finalists</h5>
                                                    <p>Selected as finalists for Best Work Culture In Tech 2021</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="Best Development Company Houston" class="lazy"  src="assets/images-new/badges/houston.png" data-srcset="assets/images-new/badges/houston@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Best Web Development Companies In Houston 2021</h5>
                                                    <p>Recognized among the Digital's top picks for best website development companies</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <!----new badge added---->
                                    <div>
                                        <div class="item-badge">
                                            <a href="#">
                                                <img alt="Excellence Award" class="lazy" data-src="assets/images-new/badges/golden.png" data-srcset="assets/images-new/badges/golden@2x.png" />
                                                <div class="badge-content">
                                                    <h5>The Excellence Award Winner 2022</h5>
                                                    <p>Recognized for excellence with the award for the category "Apps & Mobile – Sports"</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/fast_company.png" data-srcset="assets/images-new/badges/fast_company@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>World Changing Ideas Awards 2021</h5>
                                                    <p>Honoree of Fast Company’s World Changing Ideas Awards 2021</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/gold-winner.png" data-srcset="assets/images-new/badges/gold-winner@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Gold Award Winners 2020</h5>
                                                    <p>Our app received a Gold Award, in the category of games.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge" >
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/silver-winner.png" data-srcset="assets/images-new/badges/silver-winner@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Silver Award Winners 2020</h5>
                                                    <p>Our app won the Silver Award, in the entertainment category.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge" >
                                            <a href="#"><img src="https://core.sortlist.com//_/apps/core/images/badges-en/badge-stars-white-light-xl.svg" alt="stars"/></a>
                                            <div class="badge-content">
                                                <h5>Sortlist Top Rated Agency</h5>
                                                <p>Recognized and Verified by Sortlist as a Top Rated Company in the GCC</p>
                                            </div>
                                            </a>
                                        </div>
                                    </div>
                                    <!----new badge added---->
                                    <div>
                                        <div class="item-badge">
                                            <a href="#">
                                                <img alt="Excellence Award" class="lazy" data-src="assets/images-new/badges/silver.png" data-srcset="assets/images-new/badges/silverr@2x.png" />
                                                <div class="badge-content">
                                                    <h5>The Excellence Award Winner 2022</h5>
                                                    <p>Recognized for excellence with the award for the category "Video & Podcast Technology"</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/top-b2b.png" data-srcset="assets/images-new/badges/top-b2b@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top B2B Companies 2021</h5>
                                                    <p>We've been listed as the top B2B company by Clutch, a data-driven leading IT firms listing platform.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/top-developer-2021.png" data-srcset="assets/images-new/badges/top-developer-2021@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Mobile App Developers 2021</h5>
                                                    <p>We're mentioned as the top mobile app developers in the "Top Mobile App Developers" list.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/experties.png" data-srcset="assets/images-new/badges/experties@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Best Mobile App Development In Fremont</h5>
                                                    <p>Ranked as one of the top mobile app developers in Fremont based on 25
                                                        variables.
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="goodfirms" class="lazy" src="assets/images-new/badges/goodfirms.png" data-srcset="assets/images-new/badges/goodfirms@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Mobile App Development Company</h5>
                                                    <p>Achieved top position in the app development category rankings by
                                                        Goodfirms
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="clutch" class="lazy" src="assets/images-new/badges/clutch.png" data-srcset="assets/images-new/badges/clutch@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>A Growing Global Presence</h5>
                                                    <p>Recognized as one of the best companies for creating Android apps.</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="softwareworld" class="lazy" src="assets/images-new/badges/softwareworld.png" data-srcset="assets/images-new/badges/softwareworld@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Primed For the Future</h5>
                                                    <p>A mobile app development powerhouse as recognized by Softwareworld </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="adobe-solution" class="lazy" src="assets/images-new/badges/adobe-solution.png" data-srcset="assets/images-new/badges/adobe-solution@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Bronze Solution Partner</h5>
                                                    <p>Recognized as a trusted Solution Partner, by Adobe</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="app-futura" class="lazy" src="assets/images-new/badges/app-futura.png" data-srcset="assets/images-new/badges/app-futura@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Mobile App Development Companies</h5>
                                                    <p>We got listed as one of the best app developing companies in the USA. </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="Best-Digital-Agency" class="lazy" src="assets/images-new/badges/best-digital-agency.png" data-srcset="assets/images-new/badges/best-digital-agency@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Best Digital Agency 2019</h5>
                                                    <p>We’re leading the way in the digital world! Design Rush recognized us as a
                                                        top digital agency.
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="itfirms" class="lazy" src="assets/images-new/badges/itfirms.png" data-srcset="assets/images-new/badges/itfirms@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Mobile App Development Company </h5>
                                                    <p>Ranked as an app development firm of the highest order by ITFirms</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="clutch-react" class="lazy" src="assets/images-new/badges/clutch-react.png" data-srcset="assets/images-new/badges/clutch-react@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top React Native Developers Alberta 2019</h5>
                                                    <p>Clutch ranks us among the best when it comes to building react native
                                                        apps. 
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="item-badge">
                                            <a href="#" target="_blank">
                                                <img alt="clutch-react" class="lazy" src="assets/images-new/badges/top-developer.png" data-srcset="assets/images-new/badges/top-developer@2x.png 2x" />
                                                <div class="badge-content">
                                                    <h5>Top Mobile App Developers 2020</h5>
                                                    <p>Top Developers mentioned us in their top app
                                                        development companies in the USA list. 
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center copyright">
                        <p>COPYRIGHT 2024 <?php echo $sitename; ?> ALL RIGHTS RESERVED.</p>
                    </div>
                </div>
                <div class="swiper-slide slide6" style="background: #000000;">
                    <div class="link_to_project btn--proposal">
                        <div id="hulk" class="contact_div">Get Proposal</div>
                        <a href="tel:8003629239" class="sticky_btn">
                            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 513.64 513.64" style="enable-background:new 0 0 513.64 513.64;" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M499.66,376.96l-71.68-71.68c-25.6-25.6-69.12-15.359-79.36,17.92c-7.68,23.041-33.28,35.841-56.32,30.72
                                            c-51.2-12.8-120.32-79.36-133.12-133.12c-7.68-23.041,7.68-48.641,30.72-56.32c33.28-10.24,43.52-53.76,17.92-79.36l-71.68-71.68
                                            c-20.48-17.92-51.2-17.92-69.12,0l-48.64,48.64c-48.64,51.2,5.12,186.88,125.44,307.2c120.32,120.32,256,176.641,307.2,125.44
                                            l48.64-48.64C517.581,425.6,517.581,394.88,499.66,376.96z"/>
                                    </g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                                <g>
                                </g>
                            </svg>
                            <?php echo $sitenumber; ?>
                        </a>
                    </div>
                    <div class="container h-100">
                        <div class="row h-100 ">
                            <div class="col-12 col-md-6 col-lg-6 footer_add mt-auto mb-auto">
                                <div class="row">
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>DXB</h5>
                                        <p>R5 Retail Level, Cluster R, Jumeirah Lakes Towers, Dubai</p>
                                    </div>
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>DC</h5>
                                        <p>740 15th St NW 8th Floor, Washington, DC 20005</p>
                                    </div>
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>NYC</h5>
                                        <p>510 5th Ave 3rd Floor,
                                            New York, NY 10036
                                        </p>
                                    </div>
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>HOU</h5>
                                        <p>1301 Fannin St Suite # 2440, Houston, TX 77002</p>
                                    </div>
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>SF</h5>
                                        <p>44 Tehama St, San Francisco, CA 94105</p>
                                    </div>
                                    <div class="col-6 col-md-6 mb-50">
                                        <h5>KHI</h5>
                                        <p>5Fl 3, 2nd Floor, Block 3, Gulshan-E-Iqbal, Karachi</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-5 offset-xl-1 mt-auto mb-auto mobile_class">
                                <div class="contact_div">
                                    Get A Quote
                                </div>
                                <div class="contact--clutch">
                                    <h3>Hire Mobile App Developers</h3>
                                    <p>Experience quick turnaround time with our expert mobile app developers.</p>
                                    <form action="submit_quote" method="POST" class="myForm" id="quote">
                                        <input type="hidden" name="_token" value="OC0kKwUS58Xe8UEbnOvYX85ygh9luhQXrMCaHViw">                                
                                        <div class="clutch-div user-icon">
                                            <input type="text" class="contact-input data-hj-allow" placeholder="Name *" name="user_name"
                                                required>
                                        </div>
                                        <div class="clutch-div email-icon">
                                            <input type="email" class="contact-input" placeholder="Email *" name="email"
                                                required>
                                        </div>
                                        <input type="hidden" name="form_path" value="Clutch Page Contact Form">
                                        <div class="clutch-div phone-icon">
                                            <input type="tel" name="phone" placeholder="Phone Number *" required
                                                maxlength='16'
                                                onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57">
                                        </div>
                                        <input type="hidden" name="recaptcha_response" id="recaptchaResponse12">
                                        <div class="clutch-div">
                                            <textarea name="description"
                                                placeholder="Describe your needs. The more we know, the better."></textarea>
                                        </div>
                                        <div class="clutch-div ">
                                            <input type="hidden" name="client_ip" class="client_ip" /> 
                                            <input type="submit" name="" value="Submit"
                                                class="btn_submit">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center copyright">
                        <p>COPYRIGHT 2024 <?php echo $sitename; ?> ALL RIGHTS RESERVED.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Modal -->
        <div class="modal fade" id="ClutchPopUp" tabindex="-1" role="dialog" aria-labelledby="ClutchPopUpTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <iframe width="100%"
                        src="" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <div class="close_btn" data-dismiss="modal">X</div>
                </div>
            </div>
        </div>
        <!--<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="ClutchPopUpTitle"-->
        <!--     aria-hidden="true">-->
        <!--    <div class="modal-dialog modal-dialog-centered" role="document">-->
        <!--        <div class="modal-content">-->
        <!--            <iframe width="100%"-->
        <!--                    src="" frameborder="0"-->
        <!--                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"-->
        <!--                    allowfullscreen></iframe>-->
        <!--            <div class="close_btn" data-dismiss="modal">X</div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <div id="ClutchPopUp" class="modal fade" role="dialog"  aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-body">
                        <iframe src="" width="100%" height="100%" autoplay="" allowfullscreen="" data-lf-yt-playback-inspected-3p1w24dxprj4my5n="true"></iframe>
                    </div>
                </div>
                <div class="btn-close" data-dismiss="modal"><span>X</span></div>
            </div>
        </div>
        <div class="modal fade" id="ContactPopUp" tabindex="-1" role="dialog" aria-labelledby="ClutchPopUpContactPopUpTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="contact--clutch">
                        <h3>Get A Free Estimate</h3>
                        <p>Let's Start a Project Together </p>
                        <form action="submit_quote" method="POST" class="myForm">
                            <input type="hidden" name="_token" value="OC0kKwUS58Xe8UEbnOvYX85ygh9luhQXrMCaHViw">                    
                            <div class="clutch-div user-icon">
                                <input type="text" class="contact-input" placeholder="Name *" name="user_name"
                                    required>
                            </div>
                            <div class="clutch-div email-icon">
                                <input type="email" class="contact-input" placeholder="Email *" name="email"
                                    required>
                            </div>
                            <input type="hidden" name="form_path" value="Clutch Page Contact Form">
                            <div class="clutch-div phone-icon">
                                <input type="tel" name="phone" placeholder="Phone Number *" required maxlength='16'
                                    onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57">
                            </div>
                            <input type="hidden" name="recaptcha_response" id="recaptchaResponse11">
                            <div class="clutch-div">
                                <textarea name="description"
                                    placeholder="Describe your needs. The more we know, the better."></textarea>
                            </div>
                            <div class="clutch-div ">
                                <input type="hidden" name="client_ip" class="client_ip" /> 
                                <input type="submit" name="" value="Submit"
                                    class="btn_submit">
                            </div>
                        </form>
                    </div>
                    <div class="close_btn" data-dismiss="modal">X</div>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function () {
            
                $(".top_menu li").click(function () {
                    $(".top_menu li .submenu").toggleClass("active");
                });
            
                $(".navbar__opener").click(function () {
                    $(".myDIV").toggleClass("active");
                    $(".myDIV .navbar__opener").toggleClass("navbar--opened");
                });
                var swiper = new Swiper('.swiper-container', {
                    direction: 'vertical',
                    slidesPerView: 1,
                    spaceBetween: 0,
                    mousewheel: true,
                    hashNavigation: {
                        watchState: true,
                    },
                    keyboard: {
                        enabled: true,
                    },
            
                });
            
                var swiper = new Swiper('.swiper-container1', {
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });
                $('.modal_div').on('click', function (e) {
                   // alert("shazia");
                    e.preventDefault();
                    $('#ClutchPopUp').modal('show');
                    $('#ClutchPopUp iframe').attr('src', $(this).data('src'));
                     console.log($(this).data('id'),$(this).data('src'));
                });
                $('.contact_div').on('click', function (e) {
                    e.preventDefault();
                    $('#ContactPopUp').modal('show');
            
                });
            
            });
        </script>
        <script src="https://unpkg.com/swiper@6.4.9/swiper-bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="assets/js/new/slick.min.js"></script>
        <script>
            jQuery(".home-test-slider").slick({
                   slidesToShow: 3,
                   slidesToScroll: 1,
                   autoplay: !1,
                   autoplaySpeed: 3e3,
                   dots: !1,
                   infinite: false,
                   arrows: !0,
                   loop: !1,
                   responsive: [{breakpoint: 1450, settings: {slidesToShow: 3}}, {
                       breakpoint: 1200,
                       settings: {slidesToShow: 2.65}
                   }, {breakpoint: 900, settings: {slidesToShow: 2}}, {breakpoint: 480, settings: {slidesToShow: 1}}]
               }),
               
               $(".home-badges-slider").slick({
                   slidesToShow: 6,
                   slidesToScroll: 1,
                   autoplay: !0,
                   infinite: !1,
                   autoplaySpeed: 3e3,
                   dots: !1,
                   arrows: !0,
                   loop: !1,
                   responsive: [{
                       breakpoint: 1800,
                       settings: {
                           slidesToShow: 4.6
                       }
                   }, {breakpoint: 1500, settings: {slidesToShow: 4.6}}, {
                       breakpoint: 1299,
                       settings: {slidesToShow: 3.1}
                   }, {breakpoint: 900, settings: {slidesToShow: 2.7}}, {breakpoint: 480, settings: {slidesToShow: 1}}]
               }), 
               
               $.getJSON("https://api.ipify.org?format=json", function(data) {
                    
                   // Setting hidden field with value
                   $(".client_ip").val(data.ip);
               })
               
               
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

               
        </script>
    </body>
</html>