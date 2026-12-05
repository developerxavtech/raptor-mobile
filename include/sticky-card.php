<?php
/* Sticky consultation card: shuru mein hidden, 10% scroll ke baad show. Button "Start A Project" popup kholta hai. */
if (basename($_SERVER['SCRIPT_NAME']) === 'thankyou.php') { return; }
?>
<style>
.rs-card{position:fixed;left:50%;bottom:15px;z-index:1040;display:flex;align-items:center;gap:14px;width:max-content;max-width:calc(100% - 20px);padding:14px 12px 14px 18px;border-radius:10px;background:#14193a;color:#fff;font-family:"Poppins",sans-serif;box-shadow:0 24px 60px -20px rgba(11,15,38,.65);transform:translate(-50%,40px);opacity:0;visibility:hidden;pointer-events:none;transition:opacity .4s ease,transform .4s ease,visibility .4s ease}
.rs-card.is-visible{transform:translate(-50%,0);opacity:1;visibility:visible;pointer-events:auto}
.rs-card.is-dismissed{display:none}
.rs-copy{min-width:0}
.rs-copy b{display:block;font-size:15px;font-weight:700;line-height:1.4;color:#fff}
.rs-copy span{display:block;margin-top:3px;font-size:13px;line-height:1.55;color:#b9c3e8}
.rs-btn{flex:none;border:0;border-radius:40px;padding:10px 22px;font-size:15px;font-weight:600;font-family:inherit;color:#fff;cursor:pointer;background:linear-gradient(90deg,#2897fc 0,#365bed 100%);transition:filter .2s}
.rs-btn:hover{filter:brightness(1.1)}
.rs-btn i{margin-left:8px;font-size:12px}
.rs-x{flex:none;width:36px;height:36px;display:grid;place-items:center;padding:0;border:0;background:transparent;color:#b9c3e8;font-size:22px;line-height:1;cursor:pointer}
.rs-x:hover{color:#fff}
@media (max-width:767px){
  .rs-card{bottom:10px;width:calc(100% - 20px);flex-wrap:wrap;gap:10px;padding:12px 14px}
  .rs-copy{flex:1 1 100%;padding-right:30px}
  .rs-x{position:absolute;top:4px;right:4px}
}
</style>

<div class="rs-card" id="rsCard" role="region" aria-label="Free app consultation offer">
  <div class="rs-copy">
    <b>Get a Free App Consultation</b>
    <span>Have an app idea? Let's help you design, build<br>and launch it on iOS and Android.</span>
  </div>
  <button type="button" class="rs-btn" data-rp-open>Book your free call<i class="fa fa-arrow-right"></i></button>
  <button type="button" class="rs-x" aria-label="Dismiss">&times;</button>
</div>

<script>
(function () {
  var card = document.getElementById('rsCard');
  if (!card) return;
  var THRESHOLD = 0.10; // 10% scroll ke baad show

  function onScroll() {
    var doc = document.documentElement;
    var scrollable = doc.scrollHeight - window.innerHeight;
    var percent = scrollable > 0 ? (window.scrollY || doc.scrollTop) / scrollable : 0;
    card.classList.toggle('is-visible', percent >= THRESHOLD);
  }

  // Sirf is page view ke liye band; agle page / reload pe phir aayega
  card.querySelector('.rs-x').addEventListener('click', function () {
    card.classList.add('is-dismissed');
  });

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();
})();
</script>
