<?php

declare(strict_types=1);

use App\CliApp\CliApp;

const ROOT_DIR = __DIR__;

require_once ROOT_DIR . '/vendor/autoload.php';

$app = new CliApp();
$app->run();