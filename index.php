<?php

require_once __DIR__.'/vendor/autoload.php';

use App\MixinConsumer;

$consumer = new MixinConsumer;
echo $consumer->greet();
