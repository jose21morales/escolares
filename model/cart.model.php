<?php

use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

require 'vendor/autoload.php';

MercadoPagoConfig::setAccessToken("APP_USR-5114975547528866-041123-9736b416269c6f6b6a1b4a30c0acfb6c-256211803");

$client = new PreferenceClient();

$preference = $client->create([
    "items" => [
        [
            "id" => "DEP-0001",
            "title" => "Curso JavaScript Desde Cero",
            "quantity" => 1,
            "unit_price" => $total // dont must be in 0
        ]
    ],

    "back_urls" => [
   "success" => "https://example.com/success.php",
   "failure" => "https://example.com/success.php",
   "pending" => "https://example.com/success.php"
    ],

    "auto_return" => "approved",
    "statement_descriptor" => "ENIGMA",
    "external_reference" => "CDP001"
]);

?>