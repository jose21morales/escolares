<?php

use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

require 'vendor/autoload.php';
require 'model/api.php';

MercadoPagoConfig::setAccessToken("APP_USR-5114975547528866-041123-9736b416269c6f6b6a1b4a30c0acfb6c-256211803");

$client = new PreferenceClient();

date_default_timezone_set('America/Mexico_City');
$externalReference = 'ORD-' . date('YmdHis') . '-' . random_int(1000, 9999);

if(!empty($_SESSION['CART'])) {
    $preference = $client->create([
        "items" => [
            [
                "id" => "DEP-0001",
                "title" => "Productos de papeleria",
                "quantity" => 1,
                "unit_price" => $total // dont must be in 0
            ]
        ],
    
        "back_urls" => [
       "success" => $API_BASE_URL . "/success.php",
       "failure" => $API_BASE_URL . "/failure.php",
       "pending" => $API_BASE_URL . "/pending.php"
        ],
    
        "auto_return" => "approved",
        "statement_descriptor" => "ESCOLARES",
        "external_reference" => $externalReference
    ]);
}


?>