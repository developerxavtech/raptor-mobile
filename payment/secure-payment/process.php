<?php session_start();


include("./config.php");

    //   echo $_SERVER["REQUEST_METHOD"] ; die;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	


  $error = null;
  $_SESSION['error_found'] = false;
  $_SESSION['charge_success'] = false;
  
//   echo $_SERVER["REQUEST_METHOD"] ; die;

  $amount = (isset($_POST["amount"])) ? $_POST["amount"] : null;
  $currency = (isset($_POST["currency"])) ? $_POST["currency"] : null;
  $brand = (isset($_POST["brand"])) ? $_POST["brand"] : null;
  $description = (isset($_POST["description"])) ? $_POST["description"] : 'Logo';
  $full_name = (isset($_POST["customer_name"])) ? $_POST["customer_name"] : null;
  $email = (isset($_POST["customer_email"])) ? $_POST["customer_email"] : null;
  $cc = (isset($_POST["credit_card"])) ? $_POST["credit_card"] : null;
  $exp_month = (isset($_POST["exp_month"])) ? $_POST["exp_month"] : null;
  $exp_year = (isset($_POST["exp_year"])) ? $_POST["exp_year"] : null;
  $cvc = (isset($_POST["cvc"])) ? $_POST["cvc"] : null;
  $address = (isset($_POST["address"])) ? $_POST["address"] : null;
  $country = (isset($_POST["country"])) ? $_POST["country"] : null;
  $state = (isset($_POST["state"])) ? $_POST["state"] : null;
  $city = (isset($_POST["city"])) ? $_POST["city"] : null;
  $zip = (isset($_POST["zip"])) ? $_POST["zip"] : null;
  $merchant_id = (isset($_POST["merchant_id"])) ? $_POST["merchant_id"] : null;

  $ip_address = getRealIpAddr();
  $_POST['ip_address'] = $ip_address;

  if (empty($email)) {
  	$_SESSION['error_found'] = true;
    $error[] = "Email is required";
  }
  if (empty($full_name)) {
	$_SESSION['error_found'] = true;
    $error[] = "Name is required";
  }
  if (empty($amount)) {
	$_SESSION['error_found'] = true;
    $error[] = "Amount is required";
  }
  if (empty($currency)) {
	$_SESSION['error_found'] = true;
    $error[] = "Currency is required";
  }
  if (empty($brand)) {
	$_SESSION['error_found'] = true;
    $error[] = "Brand is required";
  }
  if (empty($currency)) {

	$_SESSION['error_found'] = true;
    $error[] = "Currency is required";
  }
  
  if (empty($cc)) {
	$_SESSION['error_found'] = true;
    $error[] = "Card Number is required";
  }
  if (empty($exp_month)) {
	$_SESSION['error_found'] = true;
    $error[] = "Card Expiry Month is required";
  }
  if (empty($exp_year)) {
	$_SESSION['error_found'] = true;
    $error[] = "Card Expiry Year is required";
  }
  if (empty($cvc)) {
	$_SESSION['error_found'] = true;
    $error[] = "Card Security Code is required";
  }


  if($_SESSION['error_found'] == true){
	$_SESSION['card_000_data'] = $_POST;
  	$_SESSION['errors_list'] = $error;
  	 header("Location: {$_SERVER["HTTP_REFERER"]}");
  } 

  $apiUrl = 'https://order.logozeal.com';

  $client = new GuzzleHttp\Client(['base_uri' => $apiUrl]);

  $merchant_url_base = '/api/payment/';
  $merchant_url =  $merchant_url_base.'card-payment';
  
  
  $response = $client->post($merchant_url, [
    'headers' => ['Content-Type' => 'application/json'],
    'body' => json_encode($_POST)
  ]);
  
  
  
  
  $responseData = $response->getBody()->getContents();
  $responseData = json_decode($responseData);
  
  if(isset($responseData->success)){

    if($responseData->success == 'false'){
 
        $_SESSION['error_found'] = true;

        if($_SESSION['error_found'] == true){
        $_SESSION['card_000_data'] = $_POST;
        $_SESSION['errors_list'] = [$responseData->error];
        header("Location:  https://americanwebfactory.com/payment/secure-payment/payment-failed/?error=".$_SESSION['errors_list'][0].'&url='.urlencode($_SERVER['HTTP_REFERER']));

      } 

    } else {

      $_SESSION['error_found'] = false;
      $_SESSION['charge_success'] = true;
      $_SESSION['data'] = [$responseData];
      if($responseData->charge_status == 'succeeded'){
        $divert = [
              'status'=>$responseData->charge_status,
              'name'=>$responseData->data->name,
              'charge_id'=>$responseData->data->charge_id,
              'charge_amount'=>$responseData->data->amount,
        ];  
        $divert = http_build_query($divert);
        header("Location: https://americanwebfactory.com/payment/secure-payment/payment-success/?".$divert);

      } else {

         $divert = [
              'status'=>$responseData->charge_status,
              'name'=>$responseData->data->name,
              'charge_id'=>$responseData->data->charge_id,
        ];  
        $divert = http_build_query($divert);
        header("Location: https://americanwebfactory.com/payment/secure-payment/payment-failed/?".$divert);

      }

    }


  } else {

      $_SESSION['error_found'] = true;
      $_SESSION['errors_list'] = ['Internal Server Error!'];
      header("Location: {$_SERVER["HTTP_REFERER"]}");
  }



}

function getRealIpAddr(){
	if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
	{
	  $ip=$_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
	{
	  $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
	} else
	{
	  $ip=$_SERVER['REMOTE_ADDR'];
	}
	return $ip;
}

?>