<?php ob_start();
$id = (isset($_POST['id'])) ? $_POST['id'] : null;
// $currency = (isset($_REQUEST['currency'])) ? $_REQUEST['currency'] : '$';
// $amount = (isset($_REQUEST['amount'])) ? $_REQUEST['amount'] : '';
$customer_name = (isset($_REQUEST['customer_name'])) ? $_REQUEST['customer_name'] : '';
$customer_email = (isset($_REQUEST['customer_email'])) ? $_REQUEST['customer_email'] : '';
$customer_phone = (isset($_REQUEST['customer_phone'])) ? $_REQUEST['customer_phone'] : '';
// $package = (isset($_REQUEST['package'])) ? $_REQUEST['package'] : '';
$font_based_logo = '';
$preferred_color_logo ='';
$icon_based_logos = '';
$preferred_font_style = '';
$preferred_look_feel = '';
$icon_based_logos = '';
$logo_style = '';
$brief_category = (isset($_REQUEST['category'])) ? $_REQUEST['category'] : '' ;

// if(isset($_SERVER['HTTP_REFERER'])) {
//     $uris = explode('/', $_SERVER['HTTP_REFERER']);
//     if(!empty($uris) && !empty($uris[3])){
//         if($uris[3] == 'logo-questionnaire'){
//             $brief_category = 'Logo Brief';
//         }
//         else if($uris[3] == 'web-questionnaire'){
//             $brief_category = 'Web Brief';
//         }
//         else if($uris[3] == 'video-questionnaire'){
//             $brief_category = 'Video Brief';
//         }
//     }
// }

