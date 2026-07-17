<?php ob_start(); 



if (isset($_REQUEST['send_data'])) { 



    



    require_once('xss_clean.php');



    $_REQUEST = xss_clean($_REQUEST);



    $_GET = xss_clean($_GET);



    $_POST = xss_clean($_POST);



    



    if(!empty($_REQUEST['lead_check'])){



        header('Location:https://raptormobileapps.com/thankyou.php/');



        exit;



    }



    



    if(isset($_REQUEST['customer_email']) && (strpos($_REQUEST['customer_email'], 'jonjamail.com') || strpos($_REQUEST['customer_email'], 'mail.ru')) ){



        header('Location:https://raptormobileapps.com/thankyou.php/');



        exit;



    }



    



    $name = (isset($_REQUEST['customer_name'])) ? $_REQUEST['customer_name'] : "";



    $email = (isset($_REQUEST['customer_email'])) ? $_REQUEST['customer_email'] : "";



    $phone = (isset($_REQUEST['customer_phone'])) ? $_REQUEST['customer_phone'] : "";



    // $amount = (isset($_REQUEST['lead_amount'])) ? $_REQUEST['lead_amount'] : "0";



    $msg = (isset($_REQUEST['msg'])) ? $_REQUEST['msg'] : "";



    $category = (isset($_REQUEST['category'])) ? $_REQUEST['category'] : "raptormobileapps";



   



    if($_POST['lead_package'] <> "Get Started" )



    {



        $lead_package = (isset($_REQUEST['lead_package'])) ? $_REQUEST['lead_package'] : ""; 



    }



    else



    {



        $lead_package = '';



    }







    $uris = '';



    $brief_category = '';



    if(isset($_SERVER['HTTP_REFERER'])) {



        $uris = explode('/', $_SERVER['HTTP_REFERER']);



        if(!empty($uris) && !empty($uris[3])){



            if($uris[3] == 'logo-questionnaire'){



                $brief_category = 'Logo Brief';



            }



            else if($uris[3] == 'web-questionnaire'){



                $brief_category = 'Web Brief';



            }



            else if($uris[3] == 'video-questionnaire'){



                $brief_category = 'Video Brief';



            }



        }



    }











    



    // Function to get the client IP address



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



        











    $fullpageurl = (isset($_REQUEST['fullpageurl'])) ? $_REQUEST['fullpageurl'] : "";



    $pageurl = (isset($_REQUEST['pageurl'])) ? $_REQUEST['pageurl'] : "";



    //$customer_ip =  $_SERVER['REMOTE_ADDR'];



    $customer_ip =  get_client_ip();



    



    $Data = [



		'Email'              => $email,



		'Brand'              => "raptormobileapps",



		'Description'        => $msg,



// 		'Amount'             => strval($amount),



// 		'Lead Amount'        => strval($amount),



// 		'Lead Title'         => $lead_package,



		'Last Name'          => $name,



		'Phone'              => $phone,



		'Lead Category'      => $category,



		'Currency'           => 'USD',



		'Page URL'           => $fullpageurl,



		'Website'            => $pageurl,



		'IP'                 => $customer_ip,



// 		'Package'            => $lead_package,



		'brief_category'     => $category



	];



   



   



    



    	



    $lead_source = 'Organic';



        if(!empty($fullpageurl)){



        $query = parse_url($fullpageurl);



        if(!empty($query['query'])){



            $query = strtolower($query['query']);



            if (strpos($query, 'utm_source=google') !== false) {



                $lead_source = 'Google PPC';



            }



            else if (strpos($query, 'utm_source=social') !== false) {



                $lead_source = 'Social SMM';



            }



        } 



    }



	







    $content = array(



        'brand_id' => 1,



        'lead_source' => $lead_source,



        'lead_name' => $name,



        'lead_email' => $email,



        'lead_phone' => $phone,



        'lead_message' => $msg,



        // 'lead_amount' => strval($amount),



        'lead_category' => $category,



        'lead_customer_data' => json_encode($Data),



        'lead_customer_brief_data' => '',



        'lead_payment_details' => '',



        'lead_ip_address' => $customer_ip,



    ); 



    



        



    $ch = curl_init();



    $curlConfig = array(



        CURLOPT_URL            => "https://logozeal.com/pockbit-crm/lead/create",



        CURLOPT_POST           => true,



        CURLOPT_RETURNTRANSFER => true,



        CURLOPT_POSTFIELDS     => $content



    );



    curl_setopt_array($ch, $curlConfig);



    $result = curl_exec($ch);



    curl_close($ch);



    



	



    



    







    $message  = 'Name: ' . $name."\r\n\r\n"; 



    $message .= 'Email: ' . $email."\r\n\r\n"; 



    $message .= 'Phone: ' . $phone."\r\n\r\n"; 



    $message .= 'Message: ' . $msg."\r\n\r\n"; 



    $message .= 'Page URL: ' . $fullpageurl."\r\n\r\n"; 



    $message .= 'Website: ' . $pageurl."\r\n\r\n"; 



    $message .= 'IP: ' . $customer_ip."\r\n\r\n"; 



    



     



   



    $subject = "Lead - raptormobileapps.com";



    $to = 'info@raptormobileapps.com'; 



    $headers = "From: info@raptormobileapps.com";



    $success = mail($to, $subject, $message, $headers);



 



 



	$Data = json_encode($Data);







	$api_url = 'https://order.logozeal.com/api/lead/create';



	$ch = curl_init();



	curl_setopt($ch, CURLOPT_POST, true);



	curl_setopt($ch, CURLOPT_POSTFIELDS, $Data);



	curl_setopt($ch, CURLOPT_URL, $api_url);



	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));



	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



	curl_setopt($ch, CURLOPT_ENCODING, '');



	$response_lead = curl_exec($ch);



   	curl_close($ch);



        



	$response_lead = json_decode($response_lead);



    



    //print_r($response_lead);exit;



	



	if(isset($response_lead->status) && $response_lead->status == 'success'){



		$leadId = $response_lead->id;



		



	$subject = "Welcome to raptormobileapps";



    $to = $email; 



    $headers = "From: info@raptormobileapps.com";



    



    $message = 'Valued Customer,







Welcome on board! 







It is our pleasure to have you on our side. 



                



We look forward to doing some great work with you and establishing a rock solid relationship.



                



Our Motto: Your Dreams are Worth the Effort



                



Sincerely,



Team raptormobileapps



866-824-4890



info@raptormobileapps.com';



    



    $success = mail($to, $subject, $message, $headers);	



		



	}







    	$divert = http_build_query([



				'id'             => $leadId,



				'customer_email' => $email,



				'customer_name'  => $name



			]);







     



    if(($category=="" || $category=="logo-design") && $amount>0)



    {



        header('Location:https://raptormobileapps.com/logo-questionnaire/?'.$divert);



    }



    else if($category=="website-design" && $amount>0)



    {



       header('Location:https://raptormobileapps.com/web-questionnaire/?'.$divert);  



    }



    else if($category=="video-animation" && $amount>0)



    {



      header('Location:https://raptormobileapps.com/video-questionnaire/?'.$divert);  



    }



    else if($category=="digital-marketing" && $amount>0)



    {



      header('Location:https://raptormobileapps.com/payment/secure-payment/?'.$divert);  



    }



    else if($category=="illustration" && $amount>0)



    {



      header('Location:https://raptormobileapps.com/payment/secure-payment/?'.$divert);  



    }



    else



    {



        header('Location:https://raptormobileapps.com/thankyou.php/?'.$divert);



    }



}



ob_end_flush();



?>