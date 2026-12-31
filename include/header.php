<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <meta charset="utf-8">
        
<?php
include 'meta.php';

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/');
if ($currentPath === '') {
    $currentPath = "/";
}

$title = $meta[$currentPath]['title'] ?? WEBSITE_NAME;
$description = $meta[$currentPath]['description'] ?? "Leading mobile app development company.";

// Canonical: pages may set $canonical before including this file; otherwise use the clean URL (no query string).
if (empty($canonical)) {
    $canonicalPath = preg_replace('#/index$#', '', preg_replace('#\.php$#', '', $currentPath));
    $canonical = 'https://raptormobileapps.com' . ($canonicalPath === '' ? '/' : $canonicalPath);
}

?>

<title><?php echo htmlspecialchars($title); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($description); ?>">
<?php if (!empty($canonical)) { ?><link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>"><?php } ?>

   
        <meta name="author" content="<?php echo WEBSITE_NAME; ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="generator" content="<?php echo WEBSITE_NAME; ?>">
        <link rel="shortcut icon" type="image/x-icon" href="/assets/images/favv.png">
        <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap">
        <link href="/assets/fonts/gotham.css" rel="stylesheet">
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="/assets/css/owl.theme.default.min.css">
        <link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="/assets/css/side-menu.css">
        <link rel="stylesheet" href="/assets/css/animate.min.css">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="/assets/css/hover.css">
        <link rel="stylesheet" href="/assets/css/style.css?ver=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
        <link rel="stylesheet" href="/assets/css/responsive.css?ver=<?php echo filemtime(__DIR__ . '/../assets/css/responsive.css'); ?>">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
        <meta name="google-site-verification" content="tOCP3nEhLtOWMeVUo_nwPAxRq8YlUnmy_iLFnYJrIEo" />
        <!-- Google tag (gtag.js) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">


               
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-98G80JPMYB"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            
            gtag('config', 'G-98G80JPMYB');
        </script>

        <!-- Meta Pixel Code -->
        <script>
           (function(f,b,e,v,n,t,s){
    if(f.fbq) return;
    n = f.fbq = function(){
        n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
    };
    if(!f._fbq) f._fbq = n;
    n.push = n;
    n.loaded = !0;
    n.version = '2.0';
    n.queue = [];
    t = b.createElement(e);
    t.async = !0;
    t.src = v;
    s = b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t, s);
})(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '2778451422324360');
fbq('track', 'PageView');

        </script>
        <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=2778451422324360&ev=PageView&noscript=1"
            /></noscript>
            <script>