if($id) {
$url = null;
// if (isset($_FILES['filepond'])){
//     $allowed_ext = array('png','jpeg','jpg','doc','docx','pdf','gif','mp4','mpeg4','avi','ppt','pptx','xls','xlsx','wmv','mkv','svg');
    
//     $email_file= $_POST['customer_email'];
//     $filepond = $_FILES['filepond'];
//     $file_user  = $filepond['name'];
//     $pathfile= getcwd();
//     $pathfile;
//     $ext = pathinfo($_FILES['filepond']['name'], PATHINFO_EXTENSION);
//     $unique_str = date('Y-m-d-H-i-s') . '_' . uniqid();
//     if(in_array($ext,$allowed_ext)){
//         $path =$pathfile. "/files/" . $unique_str.basename($email_file.$id.$file_user);
//         if (move_uploaded_file($filepond['tmp_name'], $path)) {
//             @$url .="http://";
//             $url .= $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
//             $url .="/files/";
//             $url .=$unique_str.$email_file.$id.$file_user;
//         }        
//     }
//     else{
//         $path =$pathfile. "/files/bad_files/" . $unique_str.basename($email_file.$id.$file_user);
//         if (move_uploaded_file($filepond['tmp_name'], $path)) {
//             $url ='BAD_FILE'.$unique_str.$email_file.$id.$file_user;
//         }        
//     }
// }



// website brief
$business_name = $_REQUEST['business_name'];
$business_industry = $_REQUEST['business_industry'];
$business_description = $_REQUEST['business_description'];
$competitors = $_REQUEST['competitors'];
$project_deadline = $_REQUEST['project_deadline'];
$website_style = $_REQUEST['website_style'];
$website_industry = $_REQUEST['business_industry'];

// logo brief
$business_industry = $_REQUEST['business_industry'];
$exact_logo_name = $_REQUEST['exact_logo_name'];
$slogan = $_REQUEST['slogan'];
$business_description = $_REQUEST['business_description'];

if(isset($_REQUEST['logo_style'])){
    if(!empty($_REQUEST['logo_style'])) {
        foreach($_REQUEST['logo_style'] as $check) {
                $logo_style .= $check.","; 
        }
    }
}

if(isset($_REQUEST['font_based_logo']))
{
    if(!empty($_REQUEST['font_based_logo'])) {
    foreach($_REQUEST['font_based_logo'] as $check) {
             $font_based_logo .= $check.","; 
    }
    }
}

if(isset($_REQUEST['preferred_color_logo']))
{
    if(!empty($_REQUEST['preferred_color_logo'])) {
    foreach($_REQUEST['preferred_color_logo'] as $check) {
             $preferred_color_logo .= $check.","; 
    }
    }
}

if(isset($_REQUEST['preferred_font_style']))
{
    if(!empty($_REQUEST['preferred_font_style'])) {
    foreach($_REQUEST['preferred_font_style'] as $check) {
             $preferred_font_style .= $check.","; 
    }
    }
}

if(isset($_REQUEST['preferred_look_feel']))
{
    if(!empty($_REQUEST['preferred_look_feel'])) {
    foreach($_REQUEST['preferred_look_feel'] as $check) {
             $preferred_look_feel .= $check.","; 
    }
    }
}


if(isset($_REQUEST['icon_based_logos']))
{
    if(!empty($_REQUEST['icon_based_logos'])) {
    foreach($_REQUEST['icon_based_logos'] as $check) {
             $icon_based_logos .= $check.","; 
    }
    }
}

$additional_comments = $_REQUEST['additional_comments'];

//video brief

$name_of_business = $_REQUEST['name_of_business'];
$nature_of_business = $_REQUEST['nature_of_business'];
$current_website = $_REQUEST['current_website'];
$preferred_style_video = $_REQUEST['preferred_style_video'];
$target_audience = $_REQUEST['target_audience'];
$style_theme = $_REQUEST['style_theme'];
$script_written = $_REQUEST['script_written'];
$voiceover_preference = $_REQUEST['voiceover_preference'];
$preferred_accent = $_REQUEST['preferred_accent'];
$additional_comments = $_REQUEST['additional_comments'];

$leadData = [
    'Id' => $id,
    'name' => $customer_name,
    'email' => $customer_email,
    'phone' => $customer_phone,
    'Amount' => $price,
    'Lead Amount' => $price,
    'Business Industry' => $website_industry,
    'Business Description' => $business_description,
    'Business Name' => $business_name,
    'Website Category' => $website_style,
    'Competitors' => $competitors,
    'Project Deadline' => $project_deadline,
    'File Upload' => $url,
    'Business Industry'  =>     $business_industry,
    'Logo Name'        =>       $exact_logo_name,
    'Slogan'		  =>        $slogan,
    'Business Description'  =>  $business_description,
    'Font based'    =>  $font_based_logo,
    'Color'         =>  $preferred_color_logo,
    'Font Style'    =>  $preferred_font_style,
    'Look and Feel' =>  $preferred_look_feel,
    'Icon Based'    =>   $icon_based_logos,
    'Additional Comments'   =>  $additional_comments,
    'Name of Business'  => $name_of_business,
    'Business Information' => $nature_of_business,
    'Website URL' => $current_website,
    'Video Style' => $preferred_style_video,
    'Target Audience' => $target_audience,
    'Theme' => $style_theme,
    'Script' => $script_written,
    'Voiceover Preference' => $voiceover_preference,
    'Accent' => $preferred_accent,
    'Comments' => $additional_comments,
    'Look and Feel'      => $logo_style,
    'brief_category' => $brief_category
    
];

	if($id){
	    
        $content = array(
            'lead_customer_brief_data' => json_encode($leadData),
            'lead_id' => $id,
        ); 
        
            
        $ch = curl_init();
        $curlConfig = array(
            CURLOPT_URL            => "https://logozeal.com/pockbit-crm/lead/update",
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => $content
        );
        curl_setopt_array($ch, $curlConfig);
        $result = curl_exec($ch);
        curl_close($ch);	    
    	    
	    
	    
	    
	    
	    
	    
	    
	    
		$leadData = [
			'customer_brief_data' => $leadData,
		];
		$leadData = json_encode($leadData);

		$api_url = 'http://order.logozeal.com/api/lead/'.$id.'/logostepsupdate';
		$ch = @curl_init();
		@curl_setopt($ch, CURLOPT_POST, true);
		@curl_setopt($ch, CURLOPT_POSTFIELDS, $leadData);
		@curl_setopt($ch, CURLOPT_URL, $api_url);
		@curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		@curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		@curl_setopt($ch, CURLOPT_ENCODING, '');
		$response_lead = @curl_exec($ch);
		@curl_close($ch);

		$response_lead = json_decode($response_lead);
			if(isset($response_lead->status) && $response_lead->status == 'success'){
			$id = $response_lead->id;
		}
	}

	$divert = http_build_query([
		'id'             => $id,
		'customer_email' => $customer_email,
		'customer_name'  => $customer_name,
	]);
    header('Location:https://americanwebfactory.com/?'.$divert);
    header('Location:https://americanwebfactory.com/thankyou.php?'.$divert);
    if(!empty($_REQUEST['no_payment'])){
        header('Location:https://americanwebfactory.com/thankyou.php?'.$divert);
    }
    else{
        header('Location:https://americanwebfactory.com/thankyou.php?'.$divert);
    }
}
ob_end_flush();
?>