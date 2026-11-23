<?php

use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

require 'vendor/autoload.php';

MercadoPagoConfig::setAccessToken("APP_USR-1729014926420054-041123-6cdcb7eb5024f78ac8bffa0d057bf447-3258945574");

$client = new PreferenceClient();
$total = 20;

$preference = $client->create([
    "items" => [
        [
            "id" => "DEP-0001",
            "title" => "Curso JavaScript Desde Cero",
            "quantity" => 1,
            "unit_price" => $total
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
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>
<body>
                <div id="wallet_container"></div>
                <script src="https://sdk.mercadopago.com/js/v2"></script>
                <script>
                   const mp = new MercadoPago('APP_USR-1f64c041-39c1-4865-8b21-a9e6586a10fa', {
                       locale: 'es-MX'
                   });

                   mp.bricks().create("wallet","wallet_container", {
                       initialization: {
                           preferenceId: '<?php echo $preference->id; ?>',
                           redirectMode: 'modal'
                           //redirectMode: 'self'
                           //redirectMode: 'blank'
                       },
                       customization: {
                        texts: {
                            action: 'buy',
                            valueProp: 'security_details'
                            //valueProp: 'security_safety'
                        }
                       }
                   })
                </script>
</body>
</html>