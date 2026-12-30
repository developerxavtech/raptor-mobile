<?php include '../include/header.php'; ?>

<style>
/* ===== Case Studies page (scoped: .csx-) ===== */
.csx-section{padding:100px 0;background:#F8F8FB}
.csx-section .section-heading{margin-bottom:50px}
.csx-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:30px}
.csx-card{position:relative;display:flex;flex-direction:column;background:#fff;border-radius:20px;overflow:hidden;border:1px solid #E6E9F2;box-shadow:0 10px 30px rgba(7,27,39,.06);transition:transform .35s ease,box-shadow .35s ease,border-color .35s ease;text-decoration:none;color:inherit}
.csx-card:hover{transform:translateY(-8px);box-shadow:0 22px 50px rgba(54,91,237,.18);border-color:rgba(54,91,237,.35);color:inherit}
.csx-card.csx-wide{grid-column:1 / -1;flex-direction:row}
.csx-media{position:relative;aspect-ratio:16/10;overflow:hidden;background:#EEF1F8}
.csx-wide .csx-media{flex:0 0 58%;aspect-ratio:auto;min-height:380px}
.csx-media img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.csx-card:hover .csx-media img{transform:scale(1.06)}
.csx-tag{position:absolute;top:18px;left:18px;z-index:2;background:rgba(7,13,24,.75);backdrop-filter:blur(6px);color:#fff;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:7px 14px;border-radius:50px}
.csx-body{display:flex;flex-direction:column;flex:1;padding:30px 32px 32px}
.csx-wide .csx-body{justify-content:center;padding:45px}
.csx-body h3{font-family:'GothamPro',sans-serif;font-weight:700;font-size:24px;line-height:1.3;color:#071B27;margin:0 0 12px}
.csx-wide .csx-body h3{font-size:30px}
.csx-body p{font-size:16px;line-height:1.7;color:#5B6475;margin:0 0 22px}
.csx-stack{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 26px;padding:0;list-style:none}
.csx-stack li{font-size:12px;font-weight:600;letter-spacing:.04em;color:#365bed;background:rgba(54,91,237,.08);border:1px solid rgba(54,91,237,.15);padding:6px 12px;border-radius:50px}
.csx-link{margin-top:auto;display:inline-flex;align-items:center;gap:10px;font-weight:600;font-size:15px;background:linear-gradient(90deg,#2897fc 0,#365bed 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.csx-link svg{transition:transform .3s ease}
.csx-card:hover .csx-link svg{transform:translateX(5px)}
@media (max-width:991px){
  .csx-section{padding:70px 0}
  .csx-card.csx-wide{flex-direction:column}
  .csx-wide .csx-media{flex:none;min-height:0;aspect-ratio:16/10}
  .csx-wide .csx-body{padding:30px 32px 32px}
  .csx-wide .csx-body h3{font-size:24px}
}
@media (max-width:767px){
  .csx-grid{grid-template-columns:1fr;gap:22px}
  .csx-body{padding:24px}
  .csx-body h3,.csx-wide .csx-body h3{font-size:21px}
}
</style>

<?php
$csxArrow = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#365bed" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>';

$csxCases = [
    [
        'url'   => '/portfolio/smart-home-automation-case-study',
        'img'   => '/assets/images/portfolio/1.png',
        'tag'   => 'IoT',
        'title' => 'IoT-Powered Smart Homes',
        'desc'  => 'We leveraged IoT, human-centric design &amp; powerful tech to bring a never seen before smart home solution.',
        'stack' => ['Alexa', 'HomeKit', 'Google Home', 'Swift', 'Java', 'Python', 'AWS', 'RabbitMQ', 'Redis'],
        'wide'  => true,
    ],
    [
        'url'   => '/portfolio/best-fintech-app',
        'img'   => '/assets/images/portfolio/2.png',
        'tag'   => 'Fintech',
        'title' => 'A Robust Payment Solution',
        'desc'  => 'Our partnership with GetWellPaid allowed us to understand the challenges faced while managing and monitoring digital payments.',
        'stack' => ['React Native', 'NodeJS', 'AWS'],
    ],
    [
        'url'   => '/portfolio/tabz',
        'img'   => '/assets/images/portfolio/3.png',
        'tag'   => 'Food &amp; Dining',
        'title' => 'Delightful Dining Experience',
        'desc'  => 'We conceptualized &amp; programmed a delightful dining experience with pre-booked meals, seamless table reservations, split bills and more.',
        'stack' => ['React Native', 'iOS', 'MySQL', 'NodeJS', 'AWS'],
    ],
    [
        'url'   => '/portfolio/starbucks-rewards-app-case-study',
        'img'   => '/assets/images/portfolio/4.png',
        'tag'   => 'Loyalty &amp; Rewards',
        'title' => 'Started Starbucks Loyalty Program',
        'desc'  => 'With PineLabs, we unleashed a tsunami of offers &amp; deals for Starbucks users, earning unparalleled loyalty.',
        'stack' => ['iOS', 'Android Studio', 'JavaScript', '.NET'],
    ],
    [
        'url'   => '/portfolio/best-social-innovation',
        'img'   => '/assets/images/portfolio/5.png',
        'tag'   => 'Social',
        'title' => 'Manages Your Digital Legacy',
        'desc'  => 'We created a digital space that spreads positive vibes and eliminates misinformation that is so prevalent among social media apps today.',
        'stack' => ['Swift', 'Kotlin', 'NodeJS'],
    ],
];
?>

<div class="embed-responsive hero-banner">
    <div class="container">
        <div class="row h-100">
            <div class="col-lg-8 mt-auto mb-auto">
                <div class="section-heading bann-cont">
                    <h1>We Are Shifting The Horizon Of Technology &amp; Building A New Future</h1>
                    <p>We never sugarcoat what we have to offer. Our clients know our team and our work as it is &ndash;
                        we believe in showing you <span>results rather than empty promises.</span> Here are some of the
                        products we have designed, built and launched for brands around the world.</p>
                    <div class="btn-wrapper">
                        <a href="/contact" class="btn btn-gr">Discuss Your Idea</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mt-auto">
                <ul class="feature-list">
                    <li><img src="/assets/images/award/cluch.webp" alt="Clutch"></li>
                    <li><img src="/assets/images/award/inc.webp" alt="Inc."></li>
                    <li><img src="/assets/images/award/dot-com.webp" alt="Dot Com"></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="csx-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 m-auto text-center">
                <div class="section-heading">
                    <h2>Our <span class="text-accent">Case Studies</span></h2>
                    <p>Real products, real users, real results &ndash; a closer look at how we turn ideas into apps people love.</p>
                </div>
            </div>
        </div>

        <div class="csx-grid">
            <?php foreach ($csxCases as $c): ?>
            <a class="csx-card<?php echo !empty($c['wide']) ? ' csx-wide' : ''; ?>" href="<?php echo $c['url']; ?>" target="_blank">
                <div class="csx-media">
                    <span class="csx-tag"><?php echo $c['tag']; ?></span>
                    <img src="<?php echo $c['img']; ?>" alt="<?php echo strip_tags($c['title']); ?>" loading="lazy" decoding="async">
                </div>
                <div class="csx-body">
                    <h3><?php echo $c['title']; ?></h3>
                    <p><?php echo $c['desc']; ?></p>
                    <ul class="csx-stack">
                        <?php foreach ($c['stack'] as $s): ?><li><?php echo $s; ?></li><?php endforeach; ?>
                    </ul>
                    <span class="csx-link">View Case Study <?php echo $csxArrow; ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include '../include/footer-above-cta.php'; ?>
<?php include '../include/footer.php'; ?>
