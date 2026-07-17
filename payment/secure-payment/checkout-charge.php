<?php
    include("./config.php");

    $token = $_POST["stripeToken"];
    $contact_name = $_POST["customer_name"];
    $token_card_type = $_POST["stripeTokenType"];
    // $phone           = $_POST["phone"];
    $email           = $_POST["customer_email"];
    // $address         = $_POST["address"];
    $amount          = $_POST["amount"]; 
    // $desc            = $_POST["product_name"];
    $charge = \Stripe\Charge::create([
      "amount" => str_replace(",","",$amount) * 100,
      "currency" => 'USD',
      "description"=>$desc,
      "source"=> $token,
    ]);

    if($charge){
      header("Location:success.php?amount=$amount");
    }else{
      header("Location:error.php");
    }
?>