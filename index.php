<?php

use app\core\Application;

require_once __DIR__ . '/vendor/autoload.php';

$app = new Application();

$app->router->get('/', function () {
    return "Index Page";
});

$app->router->get('/contact', function () {
    return "Contact Page";
});

$app->run();
