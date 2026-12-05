<?php
/* "Start A Project" popup: har page pe 10 sec baad khulta hai (thankyou page ke ilawa) */
if (basename($_SERVER['SCRIPT_NAME']) === 'thankyou.php') { return; }
?>
<style>
.rp-overlay{position:fixed;inset:0;z-index:2000;background:rgba(8,12,35,.72);display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;visibility:hidden;transition:opacity .35s ease,visibility .35s ease}
.rp-overlay.is-open{opacity:1;visibility:visible}
.rp-box{position:relative;display:flex;width:100%;max-width:980px;max-height:calc(100vh - 40px);background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 30px 80px -20px rgba(0,0,0,.55);transform:translateY(24px) scale(.98);transition:transform .35s ease;font-family:"Poppins",sans-serif}
.rp-overlay.is-open .rp-box{transform:none}

/* Left panel */
.rp-left{flex:0 0 42%;position:relative;color:#fff;padding:38px 34px 28px;display:flex;flex-direction:column;background:#14193a;background:radial-gradient(120% 70% at 100% 20%,rgba(40,151,252,.45) 0,rgba(40,151,252,0) 55%),radial-gradient(90% 60% at 0 100%,rgba(54,91,237,.55) 0,rgba(54,91,237,0) 60%),linear-gradient(160deg,#0b0f26 0,#14193a 55%,#0b0f26 100%);overflow:hidden}
.rp-left:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(115deg,rgba(255,255,255,0) 0 38px,rgba(40,151,252,.07) 38px 40px);pointer-events:none}
.rp-left > *{position:relative}
.rp-left h3{font-size:27px;font-weight:700;line-height:1.25;margin:0 0 24px;color:#fff}
.rp-left h3 span{background:linear-gradient(90deg,#2897fc 0,#5b8cff 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.rp-list{list-style:none;padding:0;margin:0}
.rp-list li{display:flex;gap:12px;font-size:16px;line-height:1.45;margin-bottom:16px;color:#e8ecff}
.rp-list li i{flex:none;width:20px;height:20px;margin-top:2px;border:1.5px solid #2897fc;border-radius:50%;color:#2897fc;font-size:10px;display:grid;place-items:center}
.rp-mail{margin-top:auto;display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.08);color:#fff !important;text-decoration:none !important;transition:background .2s}
.rp-mail:hover{background:rgba(40,151,252,.18)}
.rp-mail .rp-mail-ic{flex:none;width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(90deg,#2897fc 0,#365bed 100%);font-size:16px}
.rp-mail b{display:block;font-size:16px;font-weight:600}
.rp-mail small{display:block;font-size:12px;color:#b9c3e8}
.rp-mail .rp-mail-arrow{margin-left:auto;color:#b9c3e8}

/* Right panel */
.rp-right{flex:1;padding:34px 34px 28px;overflow-y:auto}
.rp-right h2{font-size:32px;font-weight:700;color:#14193a;margin:0 0 4px}
.rp-right .rp-sub{font-size:15px;color:#6b7280;margin:0 0 22px}
.rp-close{position:absolute;top:16px;right:16px;z-index:2;width:34px;height:34px;border-radius:50%;border:0;background:#eef2ff;color:#365bed;font-size:20px;line-height:1;cursor:pointer;display:grid;place-items:center;transition:background .2s,color .2s}
.rp-close:hover{background:#365bed;color:#fff}
.rp-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px 24px}
.rp-field{display:flex;flex-direction:column;min-width:0}
.rp-field.rp-full{grid-column:1 / -1}
.rp-field label:not(.error){font-size:14px;font-weight:500;color:#14193a;margin:0 0 4px}
.rp-field label:not(.error) em{color:#365bed;font-style:normal}
.rp-field input,.rp-field select,.rp-field textarea{width:100%;border:0;border-bottom:1px solid #d6dae6;border-radius:0;background:transparent;padding:6px 0 8px;font-size:15px;color:#14193a;outline:none;box-shadow:none;transition:border-color .2s;font-family:inherit}
.rp-field select{appearance:none;-webkit-appearance:none;cursor:pointer;padding-right:22px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23365bed' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 4px center}
.rp-field select.rp-empty{color:#9aa1b2}
.rp-field select option{color:#14193a}
.rp-field textarea{resize:none;height:62px}
.rp-field input:focus,.rp-field select:focus,.rp-field textarea:focus{border-bottom-color:#365bed}
.rp-field input.error,.rp-field textarea.error{border-bottom-color:#e5484d}
.rp-field label.error{font-size:12px;color:#e5484d;margin:4px 0 0;font-weight:400}
.rp-notes{display:grid;grid-template-columns:1fr 1fr;gap:12px 24px;margin:16px 0 18px}
.rp-notes p{display:flex;gap:8px;font-size:13px;line-height:1.45;color:#6b7280;margin:0}
.rp-notes i{color:#365bed;margin-top:3px}
.rp-submit{width:100%;border:0;border-radius:40px;padding:14px 20px;font-size:16px;font-weight:600;color:#fff;cursor:pointer;background:linear-gradient(90deg,#2897fc 0,#365bed 100%);transition:filter .2s,transform .2s}
.rp-submit:hover{filter:brightness(1.08);transform:translateY(-1px)}
.rp-submit i{margin-left:8px;font-size:13px}
.rp-form .loader{display:none;text-align:center;margin-top:10px}
.rp-form .error:not(input):not(textarea):not(label){color:#e5484d;font-size:13px;margin-top:6px}
.rp-form .success{display:none;color:#16a34a;font-size:14px;margin-top:8px}
body.rp-lock{overflow:hidden}

@media (max-width:991px){
  .rp-left{display:none}
  .rp-box{max-width:560px}
}
@media (max-width:575px){
  .rp-overlay{padding:10px}
  .rp-right{padding:26px 20px 20px}
  .rp-right h2{font-size:26px}
  .rp-grid,.rp-notes{grid-template-columns:1fr}
}
</style>

<div class="rp-overlay" id="rpPopup" aria-hidden="true">
  <div class="rp-box" role="dialog" aria-modal="true" aria-labelledby="rpTitle">
    <button type="button" class="rp-close" id="rpClose" aria-label="Close">&times;</button>

    <div class="rp-left">
      <h3><span><?php echo WEBSITE_NAME; ?></span> is for you if,</h3>
      <ul class="rp-list">
        <li><i class="fa fa-check"></i>You have an app idea and need a team to take it from sketch to the App Store</li>
        <li><i class="fa fa-check"></i>You want honest technical advice, not a sales pitch</li>
        <li><i class="fa fa-check"></i>You care about clear timelines, fixed milestones and real progress</li>
        <li><i class="fa fa-check"></i>You need an app that keeps improving long after launch</li>
      </ul>
      <a class="rp-mail" href="<?php echo EMAIL_HREF; ?>">
        <span class="rp-mail-ic"><i class="fa fa-envelope"></i></span>
        <span><b><?php echo EMAIL; ?></b><small>Email &middot; Briefs &amp; proposals</small></span>
        <i class="fa fa-angle-right rp-mail-arrow"></i>
      </a>
    </div>

    <div class="rp-right">
      <h2 id="rpTitle">Start A Project</h2>
      <p class="rp-sub">The more you tell us, the sharper the first reply.</p>

      <form class="rp-form  " method="post" data-recaptcha="<?php echo GOOGLE_RECAPTCHA_SITE_KEY; ?>" novalidate>
        <input type="hidden" name="url" value="">
        <input type="hidden" name="domain" value="">
        <input type="hidden" name="subject" value="">

        <div class="rp-grid">
          <div class="rp-field rp-full">
            <label for="rpName">Your name <em>*</em></label>
            <input id="rpName" type="text" name="cn" required>
          </div>
          <div class="rp-field rp-full">
            <label for="rpEmail">Email Address <em>*</em></label>
            <input id="rpEmail" type="email" name="em" required>
          </div>
          <div class="rp-field rp-full">
            <label for="rpPhone">Phone Number <em>*</em></label>
            <input id="rpPhone" type="tel" name="pn" required>
          </div>
         
          <div class="rp-field rp-full">
            <label for="rpMsg">Tell us about the project <em>*</em></label>
            <textarea id="rpMsg" name="msg" required></textarea>
          </div>
        </div>

        <div class="rp-notes">
          <p><i class="fa fa-lock"></i>Your idea is protected by our Non Disclosure Agreement</p>
          <p><i class="far fa-clock"></i>In just 60 seconds you will get a response from our team</p>
        </div>

        <button type="submit" class="rp-submit">Send enquiry <i class="fa fa-arrow-right"></i></button>
        <div class="loader"><img src="/loader.gif" alt="Loading"></div>
        <div class="success"></div>
        <div class="error"></div>
      </form>
    </div>
  </div>
</div>

<script>
(function () {
  var DELAY = 10000; // 10 seconds
  var pop = document.getElementById('rpPopup');
  if (!pop) return;
  var form = pop.querySelector('.rp-form');

  // Hidden fields (form_submission.js inhe bhejta hai)
  form.querySelector('[name="url"]').value = location.href;
  form.querySelector('[name="domain"]').value = location.hostname;
  form.querySelector('[name="subject"]').value = 'Start A Project Popup (' + location.hostname + ')';

  // "Select" placeholder grey, option chunne ke baad dark
  pop.querySelectorAll('select').forEach(function (s) {
    s.addEventListener('change', function () { s.classList.toggle('rp-empty', !s.value); });
  });

  var shown = false;
  function open() {
    shown = true;
    pop.classList.add('is-open');
    pop.setAttribute('aria-hidden', 'false');
    document.body.classList.add('rp-lock');
  }
  function autoOpen() {
    if (shown) return; // CTA se pehle hi khul chuka ho to dobara na khole
    // Agar user page ke kisi form mein type kar raha ho to beech mein na khole
    var a = document.activeElement;
    if (a && /INPUT|TEXTAREA|SELECT/.test(a.tagName)) return;
    open();
  }
  function close() {
    pop.classList.remove('is-open');
    pop.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('rp-lock');
  }

  document.getElementById('rpClose').addEventListener('click', close);
  pop.addEventListener('click', function (e) { if (e.target === pop) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && pop.classList.contains('is-open')) close(); });

  // Sare CTAs popup kholte hain (phone / email links ke ilawa)
  var BUTTONS = '.btn, .rm-btn, .ios-btn, .dsb-btn, .wc-btn, .ct-btn, .ind-btn, .order_now';
  function isCta(el) {
    if (el.hasAttribute('data-rp-open')) return true;
    if (el.tagName !== 'A' || pop.contains(el)) return false;
    var href = (el.getAttribute('href') || '').trim();
    if (/^(tel:|mailto:|sms:|https?:\/\/(wa\.me|api\.whatsapp))/i.test(href)) return false;
    // Menu aur footer ke links normal navigation rahenge
    if (el.closest('nav, footer, .nav-link')) return false;
    // Contact page ya page ke contact form ki taraf jane wale links
    if (/^(https?:\/\/(www\.)?raptormobileapps\.com)?\/?contact(-us)?(\.php)?\/?([?#].*)?$/i.test(href)) return true;
    if (/^#contact(-form)?$/i.test(href)) return true;
    // Purane "Start Project" modal wale buttons
    if (/^#(modalform|popupModal)$/.test(el.getAttribute('data-target') || el.getAttribute('data-bs-target') || '')) return true;
    if (!el.matches(BUTTONS)) return false;
    // Industry panel ke CTA buttons
    if (el.matches('.ind-btn')) return true;
    // Khali link wale buttons (filter pills ke ilawa)
    return !el.matches('.btn-outline-secondary, .btn-pri, .btn-def') && /^(|#|javascript:.*)$/i.test(href) &&
      !el.getAttribute('data-target') && !el.getAttribute('data-bs-target');
  }

  // Capture phase: purane modal / smooth-scroll handlers se pehle chale
  document.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('a, [data-rp-open]');
    if (!el || e.ctrlKey || e.metaKey || e.shiftKey || !isCta(el)) return;
    e.preventDefault();
    e.stopPropagation();
    open();
  }, true);

  setTimeout(autoOpen, DELAY);
})();
</script>
