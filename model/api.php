<?php

$USE_NGROK = false;

define('LOCAL_URL','localhost/escolares');
define('NGROK_URL','https://replay-sandblast-encode.ngrok-free.dev/escolares');

$API_BASE_URL = $USE_NGROK ? NGROK_URL : LOCAL_URL;

?>