<?php
    require_once "stripe-php-master/init.php";

    $stripeDetails = array(
        "secretKey" => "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",
        "publishableKey" => "pk_live_51LihG8Km3cKmmtO7NSj5BeXhfHS1p4dXj86CsNMtnOTpgyaon0YGrKnkHb2gDgtsO4j3RpsnecbWdqcxujZvPikT00DsnQmQ5g"
    );

    \Stripe\Stripe::setApiKey($stripeDetails["secretKey"]);
?>