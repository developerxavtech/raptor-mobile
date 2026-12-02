<?php

// if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'){
//     $url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
// }else{
//     $url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
// }
// $url_components = parse_url($url);
// if($url_components['host'] == 'localhost'){
//     $servername = "localhost";
//     $username = "ue4xpevlikwgh";
//     $password = "t;lx22`l3#w1";
//     $database = "dbfmxklg2y3taf";
// }else{
//     $servername = "localhost";
//     $username = "ue4xpevlikwgh";
//     $password = "t;lx22`l3#w1";
//     $database = "dbfmxklg2y3taf";
// }

// // Create connection
// $conn = new mysqli($servername, $username, $password, $database);

// // Check connection
// if ($conn->connect_error) {
//       die("Connection failed: " . $conn->connect_error);
// }
$site_url = "https://raptormobileapps.com/";
define('ADMIN_EMAIL', 'info@raptormobileapps.com');
define('ADMIN_EMAIL_SENDER', 'developerxavtech@gmail.com');
define('ADMIN_APP_PASSWORD', 'qsvzhrwhoenccaux');
define('PHONE', '872 201 1166');
define('PHONE_HREF', 'tel:+18722011166');
define('EMAIL', 'info@raptormobileapps.com');
define('EMAIL_HREF', 'mailto:info@raptormobileapps.com');
define('CONTACT_EMAIL', 'info@raptormobileapps.com');
define('CONTACT_EMAIL_HREF', 'mailto:info@raptormobileapps.com');
define('ADDRESS', '');
define('ADDRESS_HREF', '');
define('CRM_API_TOKEN', '387072e9fa9e7910479120068d9000b202aa1b54');
define('ADDRESS_2', '');
define('WEBSITE_NAME', 'Raptor Mobile Apps');
define('WEBSITE_LINK', 'https://raptormobileapps.com/');
define('WEBSITE_NAME_PLURAL', "Raptor Mobile Apps");
define('GOOGLE_RECAPTCHA_SITE_KEY', "6LdTz8sqAAAAAF8lS0xprfSP2KLea4RoGloyPso6");
define('GOOGLE_RECAPTCHA_SECRET_KEY', "6LdTz8sqAAAAAImrpl04NFSGKJnV5kZUBP5Tmeya");


function get_client_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}