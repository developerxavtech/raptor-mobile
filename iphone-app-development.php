
<?php include 'include/header.php'; ?>

<!-- Page: /ios-app-development
     Uses Raptor's existing assets: assets/css/style.css + assets/js/custom-js.js (Bootstrap 5, toggleFAQ)
     Header/footer = your existing includes. Only the .ios-* rules below are new. -->

<style>
    .rp-ios { --rp-bg: rgb(0, 27, 40); --rp-bg2: #00131d; --rp-card: rgba(255,255,255,.05); --rp-line: rgba(255,255,255,.14); --rp-accent: #00c2ff; --rp-muted: rgba(255,255,255,.72); }
    .rp-ios section { background: var(--rp-bg); color: #fff; }
    .rp-ios section.rp-alt { background: var(--rp-bg2); }
    .rp-ios p { color: var(--rp-muted); }
    .rp-ios .text-accent { color: var(--rp-accent); }

    /* 1. Trust bar */
    .rp-trust-logos { display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px; margin-top: 40px; }
    .rp-logo { height: 76px; border: 1px solid var(--rp-accent); border-radius: 10px; display: flex; align-items: center; justify-content: center; padding: 12px; background: #fff; }
    .rp-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .rp-trust-meta { display: grid; grid-template-columns: repeat(4, auto); justify-content: space-between; gap: 20px; margin-top: 32px; padding-top: 28px; border-top: 1px solid var(--rp-line); }
    .rp-trust-meta div { font-size: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
    .rp-trust-meta div span { color: var(--rp-muted); font-weight: 500; }
    .rp-trust-meta svg { width: 22px; height: 22px; fill: var(--rp-accent); flex: none; }

    /* 2. Achievements */
    .rp-pill { display: inline-block; padding: 10px 22px; border-radius: 50px; background: rgba(0,194,255,.12); color: var(--rp-accent); font-weight: 600; margin-bottom: 22px; }
    .rp-badges { display: flex; flex-wrap: wrap; gap: 18px; margin-top: 30px; }
    .rp-badges img { width: 100px; height: 100px; object-fit: contain; border-radius: 50%; background: #fff; padding: 6px; }
    .rp-about p { font-size: 16px; line-height: 1.9; margin-bottom: 18px; }

    /* 3. Services */
    .rp-card { background: var(--rp-card); border: 1px solid var(--rp-line); border-radius: 18px; padding: 34px 30px; height: 100%; transition: background .3s, border-color .3s; }
    .rp-card:hover, .rp-card.active { background: #0a3550; border-color: var(--rp-accent); }
    .rp-card:hover p, .rp-card.active p { color: #fff; }
    .rp-card .ico { width: 64px; height: 64px; border-radius: 50%; background: var(--rp-accent); display: grid; place-items: center; margin-bottom: 22px; }
    .rp-card .ico svg { width: 30px; height: 30px; stroke: #001b28; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .rp-card h3 { font-size: 22px; margin-bottom: 14px; color: #fff; }
    .rp-card p { font-size: 15px; line-height: 1.85; margin: 0; }
    .rp-head-sub { max-width: 640px; margin: 14px auto 0; }

    @media (max-width: 991px) {
        .rp-trust-logos { grid-template-columns: repeat(3, 1fr); }
        .rp-trust-meta { grid-template-columns: repeat(2, auto); justify-content: start; }
    }
    @media (max-width: 575px) {
        .rp-trust-logos { grid-template-columns: repeat(2, 1fr); }
        .rp-trust-meta { grid-template-columns: 1fr; }
        .rp-trust-meta div { font-size: 17px; }
    }
</style>
<style>
    /* Hero + consultation form */
    .rp-hero.embed-responsive { padding: 140px 0 70px; }
    .rp-hero .feature-list { justify-content: flex-start; margin: 48px 0 0; }
    .rp-form-card { max-width: 440px; margin-left: auto; background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 30px 60px -24px rgba(0,0,0,.6); }
    .rp-form-card h3 { font-size: 30px; font-weight: 700; line-height: 1.3; color: #14193a; margin: 0 0 14px; }
    .rp-form-card h3 span { display: block; color: #365bed; }
    .rp-form-card input[type="text"], .rp-form-card input[type="email"], .rp-form-card input[type="tel"], .rp-form-card textarea { width: 100%; border: 0; border-bottom: 1px solid #c9cede; border-radius: 0; background: linear-gradient(90deg, #2897fc, #365bed) left bottom / 90px 2px no-repeat; padding: 14px 0 10px; font-size: 15px; color: #14193a; outline: none; transition: background-size .3s; }
    .rp-form-card textarea { height: 62px; resize: vertical; }
    .rp-form-card input:focus, .rp-form-card textarea:focus { background-size: 100% 2px; }
    .rp-form-card label.error { display: block; margin: 4px 0 0; font-size: 12px; color: #e5484d; }
    .rp-form-card .rp-nda { display: flex; align-items: center; gap: 8px; margin: 14px 0 18px; font-size: 14px; color: #333a52; cursor: pointer; }
    .rp-form-card .rp-send { border: 0; border-radius: 8px; padding: 13px 34px; font-size: 16px; font-weight: 600; color: #fff; cursor: pointer; background: linear-gradient(90deg, #2897fc 0, #365bed 100%); transition: filter .2s; }
    .rp-form-card .rp-send:hover { filter: brightness(1.1); }
    .rp-form-card .loader, .rp-form-card .success { display: none; margin-top: 10px; }
    .rp-form-card div.error { color: #e5484d; font-size: 13px; margin-top: 8px; }
    @media (max-width: 991px) {
        .rp-hero.embed-responsive { padding: 110px 0 50px; }
        .rp-hero .feature-list { justify-content: center; margin: 28px 0 32px; gap: 24px; }
        .rp-hero .btn-wrapper { justify-content: center; }
        .rp-hero .btn-wrapper .btn { display: inline-block; text-align: center; padding: 12px 28px; }
        .rp-hero ul.feature-list { display: flex; }
        .rp-hero.embed-responsive::before { display: none; }
        .rp-form-card { margin: 0 auto; }
    }
    @media (max-width: 575px) {
        .rp-form-card { padding: 24px 20px; }
        .rp-form-card h3 { font-size: 24px; }
    }
</style>
<div class="embed-responsive hero-banner inner-banner-ai rp-hero">

    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="section-heading bann-cont">
                    <h1>Create High-Performance, Interactive iOS Apps</h1>
                    <p>Build dynamic, consistent applications that win over more Apple users. Raptor Mobile Apps’ iOS app development services help businesses create and deploy built-for-experience solutions for bigger, better digital visibility.</p>

                    <div class="btn-wrapper">
                        <a href="" class="btn btn-gr">Talk to an AI Consultant</a>
                    </div>
                </div>
                <ul class="feature-list">
                    <li>
                        <img src="/assets/images/award/cluch.webp" alt="Clutch Top 1000 Companies">
                    </li>
                    <li>
                        <img src="/assets/images/award/inc.webp" alt="Inc. 5000">
                    </li>
                    <li>
                        <img src="/assets/images/award/dot-com.webp" alt="dotCOMM Awards Platinum">
                    </li>
                </ul>
            </div>
            <div class="col-lg-5">
                <div class="rp-form-card">
                    <h3>Book a Free <span>Consultation</span></h3>
                    <form class="form_submission" method="post" data-recaptcha="<?php echo GOOGLE_RECAPTCHA_SITE_KEY; ?>">
                        <input type="hidden" name="url" value="https://raptormobileapps.com<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                        <input type="hidden" name="domain" value="raptormobileapps.com">
                        <input type="hidden" name="subject" value="iOS Page - Free Consultation Form">
                        <input type="hidden" data-name="share_nda" value="No">

                        <input type="text" name="cn" placeholder="Full Name" aria-label="Full Name" required>
                        <input type="email" name="em" placeholder="Email" aria-label="Email" required>
                        <input type="tel" name="pn" placeholder="Phone Number" aria-label="Phone Number" required>
                        <textarea name="msg" placeholder="Description" aria-label="Description"></textarea>

                        <label class="rp-nda">
                            <input type="checkbox" onchange="this.form.querySelector('[data-name=share_nda]').value = this.checked ? 'Yes' : 'No'">
                            Share Non Disclosure Agreement
                        </label>

                        <button type="submit" class="rp-send">Let’s Connect!</button>
                        <div class="loader"><img src="/loader.gif" alt="Loading"></div>
                        <div class="success"></div>
                        <div class="error"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    
<div class="rp-ios">

    <!-- 1. TRUST BAR -->
    <section class="rp-alt p-100">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-10 m-auto text-center">
                    <div class="example center text-center" data-text="Clients">
                        <h2 class="revai-heading">Trusted by Leaders in Automotive, Healthcare, Fintech &amp; Real Estate</h2>
                    </div>
                </div>
            </div>

            <div class="rp-trust-logos">
                <!-- replace src with your client logos -->
                <div class="rp-logo"><img src="/assets/images/clients/client-1.png" alt="Client 1"></div>
                <div class="rp-logo"><img src="/assets/images/clients/client-2.png" alt="Client 2"></div>
                <div class="rp-logo"><img src="/assets/images/clients/client-3.png" alt="Client 3"></div>
                <div class="rp-logo"><img src="/assets/images/clients/client-4.png" alt="Client 4"></div>
                <div class="rp-logo"><img src="/assets/images/clients/client-5.png" alt="Client 5"></div>
                <div class="rp-logo"><img src="/assets/images/clients/client-6.png" alt="Client 6"></div>
            </div>

            <div class="rp-trust-meta">
                <div>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21.1 7 14.2 2 9.3l6.9-1z"/></svg>
                    Clutch 5.0 <span>/ reviews</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24"><path d="M12 2a6 6 0 100 12 6 6 0 000-12zm-3.5 12.5L7 22l5-3 5 3-1.5-7.5a8 8 0 01-7 0z"/></svg>
                    Award Name <span>/ 2026</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24"><path d="M12 2a6 6 0 100 12 6 6 0 000-12zm-3.5 12.5L7 22l5-3 5 3-1.5-7.5a8 8 0 01-7 0z"/></svg>
                    GoodFirms Listed
                </div>
                <div>
                    <svg viewBox="0 0 24 24"><path d="M12 2a6 6 0 100 12 6 6 0 000-12zm-3.5 12.5L7 22l5-3 5 3-1.5-7.5a8 8 0 01-7 0z"/></svg>
                    Award Name
                </div>
            </div>
        </div>
    </section>

    <!-- 2. ACHIEVEMENTS -->
    <section class="p-100">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <span class="rp-pill">Achievements of Raptor Mobile Apps</span>
                    <div class="example text-left" data-text="Awards">
                        <h2 class="revai-heading">Redefining Standards in <span class="text-accent">iOS Application Development</span></h2>
                    </div>
                    <div class="rp-badges">
                        <!-- replace with your award badges -->
                        <img src="/assets/images/badges/badge-1.png" alt="Award badge 1">
                        <img src="/assets/images/badges/badge-2.png" alt="Award badge 2">
                        <img src="/assets/images/badges/badge-3.png" alt="Award badge 3">
                        <img src="/assets/images/badges/badge-4.png" alt="Award badge 4">
                    </div>
                </div>
                <div class="col-lg-7 rp-about">
                    <p>As a recipient of multiple industry recognitions and consistently strong client reviews, Raptor Mobile Apps continues to raise the bar for iOS application development. These recognitions reflect our ability to engineer digital products that consistently outperform industry benchmarks.</p>
                    <p>Our iOS app development services are built around premium performance, faster time-to-market, and measurable long-term business growth. From cloud-native, auto-scaling infrastructure and native SwiftUI optimization to compliance-first protocols, secure mobile wallets, GPS tracking, behavioral analytics, and on-device machine learning, we build iOS solutions designed to scale with confidence.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SERVICES -->
    <section class="rp-alt p-100">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-10 m-auto text-center">
                    <div class="example center text-center" data-text="Services">
                        <h2 class="revai-heading"><span class="text-accent">iOS App</span> Development Services We Offer</h2>
                    </div>
                    <p class="rp-head-sub">Team up with a tech-driven iOS app development company in the USA to build custom applications for accelerated online business engagements, immersive usability, and expansion.</p>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0112 0v1"/><path d="M17 7h4M17 11h4M17 15h3"/></svg></div>
                        <h3>iOS App Consultation</h3>
                        <p>Our iOS app development process begins with need-based analysis to determine feature stack, resources, and time-to-market. This initial roadmap paves the way for a purpose-built, compatible final product for different Apple devices including the iPhone, iPad, Apple Watch, and Apple TV.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M9 7h6M9 11h6M9 15h3"/></svg></div>
                        <h3>iOS App UI/UX Design</h3>
                        <p>Users remember apps for an easy-to-navigate intuitive design, and our iOS app development service is a hallmark for creating user-centric solutions. Based on tested user personas and modern usability benchmarks, our iOS UI/UX designers craft appealing interfaces that also fit with functional needs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10.5 9.5L9 11l1.5 1.5M13.5 9.5L15 11l-1.5 1.5"/></svg></div>
                        <h3>Core iOS Development</h3>
                        <p>Transform your concepts into polished, end-user-focused iOS apps for diverse Apple devices like iPhone, iPad, Apple Watch, and Apple TV. Our skilled iOS application developers use Swift and Objective-C with Xcode for scalable, high-performance development and App Store deployment.</p>
                    </div>
                </div>
                  <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10.5 9.5L9 11l1.5 1.5M13.5 9.5L15 11l-1.5 1.5"/></svg></div>
                        <h3>Core iOS Development</h3>
                        <p>Transform your concepts into polished, end-user-focused iOS apps for diverse Apple devices like iPhone, iPad, Apple Watch, and Apple TV. Our skilled iOS application developers use Swift and Objective-C with Xcode for scalable, high-performance development and App Store deployment.</p>
                    </div>
                </div>
                  <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10.5 9.5L9 11l1.5 1.5M13.5 9.5L15 11l-1.5 1.5"/></svg></div>
                        <h3>Core iOS Development</h3>
                        <p>Transform your concepts into polished, end-user-focused iOS apps for diverse Apple devices like iPhone, iPad, Apple Watch, and Apple TV. Our skilled iOS application developers use Swift and Objective-C with Xcode for scalable, high-performance development and App Store deployment.</p>
                    </div>
                </div>
                  <div class="col-md-6 col-lg-4">
                    <div class="rp-card">
                        <div class="ico"><svg viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10.5 9.5L9 11l1.5 1.5M13.5 9.5L15 11l-1.5 1.5"/></svg></div>
                        <h3>Core iOS Development</h3>
                        <p>Transform your concepts into polished, end-user-focused iOS apps for diverse Apple devices like iPhone, iPad, Apple Watch, and Apple TV. Our skilled iOS application developers use Swift and Objective-C with Xcode for scalable, high-performance development and App Store deployment.</p>
                    </div>
                </div>
            </div>
            <!-- add the remaining 3 cards (QA & Testing, Migration & Upgrades, Cross-Device Rollout) when you send the next screenshot -->
        </div>
    </section>

</div>
<section class="new-case-temp p-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 col-md-12 col-lg-8 m-auto text-center">
                <div class="section-heading">
                    <h2><span class="text-accent">AI Development</span> Projects and Case Studies
                    </h2>
                    <a class="btn btn-gr" href="case-studies.php">View all work</a>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="swiper new_case_temp_slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="case-box" style="background:#071B27">
                                <h3>Support bot rebuilt at production volume
                                </h3>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-12 col-lg-7 extra-padd">
                                        <h5>Problem</h5>
                                        <p class="mb-md-4 mb-3">A support bot reached 94 percent accuracy on 200 hand-picked questions in its trial. On live traffic, it fell below 60 percent within two weeks.
                                        </p>
                                        <h5>Solution</h5>
                                        <p class="mb-md-4 mb-3">Our team sampled 20,000 real tickets. We rebuilt the retrieval layer on production documents. Then, we set a confidence threshold and routed answers below it to the client's support agents.
                                        </p>
                                        <h5>Outcome</h5>
                                        <ul class="mb-4">
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Live accuracy recovered to 88 percent [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                41 percent of tickets resolved without escalation [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Median response time reduced from 9 minutes to 40 seconds [verify]
                                            </li>
                                        </ul>
                                        <a class="btn btn-gr" aria-label=""
                                            href="#">Read the case study</a>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-5 text-center my-auto">
                                        <img src="assets/images/new-assets/images/ai-services-updated/ai-business.webp"
                                            alt="ai-business" class="img-fluid" width="464" height="466">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="case-box" style="background:#071B27">
                                <h3>Production path priced before pilot
                                </h3>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-12 col-lg-7 extra-padd">
                                        <h5>Problem</h5>
                                        <p class="mb-md-4 mb-3">A logistics client had allocated a $90K trial but no figure for the live build. That gap blocked sign-off.
                                        </p>
                                        <h5>Solution</h5>
                                        <p class="mb-md-4 mb-3">Our team planned the trial and the live build in one document. We set the live cost and the named owner before the trial started. The sign-off then covered the whole build.
                                        </p>
                                        <h5>Outcome</h5>
                                        <ul class="mb-4">
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Live cost approved before trial launch [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Trial to live in 11 weeks [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Named owner at handover [verify]
                                            </li>
                                        </ul>
                                        <a class="btn btn-gr"
                                            href="#">Read the case study</a>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-5 text-center my-auto">
                                        <img src="assets/images/new-assets/images/ai-services-updated/ai-insta.webp" class="img-fluid" width="464" height="466">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="case-box" style="background:#071B27">
                                <h3>Judgment steps separated from rules
                                </h3>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-12 col-lg-7 extra-padd">
                                        <h5>Problem</h5>
                                        <p class="mb-md-4 mb-3">An insurance client had automated an approval process. The model was making decisions that required a human signature.
                                        </p>
                                        <h5>Solution</h5>
                                        <p class="mb-md-4 mb-3">Our engineers mapped the workflow by step type and moved those decisions to the client's reviewers. They checked each one before it went further and logged every review. They also ensured that the rules-based steps stayed automated.
                                        </p>
                                        <h5>Outcome</h5>
                                        <ul class="mb-4">
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Approval cycle cut from 6 days to 2 [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                Full audit trail on every decision [verify]
                                            </li>
                                            <li>
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99922 16.8002C6.23922 16.8002 3.19922 13.7602 3.19922 10.0002C3.19922 6.2402 6.23922 3.2002 9.99922 3.2002C13.7592 3.2002 16.7992 6.2402 16.7992 10.0002C16.7992 13.7602 13.7592 16.8002 9.99922 16.8002ZM9.99922 4.0002C6.67922 4.0002 3.99922 6.6802 3.99922 10.0002C3.99922 13.3202 6.67922 16.0002 9.99922 16.0002C13.3192 16.0002 15.9992 13.3202 15.9992 10.0002C15.9992 6.6802 13.3192 4.0002 9.99922 4.0002Z" fill="#365bed" /><path d="M9.19875 12.9603L5.71875 9.48031L6.27875 8.92031L9.19875 11.8403L13.7188 7.32031L14.2788 7.88031L9.19875 12.9603Z" fill="#365bed" /></svg>                                                No compliance exceptions in the first three months [verify]
                                            </li>
                                        </ul>
                                        <a class="btn btn-gr" href="#">Read the case study</a>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-5 text-center my-auto">
                                        <img src="assets/images/new-assets/images/ai-services-updated/irqai-ai.webp" 
                                            class="img-fluid" width="464" height="466">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<style>
    .rp-built { background: var(--rp-bg, rgb(0, 27, 40)); color: #fff; }
    .rp-built p { color: var(--rp-muted, rgba(255,255,255,.72)); }
    .rp-built .text-accent { color: var(--rp-accent, #00c2ff); }
    .rp-built .rp-head-sub { max-width: 700px; margin: 14px auto 0; }
    .rp-num-card { background: var(--rp-card, rgba(255,255,255,.05)); border: 1px solid var(--rp-line, rgba(255,255,255,.14)); border-radius: 14px; padding: 40px 34px; height: 100%; transition: background .3s, border-color .3s; }
    .rp-num-card:hover { background: #0a3550; border-color: var(--rp-accent, #00c2ff); }
    .rp-num-card:hover p { color: #fff; }
    .rp-num-card .num { width: 64px; height: 64px; border-radius: 50%; background: var(--rp-accent, #00c2ff); color: #001b28; font-size: 20px; font-weight: 700; display: grid; place-items: center; margin-bottom: 26px; }
    .rp-num-card h3 { font-size: 22px; line-height: 1.45; color: var(--rp-accent, #00c2ff); margin-bottom: 16px; }
    .rp-num-card p { font-size: 15px; line-height: 1.85; margin: 0; }
</style>

<!-- 4. BUILT-TO-PERFORM -->
<section class="rp-built p-100">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-10 m-auto text-center">
                <div class="example center text-center" data-text="Software">
                    <h2 class="revai-heading">Built-to-Perform <span class="text-accent">iOS Software</span></h2>
                </div>
                <p class="rp-head-sub">Our in-house, expert iOS app developers help businesses meet modern customer engagement needs with purpose-driven iOS application development services.</p>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6 col-lg-4">
                <div class="rp-num-card">
                    <div class="num">01</div>
                    <h3>Robust Core<br>Data Management</h3>
                    <p>Our developers specialize in implementing Core Data for efficient data storage and retrieval, ensuring smooth performance and reliable data management across all iOS applications, tailored to complex business needs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-num-card">
                    <div class="num">02</div>
                    <h3>Seamless API<br>Integration</h3>
                    <p>Our iPhone app development services include seamless integration of third-party APIs, enhancing app functionality and user experience. We ensure secure, efficient connections to external services using advanced techniques and best practices.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-num-card">
                    <div class="num">03</div>
                    <h3>Scalable Cloud<br>Integration</h3>
                    <p>Our iOS development services include scalable cloud integration using iCloud and third-party services like AWS and Firebase, ensuring seamless data synchronization and robust backend support for your app.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .rp-cap { background: var(--rp-bg, rgb(0, 27, 40)); color: #fff; }
    .rp-cap p { color: rgba(255,255,255,.85); }
    .rp-cap .rp-head-sub { max-width: 680px; margin: 14px auto 0; font-size: 15px; }
    .rp-cap-card { position: relative; border-radius: 22px; overflow: hidden; padding: 28px; height: 100%; display: flex; flex-direction: column; gap: 14px;
        background: linear-gradient(160deg, #003a57 0%, #00212f 100%); border: 1px solid var(--rp-line, rgba(255,255,255,.14)); }
    /* optional background image: set per card with style="--bg:url('/assets/images/ios/visionos.jpg')" */
    .rp-cap-card::before { content: ""; position: absolute; inset: 0; background: var(--bg, none) center/cover no-repeat; opacity: .35; z-index: 0; }
    .rp-cap-card::after { content: ""; position: absolute; inset: 0; background: linear-gradient(160deg, rgba(0,58,87,.85), rgba(0,27,40,.92)); z-index: 0; }
    .rp-cap-card > * { position: relative; z-index: 1; }
    .rp-cap-card h3 { font-size: 24px; margin: 0; color: #fff; }
    .rp-cap-tag { align-self: flex-start; background: rgba(255,255,255,.12); color: var(--rp-accent, #00c2ff); font-weight: 600; font-size: 14px; padding: 9px 16px; border-radius: 10px; }
    .rp-cap-card > p { font-size: 14.5px; line-height: 1.75; margin: 0; }
    .rp-cap-built { margin-top: auto; background: rgba(52,66,84,.85); border-radius: 12px; padding: 20px; }
    .rp-cap-built h4 { font-size: 17px; color: #fff; margin: 0 0 8px; }
    .rp-cap-built p { font-size: 14px; line-height: 1.7; margin: 0; }
</style>

<!-- 5. iOS CAPABILITIES -->
<section class="rp-cap p-100">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-10 m-auto text-center">
                <div class="example center text-center" data-text="Capabilities">
                    <h2 class="revai-heading">The iOS Capabilities We're <span class="text-accent">Already Building With</span></h2>
                </div>
                <p class="rp-head-sub">Apple's platform has shifted meaningfully in the last two years. These aren't roadmap items, they're capabilities our engineering teams can deploy in client products right now.</p>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="rp-cap-card" style="--bg:url('/assets/images/ios/visionos.jpg')">
                    <h3>visionOS · Spatial Computing</h3>
                    <span class="rp-cap-tag">Spatial interfaces beyond the flat screen</span>
                    <p>visionOS introduces a fundamentally different interaction model: volumetric windows, gaze-and-pinch input, and shared AR anchors. Brands in retail, real estate, and training can differentiate with spatial experiences that flat iOS apps simply can't replicate.</p>
                    <div class="rp-cap-built">
                        <h4>What we build with it</h4>
                        <p>Spatial product configurators where users inspect true-to-scale 3D models in their own space before purchasing, and immersive walkthroughs for real estate and training.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="rp-cap-card" style="--bg:url('/assets/images/ios/core-ml.jpg')">
                    <h3>Apple Intelligence · Core ML</h3>
                    <span class="rp-cap-tag">On-device AI for regulated industries</span>
                    <p>Apple has moved serious inference workloads onto the Neural Engine, so your app can run capable models locally with no data leaving the device. For healthcare and fintech clients this is also a compliance win: sensitive inputs never touch a cloud endpoint.</p>
                    <div class="rp-cap-built">
                        <h4>What we build with it</h4>
                        <p>On-device Core ML pipelines for classification, text understanding and recommendations, with full offline capability for low-connectivity environments.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="rp-cap-card" style="--bg:url('/assets/images/ios/vision.jpg')">
                    <h3>Vision Framework · Camera as a Sensor</h3>
                    <span class="rp-cap-tag">iPhone camera as a precision measurement tool</span>
                    <p>Modern iPhone camera hardware combined with Apple's Vision framework works as a genuine business sensor. Apps can read text from labels and documents, and field service apps can measure distances and dimensions in AR without specialist hardware.</p>
                    <div class="rp-cap-built">
                        <h4>What we build with it</h4>
                        <p>Document and label scanning with OCR, and LiDAR-based measurement tools that replace slow manual assessment workflows.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="rp-cap-card" style="--bg:url('/assets/images/ios/live-activities.jpg')">
                    <h3>Live Activities &amp; Interactive Widgets</h3>
                    <span class="rp-cap-tag">Always-present UI for real-time operations</span>
                    <p>Live Activities and Interactive Widgets let your app surface live, actionable data on the Lock Screen and Home Screen, no unlock required. For on-demand, logistics and field operations apps, this turns passive apps into operational tools.</p>
                    <div class="rp-cap-built">
                        <h4>What we build with it</h4>
                        <p>Live Activities for delivery and booking apps, so customers track real-time ETAs and drivers receive route updates directly from the Lock Screen.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .rp-ind { background: var(--rp-bg, rgb(0, 27, 40)); color: #fff; }
    .rp-ind .rp-head-sub { max-width: 760px; margin: 14px auto 0; font-size: 15px; color: rgba(255,255,255,.75); }
    .rp-ind .text-accent { color: var(--rp-accent, #00c2ff); }

    .rp-ind-card { position: relative; display: block; height: 270px; border-radius: 12px; overflow: hidden; color: #fff; text-decoration: none;
        background: #00212f var(--bg, none) center/cover no-repeat; }
    .rp-ind-card::before { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0) 45%, rgba(0,0,0,.9) 100%); transition: opacity .3s; }

    /* bottom label (default state) */
    .rp-ind-label { position: absolute; left: 0; right: 0; bottom: 0; display: flex; align-items: center; gap: 12px; padding: 18px; transition: opacity .25s; }
    .rp-ind-ico { width: 44px; height: 44px; border-radius: 50%; background: var(--rp-accent, #00c2ff); display: grid; place-items: center; flex: none; }
    .rp-ind-ico svg { width: 22px; height: 22px; stroke: #001b28; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .rp-ind-label b { font-size: 17px; font-weight: 600; }
    .rp-ind-arrow { width: 22px; height: 22px; border: 1px solid var(--rp-accent, #00c2ff); border-radius: 50%; display: grid; place-items: center; flex: none; }
    .rp-ind-arrow svg { width: 11px; height: 11px; stroke: var(--rp-accent, #00c2ff); fill: none; stroke-width: 2; }

    /* hover / active panel */
    .rp-ind-panel { position: absolute; inset: 0; background: #0a2d49; padding: 22px; opacity: 0; transform: translateY(12px); transition: opacity .3s, transform .3s; }
    .rp-ind-panel .top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .rp-ind-panel .top b { font-size: 17px; line-height: 1.3; font-weight: 600; }
    .rp-ind-panel p { font-size: 13.5px; line-height: 1.75; margin: 0; color: #fff; }

    .rp-ind-card:hover .rp-ind-panel,
    .rp-ind-card.active .rp-ind-panel { opacity: 1; transform: none; }
    .rp-ind-card:hover .rp-ind-label,
    .rp-ind-card.active .rp-ind-label { opacity: 0; }
    /* when another card is hovered, the default-open first card closes */
    .rp-ind-grid:hover .rp-ind-card.active:not(:hover) .rp-ind-panel { opacity: 0; transform: translateY(12px); }
    .rp-ind-grid:hover .rp-ind-card.active:not(:hover) .rp-ind-label { opacity: 1; }

    /* touch devices: always show the panel */
    @media (hover: none) {
        .rp-ind-card .rp-ind-panel { opacity: 1; transform: none; }
        .rp-ind-card .rp-ind-label { opacity: 0; }
    }
    @media (max-width: 575px) { .rp-ind-card { height: 300px; } }
</style>

<!-- 6. INDUSTRIES -->
<section class="rp-ind p-100">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-10 m-auto text-center">
                <div class="example center text-center" data-text="Industries">
                    <h2 class="revai-heading"><span class="text-accent">Tailored iOS Ecosystems</span> Across High-Growth Verticals</h2>
                </div>
                <p class="rp-head-sub">Raptor Mobile Apps engineers platform-specific architecture using Apple's native frameworks to convert complex operational workflows into intuitive iPhone, iPad, and watchOS solutions.</p>
            </div>
        </div>

        <div class="row g-3 mt-3 rp-ind-grid">

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-ecommerce.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/></svg></span>
                        <b>E-Commerce &amp; Retail</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/></svg></span><b>E-Commerce &amp; Retail<br>Marketplaces</b></div>
                        <p>We build retail storefronts optimized for high conversion rates on the App Store. Using SwiftUI for fast layouts and StoreKit for subscriptions, our retail apps integrate localized payment gateways and real-time multi-vendor inventory.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-healthcare.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M20.8 5.6a5 5 0 00-7.1 0L12 7.3l-1.7-1.7a5 5 0 00-7.1 7.1L12 21l8.8-8.3a5 5 0 000-7.1z"/></svg></span>
                        <b>Digital Healthcare</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M20.8 5.6a5 5 0 00-7.1 0L12 7.3l-1.7-1.7a5 5 0 00-7.1 7.1L12 21l8.8-8.3a5 5 0 000-7.1z"/></svg></span><b>Digital Healthcare</b></div>
                        <p>Telehealth, patient portals and wellness apps built with HealthKit and secure, compliance-minded architecture. Sensitive data stays protected, on-device wherever possible.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-fintech.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/></svg></span>
                        <b>FinTech &amp; Neo-Banking</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/></svg></span><b>FinTech &amp; Neo-Banking</b></div>
                        <p>Mobile wallets, payments and digital banking apps with Face ID authentication, Apple Pay integration, encrypted storage and smooth onboarding flows.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-logistics.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M2 6h12v10H2zM14 9h4l4 3v4h-8z"/><circle cx="7" cy="18" r="1.8"/><circle cx="18" cy="18" r="1.8"/></svg></span>
                        <b>Delivery &amp; Logistics</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M2 6h12v10H2zM14 9h4l4 3v4h-8z"/><circle cx="7" cy="18" r="1.8"/><circle cx="18" cy="18" r="1.8"/></svg></span><b>Delivery &amp; Logistics</b></div>
                        <p>Dispatch, driver and customer apps with live GPS tracking, route updates, proof of delivery and Live Activities for real-time order status.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-realestate.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6"/></svg></span>
                        <b>PropTech &amp; Real Estate</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6"/></svg></span><b>PropTech &amp; Real Estate</b></div>
                        <p>Listing, search and agent apps with map-based discovery, AR and 3D property tours, scheduling and instant lead capture.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#contact" class="rp-ind-card" style="--bg:url('/assets/images/ios/industry-saas.jpg')">
                    <div class="rp-ind-label">
                        <span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M7 18a4 4 0 010-8 5 5 0 019.6-1A4.5 4.5 0 0117 18z"/></svg></span>
                        <b>Enterprise SaaS</b>
                        <span class="rp-ind-arrow"><svg viewBox="0 0 12 12"><path d="M3 9l6-6M4 3h5v5"/></svg></span>
                    </div>
                    <div class="rp-ind-panel">
                        <div class="top"><span class="rp-ind-ico"><svg viewBox="0 0 24 24"><path d="M7 18a4 4 0 010-8 5 5 0 019.6-1A4.5 4.5 0 0117 18z"/></svg></span><b>Enterprise SaaS</b></div>
                        <p>Mobile companions for business platforms: dashboards, approvals, field tools and secure SSO, built to scale with your user base.</p>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>
<style>
    .rp-value { position: relative; background: var(--rp-bg, rgb(0, 27, 40)) var(--bg, none) center/cover no-repeat; color: #fff; overflow: hidden; }
    .rp-value::before { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(0,19,29,.92) 0%, rgba(0,27,40,.75) 100%); }
    .rp-value .container { position: relative; z-index: 1; }
    .rp-value .text-accent { color: var(--rp-accent, #00c2ff); }
    .rp-value .revai-heading { text-align: left; }
    .rp-value-text p { font-size: 17px; line-height: 2; color: #fff; margin-bottom: 22px; }
    .rp-value-img { text-align: center; }
    .rp-value-img img { max-width: 100%; height: auto; }
    @media (max-width: 991px) {
        .rp-value-text p { font-size: 16px; line-height: 1.85; }
        .rp-value-img { margin-top: 30px; }
    }
</style>

<!-- 7. WHAT MAKES OUR iOS SERVICES VALUE-DRIVEN -->
<section class="rp-value p-100" style="--bg:url('/assets/images/ios/value-bg.jpg')">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 rp-value-text">
                <div class="example text-left" data-text="Why Us">
                    <h2 class="revai-heading">What Makes Our iOS App Development Services <span class="text-accent">Value-Driven?</span></h2>
                </div>
                <p>Raptor Mobile Apps' iOS development service is built for businesses of all sizes, a strategic advantage for growth-focused digital transformation. With deep expertise in Swift, SwiftUI, and Core Data, we build high-performance, scalable Apple apps.</p>
                <p>We follow Agile methodologies and DevOps practices for rapid development cycles, continuous integration, and fast, secure releases. Our iOS developers and QA engineers test each component thoroughly for flawless functionality across Apple devices.</p>
                <p>Our focus on user-centric design and advanced UX/UI frameworks like UIKit and ARKit enables immersive, engaging experiences. From small businesses to enterprises, we are here to drive customer engagement, business growth, and transformation.</p>
            </div>
            <div class="col-lg-5 rp-value-img">
                <!-- iPhone + Apple Watch mockup (transparent PNG) -->
                <img src="/assets/images/ios/iphone-watch-mockup.png" alt="iOS app on iPhone and Apple Watch">
            </div>
        </div>
    </div>
</section>
<style>
    .rp-func { background: var(--rp-bg2, #00131d); color: #fff; }
    .rp-func .text-accent { color: var(--rp-accent, #00c2ff); }
    .rp-func .rp-head-sub { max-width: 900px; margin: 14px auto 0; font-size: 16px; line-height: 1.9; color: rgba(255,255,255,.75); }
    .rp-func-card { background: #0a2d49; padding: 40px 30px 44px; height: 100%; border: 1px solid transparent; transition: border-color .3s, transform .3s; }
    .rp-func-card:hover { border-color: var(--rp-accent, #00c2ff); transform: translateY(-4px); }
    .rp-func-card h3 { font-size: 24px; line-height: 1.4; color: #fff; margin: 0; }
    .rp-func-card hr { width: 150px; height: 3px; border: 0; background: var(--rp-accent, #00c2ff); opacity: 1; margin: 18px 0 26px; }
    .rp-func-card p { font-size: 16px; line-height: 1.9; color: #fff; margin: 0; }
</style>

<!-- 8. IN-DEMAND FUNCTIONALITIES -->
<section class="rp-func p-100">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-10 m-auto text-center">
                <div class="example center text-center" data-text="Technology">
                    <h2 class="revai-heading">Land in the Mobile Market with Most <span class="text-accent">In-Demand Functionalities</span></h2>
                </div>
                <p class="rp-head-sub">Our team of iOS experts includes UI/UX designers, core developers, performance testers, business analysts, and product growth technologists. Combined with new technologies and Apple-influenced trends, we help startups, scaleups, and enterprises get a solution that functions best, engages users, and grows with you.</p>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6 col-xl-3">
                <div class="rp-func-card">
                    <h3>Cloud-Based Hybrid<br>Infrastructure</h3>
                    <hr>
                    <p>Leverage cloud tech for seamless data storage, app deployment, and collaboration for adaptability and scalability.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="rp-func-card">
                    <h3>AI &amp;<br>ML</h3>
                    <hr>
                    <p>Integrate AI/ML for personalized experiences, predictive analytics, and efficient decision-making, improving engagement and insights.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="rp-func-card">
                    <h3>5G &amp;<br>IoT</h3>
                    <hr>
                    <p>Use 5G and IoT for faster data, lower latency, and advanced features like AR/VR and smart automation.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="rp-func-card">
                    <h3>Robotic Process<br>Automation</h3>
                    <hr>
                    <p>Implement RPA to automate tasks, boosting productivity and allowing focus on strategic growth initiatives.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .rp-biz { background: #072a44; color: #fff; }
    .rp-biz .text-accent { color: var(--rp-accent, #00c2ff); }
    .rp-biz .rp-head-sub { max-width: 820px; margin: 14px auto 0; font-size: 16px; line-height: 1.9; color: #fff; }
    .rp-biz-card { background: #22425a; padding: 40px 28px; height: 100%; text-align: center; border: 1px solid transparent; transition: border-color .3s, background .3s; }
    .rp-biz-card:hover { background: #2a4f6b; border-color: var(--rp-accent, #00c2ff); }
    .rp-biz-card h3 { font-size: 22px; font-weight: 500; color: #fff; margin: 0 0 14px; }
    .rp-biz-card p { font-size: 15px; line-height: 1.7; color: #fff; margin: 0; }
</style>

<!-- 9. ACCESS NEW BUSINESS POSSIBILITIES -->
<section class="rp-biz p-100">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-10 m-auto text-center">
                <div class="example center text-center" data-text="Growth">
                    <h2 class="revai-heading">Access <span class="text-accent">New Business</span> Possibilities</h2>
                </div>
                <p class="rp-head-sub">The first impression is the last: your customer-facing platform is that first impression. With our best-in-class iPhone app development company, create appealing, efficient Apple software to find and dominate new business expansion gateways.</p>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Brand Visibility and Recognition</h3>
                    <p>Reach a wider audience, increase visibility, and build loyalty through high-quality, user-friendly iOS apps that Apple users love to interact with.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Engage More</h3>
                    <p>Leverage push notifications, in-app messaging, and personalized content to boost customer interaction, loyalty, and retention rates.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Sell Easily with CRO</h3>
                    <p>Optimize conversion funnels, reduce friction points, and enhance user journeys to increase conversion rates, drive sales, and maximize ROI.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Improve KYC</h3>
                    <p>Access real-time analytics, user behavior insights, and performance metrics to refine strategies for user-friendliness and business growth.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Global Market Penetration</h3>
                    <p>Expand your global footprint with localization features, multi-language support, and geo-targeted content delivery for diverse audiences worldwide.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="rp-biz-card">
                    <h3>Extensible Solutions</h3>
                    <p>Modular architecture and cloud integration for seamless scalability, so your iOS app grows together with your business and keeps consistent performance.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 10. FAQs (Raptor faq_loc markup + toggleFAQ from custom-js.js) -->
<section class="compliance-section" id="compliance">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-12">
                <div class="section-heading light">
                    <h2 class="text-center">
                        iOS
                        <span class="text-accent">App Development</span> FAQs
                    </h2>
                </div>
                <div class="compliance-accordion mt-3">

                    <div class="compliance-item active">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="true"
                        >
                            <span class="compliance-item__title">
                                How long does it take to develop an iOS app?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    A focused first version typically takes 3 to 5 months. The timeline depends on the number of features, integrations and design complexity. We share a realistic range after discovery, before you commit.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                What is the cost of developing an iOS app?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Cost depends on scope, design, backend work, third-party integrations and compliance needs. Share your requirements and we will send a clear estimate with a breakdown of what drives the price.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                Does Raptor Mobile Apps offer a free consultation or quote for iOS app development?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Yes. Tell us about your idea and we will schedule a free consultation, then follow up with a scoped plan and quote.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                Does Raptor Mobile Apps offer ongoing support and maintenance for iOS apps?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Yes. After launch we fix bugs, ship updates when iOS changes, monitor performance and add improvements as real users start using the app.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                Do you have experience developing apps for specific industries or niches?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Yes. We build iOS apps for e-commerce, healthcare, fintech, logistics, real estate and enterprise software, and we tailor features and compliance to each industry.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                Does Raptor Mobile Apps have a team of in-house iOS app developers, or do you outsource development work?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Your project is handled by our own team of designers, iOS developers and QA engineers, so communication stays direct and quality stays consistent.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                How to hire an iOS app development company?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Look at their portfolio, client reviews and technical depth in Swift and SwiftUI, and ask how they handle testing, App Store submission and post-launch support. A good partner explains trade-offs clearly and gives a defined scope and timeline.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                Why should I choose iOS app development?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    iOS users tend to spend more in apps and engage more often, and Apple's tightly controlled ecosystem means fewer device variations to support. That makes it a strong first platform for many products.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                How do iOS app developers keep an app secure?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    We use secure authentication such as Face ID and Sign in with Apple, encrypted data storage in the Keychain, HTTPS with certificate pinning, and regular code reviews and security testing.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                How does the process of Android app development differ from iOS?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    iOS apps are built with Swift or SwiftUI in Xcode and follow Apple's Human Interface Guidelines, while Android apps use Kotlin in Android Studio and Material Design. Android also needs testing across a wider range of devices, and publishing rules differ between the App Store and Google Play.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                What is the typical process of iOS app development?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Discovery and strategy, UI/UX design and prototyping, development in two-week sprints, QA testing on real devices, App Store submission, and post-launch support.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                What are the common challenges faced by an iOS app developer during app development?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    Common challenges include passing App Store review, supporting multiple screen sizes and iOS versions, optimizing performance and battery use, and keeping up with yearly Apple platform changes. Early planning and thorough testing reduce these risks.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-item">
                        <button
                            class="compliance-item__toggle"
                            type="button"
                            aria-expanded="false"
                        >
                            <span class="compliance-item__title">
                                How do iPhone app development companies handle security and privacy in app development?
                            </span>
                            <span class="compliance-item__icon">
                                <span></span><span></span>
                            </span>
                        </button>
                        <div class="compliance-item__panel">
                            <div class="compliance-item__inner">
                                <p class="compliance-item__text">
                                    They apply privacy-by-design: collect only the data needed, encrypt it in transit and at rest, follow Apple's privacy requirements and the regulations relevant to your industry, and document the decisions made.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'include/contactform.php'; ?>

<?php include 'include/footer.php'; ?>
