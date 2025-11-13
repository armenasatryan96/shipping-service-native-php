<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Http\FulfillmentController;
use App\Http\Response;
use App\Http\Router;
use App\Shipping\Fba\AmazonFbaShippingService;
use App\Shipping\Fba\MockFbaOutboundApi;
use App\Shipping\Fba\SpApiFbaFulfillmentClient;

$router = new Router();

$mockApi = new MockFbaOutboundApi();
$fbaClient = new SpApiFbaFulfillmentClient($mockApi);
$shippingService = new AmazonFbaShippingService($fbaClient);
$fulfillmentController = new FulfillmentController($shippingService, dirname(__DIR__));

require dirname(__DIR__) . '/routes.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router->dispatch($method, $path);
