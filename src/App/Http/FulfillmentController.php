<?php

declare(strict_types=1);

namespace App\Http;

use App\Data\JsonBuyer;
use App\Data\JsonOrder;
use App\ShippingServiceInterface;

final class FulfillmentController
{
    public function __construct(
        private ShippingServiceInterface $shippingService,
        private string $projectRoot
    ) {}

    public function fulfillOrder(): Response
    {
        $orderPath = $this->projectRoot . '/mock/order.json';
        $buyerPath = $this->projectRoot . '/mock/buyer.json';

        if (!is_file($orderPath) || !is_file($buyerPath)) {
            return Response::json(['error' => 'Order or buyer data not found'], 500);
        }

        try {
            $orderData = json_decode(
                file_get_contents($orderPath) ?: '',
                true,
                512,
                JSON_THROW_ON_ERROR
            );
            $buyerData = json_decode(
                file_get_contents($buyerPath) ?: '',
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $exception) {
            return Response::json(['error' => 'Invalid JSON payload: ' . $exception->getMessage()], 500);
        }

        $order = JsonOrder::fromArray($orderData);
        $buyer = JsonBuyer::fromArray($buyerData);

        $trackingNumber = $this->shippingService->ship($order, $buyer);

        return Response::json([
            'order_id'        => $order->getId(),
            'tracking_number' => $trackingNumber,
        ]);
    }
}

