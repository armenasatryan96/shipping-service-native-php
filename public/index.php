<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Data\JsonOrder;
use App\Data\JsonBuyer;
use App\Shipping\Fba\AmazonFbaShippingService;
use App\Shipping\Fba\MockFbaOutboundApi;
use App\Shipping\Fba\SpApiFbaFulfillmentClient;

// Load fixtures provided in the assignment (order + buyer).
$orderData = json_decode(file_get_contents(__DIR__ . '/../mock/order.json'), true, 512, JSON_THROW_ON_ERROR);
$buyerData = json_decode(file_get_contents(__DIR__ . '/../mock/buyer.json'), true, 512, JSON_THROW_ON_ERROR);

$order = JsonOrder::fromArray($orderData);
$buyer = JsonBuyer::fromArray($buyerData);

// For local/demo runs we wire a mock SP-API client that never talks to Amazon.
$mockApi = new MockFbaOutboundApi();
$fbaClient = new SpApiFbaFulfillmentClient($mockApi);

// High-level shipping service used by the rest of the application.
$shippingService = new AmazonFbaShippingService($fbaClient);

$trackingNumber = $shippingService->ship($order, $buyer);

header('Content-Type: application/json');

echo json_encode([
    'order_id'        => $order->getId(),
    'tracking_number' => $trackingNumber,
], JSON_PRETTY_PRINT);
