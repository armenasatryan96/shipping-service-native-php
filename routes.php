<?php

use App\Http\FulfillmentController;
use App\Http\Response;
use App\Http\Router;

/** @var Router $router */
/** @var FulfillmentController $fulfillmentController */

$router->get('/', static fn (): Response => Response::text("✅ OK\n"));
$router->post('/fulfill-order', [$fulfillmentController, 'fulfillOrder']);

