<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <?php
    $siteurl = "https://raptormobileapps.com/payment/secure-payment/";
    $fullpageurl = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $pageurl   = "https://$_SERVER[HTTP_HOST]";
    $ip_address = (isset($_SERVER["HTTP_CF_CONNECTING_IP"])?$_SERVER["HTTP_CF_CONNECTING_IP"]:$_SERVER['REMOTE_ADDR']);
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="<?php echo $siteurl; ?>assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $siteurl; ?>assets/css/style-web.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $siteurl; ?>assets/css/responsive.css">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>Secure Payment | raptormobileapps </title>
    <script src="<?php echo $siteurl; ?>assets/js/countries.js"></script>
    <?php 
        $currencySymbol = '$';
        if($_REQUEST['currency']=='EUR')
        {
            $currencySymbol = '€'; 
        }
        if($_REQUEST['currency']=='GBP')
        {
            $currencySymbol = '£'; 
        }
    ?>
    <script type='text/javascript'>
    window.__lo_site_id = 246305;
    
    (function() {
    	var wa = document.createElement('script'); wa.type = 'text/javascript'; wa.async = true;
    	wa.src = 'https://d10lpsik1i8c69.cloudfront.net/w.js';
    	var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(wa, s);
      })();
    </script>  
</head>
<style>
.stripe-button-el span{
    background: none !important;
    box-shadow: unset !important;
}
</style>
<body>

<header>
    <div class="top">
        <div class="container">
            <div class="w-50 w-sm-50 offset-sm-3">
                <div class="row">
                    <div class="col-md-4 my-1 col-12">
                        <a href="<?php echo $siteurl; ?>" class="logo"><img src="https://raptormobileapps.com/assets/front/images/header-logo.png" alt=""></a>
                    </div>
                    <div class="col-md-3 offset-md-1 my-1 col-6">
                        <ul class="info">
                            <li class="chat">
                                <img src="<?php echo $siteurl; ?>assets/images/chat-icon.webp" alt="">
                                <a href="javascript:" class="chat">Live Chat</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 my-1 col-6">
                        <ul class="info">
                            <li class="tel">
                                <img src="<?php echo $siteurl; ?>assets/images/tel-icon.webp" alt="">
                                <a href="tel:866-824-4890">866-824-4890</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="step-two">
    <div class="container">
        <div class="pay-wrapper">
            <div class="head">
                <h4>Total Payable</h4>
                <h5><?php echo $currencySymbol; ?> <?php echo $_REQUEST['amount']; ?></h5>
            </div>
            
            <?php if(isset($_SESSION['error_found']) && $_SESSION['error_found'] == true){ ?>
            <div class="errors">
                <?php foreach ($_SESSION['errors_list'] as $value): ?>
                    <ul>
                        <li><?php echo $value ?></li>
                    </ul>
                <?php endforeach ?>
            </div>
            <?php }  ?>
            
            <h6>Pay with card <img src="<?php echo $siteurl ?>assets/images/pay-card.png" alt=""></h6>
        <div class="form-wrapper">
            <form action="checkout-charge.php" method="post" class="payment-form">
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" class="form-control" placeholder="Name on Card" required name="customer_name" value="">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" class="form-control" placeholder="Email Address" required name="customer_email" value="">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" class="form-control" placeholder="Address" required="required" name="address" >
                    </div>
                </div>
               
                <div class="row">
                    <div class="col-md-8">
                         <select class="form-control" required onchange="print_state('state',this.selectedIndex);" id="country" name="country"></select>
                        <script language="javascript">print_country("country");</script>
                    </div>
                    <div class="col-md-4">
                       
                        <input placeholder="City" class="form-control" required="required" name="city" type="text" >
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                       
                        
                        <select required name="state" id="state" class="form-control">
                            <option selected>Select State</option>
                        </select>
                        
                    </div>
                    <div class="col-md-4">
                   
                        <input placeholder="Zip" name="zip" type="text" class="form-control" />
                    </div>
                </div>
                <script
                src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                data-key="pk_live_51LihG8Km3cKmmtO7NSj5BeXhfHS1p4dXj86CsNMtnOTpgyaon0YGrKnkHb2gDgtsO4j3RpsnecbWdqcxujZvPikT00DsnQmQ5g"
                data-amount=<?php echo str_replace(",","",$_GET["amount"]) * 100?>
                data-name="<?php echo $_GET["brand"]?>"
                data-description="<?php echo $_GET["brand"]?>"
                data-currency="usd"
                data-locale="auto">
                </script>
                                         <input type="hidden" name="id" value="" />
									    <input type="hidden" name="currency" value="<?php echo $_REQUEST['currency']; ?>" />
									    <input type="hidden" name="brand" value="raptormobileapps" />
										<input type="hidden" name="amount" value="<?php echo $_REQUEST['amount']; ?>" />
										<input type="hidden" name="description" value="<?php echo $_REQUEST['description']; ?>" /> 
										<input type="hidden" name="merchant_id" value="7" /> 
										<input type="hidden" name="created_at" value="<?php date_default_timezone_set('Asia/Karachi'); echo date('d-m-y h:i:s');?>" /> 
										<input type="hidden" name="updated_at" value="<?php date_default_timezone_set('Asia/Karachi'); echo date('d-m-y h:i:s');?>" /> 
                                        <!-- <button type="submit" class="paynow-btn">Pay Now</button> -->
                                        <button type="button" class="paynow-btn-2" readonly="readonly" style="display:none;background: rgb(15, 218, 143); box-shadow: rgb(8, 162, 106) 0px 4px;">Processing... Please Wait...</button>
            </form>
 
        </div>
        </div>
        <div class="master">
            <img src="<?php echo $siteurl ?>assets/images/master.jpg" alt="">
        </div>
    </div>
</section>

<script type="text/javascript" src="<?php echo $siteurl; ?>assets/js/libs.js"></script>
<script type="text/javascript" src="<?php echo $siteurl; ?>assets/js/functions.js"></script>
<script src="https://raptormobileapps.com/chat.js"></script>

<script type="text/javascript" src="//cdn.callrail.com/companies/844259917/51c70eb34b8caa78ef21/12/swap.js"></script>
<script>
    $('body').on('submit','.payment-form',function(e){
        $('.paynow-btn').hide();
        $('.paynow-btn-2').show();
    });
    
    $(document).ready( function(){
        $('.chat').click( function(){
            $zopim.livechat.window.toggle();
        });
    });
       
</script>
</body>
</html>