<section class="contactfrom mad-section contact-form-bg" id="contact-form">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4">
        <div class="txtwrp section-heading text-left">
          <h2><?php echo isset($cf_title) ? $cf_title : 'Ready to Build Your Next <span class="text-accent">Success-Focused</span> Mobile App?'; ?></h2>
          <?php echo isset($cf_text) ? $cf_text : '<p>Tell us about your idea and we will help you refine it and take it to the next level.</p>'; ?>
          <ul class="contact-info">
            <li class="phone"><i class="fa fa-phone"></i><a href="tel:8722011166">872 201 1166</a></li>
            <li class="email"><i class="fa fa-envelope"></i><a href="mailto:info@raptormobileapps.com">info@raptormobileapps.com</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="formwrp"><div class="formwrap p-4">
          <form class="mad-form form_submission" method="post" data-recaptcha="6LdTz8sqAAAAAF8lS0xprfSP2KLea4RoGloyPso6">
            <input type="hidden" name="url" value="">
            <input type="hidden" name="domain" value="">
            <input type="hidden" name="subject" value="">
            <input type="hidden" name="cn" value="">

            <div class="lablewrp"><input type="text" name="first_name" placeholder="First Name *" required></div>
            <div class="lablewrp"><input type="text" name="last_name" placeholder="Last Name *" required></div>
            <div class="lablewrp"><input type="email" name="em" placeholder="Email *" required></div>
            <div class="lablewrp"><input type="tel" name="pn" placeholder="Phone *" required></div>
            <div class="lablewrp"><textarea name="msg" rows="4" placeholder="Describe your project"></textarea></div>

            <div class="lablewrp">
              <input class="btnm" type="submit" name="send_data" value="<?php echo isset($cf_btn) ? htmlspecialchars($cf_btn) : 'Submit'; ?>">
              <div class="loader"><img src="/loader.gif" alt="Loading"></div>
              <div class="success"></div>
              <div class="error"></div>
            </div>
          </form>
        </div></div>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var f = document.querySelector('#contact-form .form_submission');
  if (!f) return;

  // Hidden fields auto-fill
  f.querySelector('[name="url"]').value     = location.href;
  f.querySelector('[name="domain"]').value  = location.hostname;
  f.querySelector('[name="subject"]').value = 'Contact Form (' + location.hostname + ')';

  // First + Last name ko ek "cn" field mein jodna (JS handler cn hi bhejta hai)
  var fn = f.querySelector('[name="first_name"]');
  var ln = f.querySelector('[name="last_name"]');
  var cn = f.querySelector('[name="cn"]');
  function sync() { cn.value = (fn.value + ' ' + ln.value).trim(); }
  fn.addEventListener('input', sync);
  ln.addEventListener('input', sync);
  f.addEventListener('submit', sync, true);
})();
</script>