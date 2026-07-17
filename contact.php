<?php include 'include/header.php'; ?>
<section class="contact-bnr-sec">
    <div class="container">
        <div class="row">
            <div class="col-sm-7">
                <div class="cntct-bnr-txt">
                    <h1 class="bold">Reshape Your Brand<br><span>with Innovative</span> <br>Apps Today</h1>
                    <p><?php echo WEBSITE_NAME; ?> has changed the course of many American companies by offering the best mobile app solutions. We are committed to providing your business and customers with useful digital solutions. Businesses wishing to improve their services to suit the needs of the digital age frequently refer to us because of our customer-centric philosophy.</p>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="cntct-bnr-side-img">
                    <img src="assets/images/contact-pg/cntct-bnr-side-img.png">
                </div>
            </div>
        </div>
    </div>
</section>
</header>
<section class="contact-form-sec contactfrom">
    <div class="container">
        <div class="row">
            <div class="col-sm-5">
                <div class="form-lft-col">
                    <h4>Looking for a Responsive Application?</h4>
                    <h2>We provide your brands and customers with a true application experience that meets their needs.</h2>
                </div>
            </div>
            <div class="offset-1 col-sm-6">
                <div class="cntct-col-form formwrp">
                    <form class="form_submission" method="post" data-recaptcha="<?php echo GOOGLE_RECAPTCHA_SITE_KEY; ?>">
                        <input type="hidden" name="url" value='<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>'>
                        <input type="hidden" name="domain" value="<?php echo $_SERVER['SERVER_NAME']; ?>">
                        <input type="hidden" name="subject" value="Contact Form (<?php echo $_SERVER['SERVER_NAME']; ?>)">
                        <input type="hidden" name="msg" value="No Message">
                        <div class="txtwrp">
                            <span>Your Idea. Our Execution & Support</span>
                            <h4>Start a new chapter of your business with modern and responsive apps</h4>
                            <div class="lablewrp">
                                <input type="text" name="cn" placeholder="FULL NAME" required>
                            </div>
                            <div class="lablewrp">
                                <input type="email" name="em" placeholder="Email" required>
                            </div>
                            <div class="lablewrp">
                                <input type="text" class="phone-country" name="pn" placeholder="Phone No" required>
                            </div>
                            <div class="lablewrp">
                                <i class="fa fa-sort-desc" aria-hidden="true"></i>
                                <select name="Service" id="package_id" class="package_id" data-name="Service">
                                    <option value>I Am Interested In</option>
                                    <option value="App Development">App Development</option>
                                    <option value="Game Development">Game Development</option>
                                    <option value="Web & Portal Development">Web & Portal Development</option>
                                    <option value="Wearables">Wearables</option>
                                    <option value="Design Services">Design Services</option>
                                    <option value="Video Animation">Video Animation</option>
                                </select>
                            </div>
                            <div class="budget-wrap">
                                <div class="budget">
                                    <div class="header sticky">
                                        <div class="title clearfix">Set your budget!
                                            <span class="pull-right" id="pull-right">US</span>
                                            <input type="hidden" name="rangeVal" value id="rangeVal" data-name="Budget">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <input type="range" id="r3" name="Package" value="30000" step="5000" min="15000" max="200000" data-rangeslider data-name="Budget Price">
                                    </div>
                                    <div class="footer clearfix">
                                        <div class="pull-right">
                                            <a href="javascript:void(0)" class="btn btn-def">Back</a>
                                            <a href="javascript:void(0)" class="btn btn-pri">Next</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" name="checkpolicy" id="exampleCheck1">
                                <label for="exampleCheck1" class="form-check-label">By submitting your contact details, you agree to receive calls and text messages from our team for purposes related to your inquiry. These communications may include, but are not limited to, responses to your questions, follow-up information, and updates regarding our services. Standard messaging and data rates may apply. You may opt out of these communications at any time by following the instructions provided in the messages or contacting us directly.For more details, please review our <a href="privacy&policy" class="text-black" style="   font-weight: 800;color: black;"   > Privacy Policy.</a></label>
                            </div>
                            <div class="lablewrp">
                                <input type="submit" class="btnm" name="send_data" value="Book an Appointment">
                                <div class="loader">
                                    <img src="loader.gif">
                                </div>
                                <div class="success"></div>
                                <div class="error"></div>
                            </div>
                        </div>
                    </form>
                    <div class="col-sm-12">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'include/footer-above-cta.php'; ?>
<?php include 'include/footer.php'; ?>