(function () {
    function showPane(pane, on) {
        pane.classList.toggle('active', on);
        pane.classList.toggle('show', on);
        pane.style.display = on ? 'block' : 'none';
    }

    function activateTab(trigger) {
        var sel = trigger.getAttribute('data-bs-target') || trigger.getAttribute('href');
        if (!sel || sel === '#') return;

        var target = document.querySelector(sel);
        var nav = trigger.closest('.nav');
        if (!target || !nav) return;

        var content = target.closest('.tab-content');
        if (!content) return;

        nav.querySelectorAll('[data-bs-toggle="pill"], [data-bs-toggle="tab"]').forEach(function (btn) {
            btn.classList.remove('active');
            btn.setAttribute('aria-selected', 'false');
        });
        trigger.classList.add('active');
        trigger.setAttribute('aria-selected', 'true');

        content.querySelectorAll(':scope > .tab-pane').forEach(function (pane) {
            showPane(pane, false);
        });
        showPane(target, true);
    }

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-bs-toggle="pill"], [data-bs-toggle="tab"]');
        if (!trigger) return;
        e.preventDefault();
        e.stopImmediatePropagation(); // Bootstrap ka handler dobara na chale
        activateTab(trigger);
    }, true);

    console.log('[tabs] ready, triggers:',
        document.querySelectorAll('[data-bs-toggle="pill"]').length);
})();
</script>
        <!-- End Meta Pixel Code -->
    </head>
    <body<?php echo !empty($body_class) ? ' class="' . htmlspecialchars($body_class) . '"' : ''; ?>>
        <div id="overlay"></div>
        <header class>
        <div class="header-wrap">
            <nav class="navbar fixed-top navbar-expand-xl navbar-dark">
                <div class="container">
                    <a class="navbar-brand" href="/">
                    <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class="img-fluid" src="/assets/images/logo.png">
                    <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class=" d-none img-fluid" src="/assets/images/logo-b.png">
                    </a>
                    <button id="sidebarCollapse" class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="d-xl-block d-md-none d-sm-none d-none navbar-collapse m-auto collapse" id="navbarText" style>
                        <ul class="navbar-nav m-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="javascript:;" id="navbarDropdown1" role="button" aria-haspopup="true" aria-expanded="false">Services</a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown1">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-3 py-4 menu-left d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Services</h3>
                                                <p>Leading to the next-gen digital solutions that help businesses to fulfill their needs in the digital era.</p>
                                            </div>
                                            <div class="col-md-6 py-5">
                                                <div class="row no-gutters">
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/mobile-app-development-company">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/app-development.svg">
                                                        <span>Mobile App Development<small>Custom iOS and Android Apps.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/android-app-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/app-development.svg">
                                                        <span>Android App Development<small>Native Apps for Android Devices.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/application-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/app-development.svg">
                                                        <span>Application Development<small>Custom Mobile App Development Services.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/ecommerce-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/ecommerce.svg">
                                                        <span>E-commerce Development<small>Top-Of-The-Line Ecommerce Solutions.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/game-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/video-game.svg">
                                                        <span>Game Development<small>Best Game App Developers.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/web-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/web-programming.svg">
                                                        <span>Web Development<small>Ecommerce Web Development Company.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/web-design">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/web-programming.svg">
                                                        <span>Web Design<small>Web Design And Development</small></span>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/ai-development-services">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/data.svg">
                                                        <span>AI Development Services<small>AI Agents, Chatbots and Automation.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/mvp-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/mvp.svg">
                                                        <span>MVP Development<small>MVP Product Development.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/digital-marketing">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/digital-marketing.svg">
                                                        <span>Digital Marketing<small>Digital Marketing Agency USA.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/strategic-design-consultancy">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/creative.svg">
                                                        <span>Strategic Design Consultancy<small>Strategic Development Consultancy.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/services/startups">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/rocket.svg">
                                                        <span>Startups<small>Taking Startups To New Heights.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/flutter-app-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/app-development.svg">
                                                        <span>Flutter App Development<small>iOS and Android From One Codebase.</small></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-4 menu-right d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">How we Work?</h3>
                                                <ul class="ql">
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/discovery.svg">
                                                            <span>Discovery <small>Explore a wide-range of projects</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/computer.svg">
                                                            <span>Design <small>Compelling and Eye-Catching Designs.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/data.svg">
                                                            <span>Development <small>Agile Working Methodologies.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/code-2.svg">
                                                            <span>Testing<small>Rigorous Testing & QA</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/deployment.svg">
                                                            <span>Deployment<small>Seamless Launch of Product.</small></span>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="javascript:;" id="navbarDropdown2" role="button" aria-haspopup="true" aria-expanded="false">Solutions</a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-3 py-4 menu-left d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Solutions</h3>
                                                <p>Custom-Built Pioneer Digital Solutions That Aim to Acquire Customers’ Loyalty and Trust.</p>
                                            </div>
                                            <div class="col-md-6 py-5">
                                                <div class="row no-gutters">
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/solutions/ecommerce-solution">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/ecommerce.svg">
                                                        <span>E-Commerce Solution<small>Ecommerce Solutions for Small Business.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/booking-app">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/taxi.svg">
                                                        <span>Booking App<small>Booking App Development Solutions.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/on-demand-delivery">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/delivery-truck.svg">
                                                        <span>On Demand Delivery<small>On Demand Delivery App.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/restaurant-management">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/tray.svg">
                                                        <span>Restaurant Management<small>Cloud Based Restaurant Management Software.</small></span>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/solutions/real-estate">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/town.svg">
                                                        <span>Real Estate<small>Commercial Real Estate App.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/social-platform">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/bullhorn.svg">
                                                        <span>Social Platform<small>Social Media Management Platform.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/fitness">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/yoga.svg">
                                                        <span>Fitness<small>Build A Fitness App.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/solutions/fleet-management">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/traffic-jam.svg">
                                                        <span>Fleet Management<small>Fleet Management System.</small></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-4 menu-right d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Core Services</h3>
                                                <ul class="ql">
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/application.svg">
                                                            <span>Mobile Application<small>iOS, Android and Wearable Apps.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/video-game.svg">
                                                            <span>Game Development<small>2d, 3d, And Isometric Games.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/augmented-reality.svg">
                                                            <span>Augmented Reality<small>High-End AR/VR Apps.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/digital-marketing.svg">
                                                            <span>Digital Marketing<small>Strategic Digital Marketing Services.</small></span>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="/industries/index" id="navbarDropdown3" role="button" aria-haspopup="true" aria-expanded="false">Industries</a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown3">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-3 py-4 menu-left d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Industries</h3>
                                                <p>We have been successfully delivering the finest mobile applications and eCommerce solutions for clients belonging to a wide range of industries.</p>
                                            </div>
                                            <div class="col-md-6 py-5">
                                                <div class="row no-gutters">
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/industries/advertising">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/video-advertising.svg">
                                                        <span>Advertising<small>Dynamic Advertising Apps Development Services.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/health-and-life-sciences">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/heart.svg">
                                                        <span>Health and Life Sciences<small>Seamless Healthcare App Development.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/ecommerce-and-retails">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/payment.svg">
                                                        <span>E-commerce & Retails<small>Revolutionized Apps for Retail Businesses.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/education-and-human-resources">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/presentation.svg">
                                                        <span>Education & Human Resources<small>Educational App Development Solutions.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/software-and-high-tech">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/software.svg">
                                                        <span>Software & High Tech<small>Custom Software Application Development Services.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/automotive-and-transport">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/recharge.svg">
                                                        <span>Automotive and Transport<small>Best Automotive Apps Development.</small></span>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/industries/gaming-and-leisure">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/puzzle.svg">
                                                        <span>Gaming & Leisure<small>Top Game Developers.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/financial-software-development">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/code.svg">
                                                        <span>Financial Software Development<small>Fintech Software Developers.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/media-and-entertainment">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/entertainment.svg">
                                                        <span>Media & Entertainment<small>Entertainment Application Development Services.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/travel-and-hospitality">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/first-aid-kit.svg">
                                                        <span>Travel & Hospitality<small>Brilliantly Designed Travel App Development Solutions.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/real-estate-and-property">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/property.svg">
                                                        <span>Real Estate & Property<small>Custom-Built Real Estate Mobile App Solutions.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/industries/sports-teams-and-leagues">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/group.svg">
                                                        <span>Sports Teams & Leagues<small>Sports Teams Management Apps.</small></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-4 menu-right d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Core Solutions</h3>
                                                <ul class="ql">
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/ecommerce.svg">
                                                            <span>E-Commerce Solution<small>Ecommerce Solutions for Small Business.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/taxi.svg">
                                                            <span>Booking App<small>Booking App Development Solutions.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/delivery-truck.svg">
                                                            <span>On Demand Delivery<small>On Demand Delivery App.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/tray.svg">
                                                            <span>Restaurant Management<small>Cloud Based Restaurant Management Software.</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/town.svg">
                                                            <span>Real Estate<small>Commercial Real Estate App.</small></span>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="javascript:;" id="navbarDropdown4" role="button" aria-haspopup="true" aria-expanded="false">About</a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown4">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-3 py-4 menu-left d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">About</h3>
                                                <p>A team of like-minded people in software and mobile development at a single platform with a unified approach to craft the right solutions for the businesses.</p>
                                            </div>
                                            <div class="col-md-6 py-5">
                                                <div class="row no-gutters">
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/about/our-process">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/process.svg">
                                                        <span> Our Process<small>Built, Test and Deploy.</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/about/clients">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/customer.svg">
                                                        <span> Clients<small>Our Ever-Expanding Clientele.</small></span>
                                                        </a>
                                                         <a class="dropdown-item" href="/blog">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/blog-svg.svg">
                                                        <span> Blogs<small>What Our Blogs Say About Us?</small></span>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a class="dropdown-item" href="/about/testimonials">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/testimonials.svg">
                                                        <span> Testimonial<small>What Our Clients Say About Us?</small></span>
                                                        </a>
                                                        <a class="dropdown-item" href="/about/manifesto">
                                                        <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/mainfesto.svg">
                                                        <span> Manifesto<small>What Sets Us Apart?</small></span>
                                                        </a>
                                                    </div>
                                                     
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-4 menu-right d-flex align-items-start flex-column justify-content-start">
                                                <p class="nav-header">Core About</h3>
                                                <ul class="ql">
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/goal.svg">
                                                            <span>10+ <small>Years of Experience</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/employee.svg">
                                                            <span>150+ <small>Employees</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/paper.svg">
                                                            <span> 700+ <small>Projects</small></span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown-item">
                                                            <img loading="lazy" alt="<?php echo WEBSITE_NAME; ?>" class src="/assets/svg/crm.svg">
                                                            <span>500+ <small>Clients</small></span>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/about/case-studies">Case Studies</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar-text">
                        <a class="number" href="<?php echo PHONE_HREF; ?>"><span><?php echo PHONE; ?></span></a>
                    </div>
                </div>
            </nav>
        </div>
        <div class="d-xl-none d-md-block d-sm-block d-block">
            <nav id="sidebar">
                <div id="dismiss">
                    <i class="fa fa-times"></i>
                </div>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="/services" class="nav-link">Services</a>
                        <a class="menu-arrow collapsed" data-toggle="collapse" data-target="#submenu1">
                        <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="collapse" id="submenu1" aria-expanded="false" role="submenu">
                            <ul class="flex-column nav">
                                <li class="nav-item">
                                    <a href="/mobile-app-development-company" class="nav-link">Mobile App Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/android-app-development" class="nav-link">Android App Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/ai-development-services" class="nav-link">AI Development Services</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/application-development" class="nav-link">Application Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/ecommerce-development" class="nav-link">E-commerce Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/game-development" class="nav-link">Game Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/web-development" class="nav-link">Web Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/mvp-development" class="nav-link">MVP Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/digital-marketing" class="nav-link">Digital Marketing</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/strategic-design-consultancy" class="nav-link">Strategic Design Consultancy</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/services/startups" class="nav-link">Startups</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/flutter-app-development" class="nav-link">Flutter App Development</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="javascsript:;" class="nav-link">Solutions</a>
                        <a class="menu-arrow collapsed" href="#submenu2" data-toggle="collapse" data-target="#submenu2">
                        <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="collapse" id="submenu2" aria-expanded="false" role="submenu">
                            <ul class="flex-column nav">
                                <li class="nav-item">
                                    <a href="/solutions/ecommerce-solution" class="nav-link">Ecommerce Solution</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/booking-app" class="nav-link">Booking App</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/on-demand-delivery" class="nav-link">on Demand Delivery</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/restaurant-management" class="nav-link">Restaurant Management</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/real-estate" class="nav-link">Real Estate</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/social-platform" class="nav-link">Social Platform</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/fitness" class="nav-link">Fitness</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/solutions/fleet-management" class="nav-link">Fleet Management</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="/industries/index" class="nav-link">Industries</a>
                        <a class="menu-arrow  collapsed" href="#submenu3" data-toggle="collapse" data-target="#submenu3">
                        <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="collapse" id="submenu3" aria-expanded="false" role="submenu">
                            <ul class="flex-column nav">
                                <li class="nav-item">
                                    <a href="/industries/advertising" class="nav-link">Advertising</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/health-and-life-sciences" class="nav-link">Health and Life Sciences</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/ecommerce-and-retails" class="nav-link">E-commerce & Retails</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/education-and-human-resources" class="nav-link">Education & Human Resources</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/software-and-high-tech" class="nav-link">Software & Hight Tech</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/automotive-and-transport" class="nav-link">Automotive and Transport</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/gaming-and-leisure" class="nav-link">Gaming & Leisure</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/financial-software-development" class="nav-link">Financial Software Development</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/media-and-entertainment" class="nav-link">Media & Entertainment</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/travel-and-hospitality" class="nav-link">Travel & Hospitality</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/real-estate-and-property" class="nav-link">Real Estate & Property</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/industries/sports-teams-and-leagues" class="nav-link">Sports Teams & Leaugues</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- <li class="nav-item">
                        <a href="/case-studies" class="nav-link">Case Studies</a>
                        </li> -->
                    <li class="nav-item">
                        <a href="javascript:;" class="nav-link">About</a>
                        <a class="menu-arrow  collapsed" href="#submenu5" data-toggle="collapse" data-target="#submenu5">
                        <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="collapse" id="submenu5" aria-expanded="false" role="submenu">
                            <ul class="flex-column nav">
                                <li class="nav-item">
                                    <a href="/about/our-process" class="nav-link">Our Process</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/about/clients" class="nav-link">Clients</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/about/testimonials" class="nav-link">Testimonials</a>
                                </li>
                                <li class="nav-item">
                                    <a href="/about/manifesto" class="nav-link">Manifesto</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">Resources</a>
                        <a class="menu-arrow  collapsed" href="#submenu6" data-toggle="collapse" data-target="#submenu6">
                        <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="collapse" id="submenu6" aria-expanded="false" role="submenu">
                            <ul class="flex-column nav">
                                <li class="nav-item">
                                    <a href="/resources/blog" class="nav-link">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a href class="nav-link">News & Updates</a>
                                </li>
                                <li class="nav-item">
                                    <a href class="nav-link">Press Releases</a>
                                </li>
                                <li class="nav-item">
                                    <a href class="nav-link">e-Books</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="/contact" class="nav-link" href>Contact</a>
                    </li>
                    <li class="nav-item"><a class="number" href="<?php echo PHONE_HREF; ?>"><?php echo PHONE; ?></a></li>
                </ul>
            </nav>
        </div>
        </header>