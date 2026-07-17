<!doctype html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="https://raptormobileapps.com/assets/images/favicon.webp">
    <?php include($_SERVER['DOCUMENT_ROOT']."/include/header-scripts.php"); ?>
    <title>Thank you for your business!</title>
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
    <h2><small>PAYMENT SUCCESSFUL!</small>
    Your Response Has <br>
    Been Recorded</h2>
    <p>Thank you for sharing your ideas with our team at Raptor Mobile Apps.<br> One of our brand development consultants will be in contact <br> with you shortly to discuss your design ideas.</p>
    <a href="https://raptormobileapps.com/" class="btn btn-red">Back to homepage</a>
    </div>
    
</section>

<?php include($_SERVER['DOCUMENT_ROOT']."/include/footer-scripts.php"); ?>
<script src="https://raptormobileapps.com/chat.js"></script>

</body>
</html>

