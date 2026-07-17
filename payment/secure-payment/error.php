<!doctype html>
<html lang="en">
<head>
    <?php include($_SERVER['DOCUMENT_ROOT']."/inc/header-scripts.php"); ?>
    <title>Payment Unsuccessful | Logozeal</title>
    <style>
        body {
        	font-family: 'Poppins', sans-serif;
        	overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6, p, span, ul, li, a, .btn-default, textarea,label {
        	margin: 0;
        	padding: 0;
        }
        li {
        	list-style: none;
        }
        * {
        	margin: 0;
        	padding: 0;
        }
        a:hover {
        	text-decoration: none;
        }
        a:focus {
        	text-decoration: none;
        }
        button , input {
        	outline: none !important;
        }
        .thankyou-new {
            background-color: #000;
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .thankyou-new h2 {
            color: #FFF;
            text-align: center;
            font-size: 45px;
            font-weight: 600;
        }
        .thankyou-new h2 small {
            font-size: 35px;
            font-weight: 500;
            color: #d80e37;
        }
        .thankyou-new p {
            font-size: 16px;
            color: #FFF;
            text-align: center;
            margin: 15px 0px 25px 0px;
            line-height: 2;
        }
        .thankyou-new a {
            width: 200px;
            height: 55px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #d80e37;
            color: #FFF;
            text-decoration: none;
            font-size: 17px;
        }
    </style>
</head>
<body>
<section class="thankyou-new">
    <div class="container">
    <h2><small>PAYMENT UNSUCCESSFUL!</small>
    Looks like there was a problem <br>
    processing your payment.</h2>
    <p>Our apologies for the inconvenience.<br> Our technical support team will get in touch with you shortly.</p>
    <p>For immediate assistance, start a <span><strong>Live Chat</strong></span> or email us at <strong>info@raptormobileapps.com</strong></p>
    <a href="https://raptormobileapps.com/" class="btn btn-red">Back to homepage</a>
    </div>
</section>

<?php include($_SERVER['DOCUMENT_ROOT']."/inc/footer-scripts.php"); ?>
<script src="https://raptormobileapps.com/chat.js"></script>
</body>
</html>

