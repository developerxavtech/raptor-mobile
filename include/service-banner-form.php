<div class="main-form">
    <div class="form-box">
        <div class="discount form-header">
            <p>GET A FREE QUOTE</p>
            <p>Discuss your app idea with our consultants</p>
        </div>
        <form method="post" class="form_submission" data-recaptcha="<?php echo GOOGLE_RECAPTCHA_SITE_KEY; ?>">
          	<input type="hidden" name="url" value='<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>'>
            <input type="hidden" name="domain" value="<?php echo $_SERVER['SERVER_NAME']; ?>">
            <input type="hidden" name="subject" value="Footer Form (<?php echo $_SERVER['SERVER_NAME']; ?>)">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="text" name="cn" class="form-control" placeholder="First Name" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="email" name="em" class="form-control" placeholder="Email" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="tel" id="phone" name="pn" class="form-control" data-validation="number" placeholder="Phone" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <textarea class="form-control header_message" name="msg" placeholder="Message"></textarea>
            </div>
            <div class="form-group agre-buton ">
                <button type="submit" name="send_data" class="btn custom-btn1 ">Submit</button>
              	<div class="loader">
                   	<img src="/loader.gif">
                </div>
                <div class="success"></div>
                <div class="error"></div>
            </div>
        </form>
    </div>
</div>