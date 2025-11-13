<?php

namespace App\Shipping\Fba;

use App\Entity\AbstractOrder;
use App\Entity\BuyerInterface;
use App\ShippingServiceInterface;

/**
 * Concrete implementation of ShippingServiceInterface that delegates to
 * an FBA fulfillment client.
 */
class AmazonFbaShippingService implements ShippingServiceInterface
{
    public function __construct(
        private FbaFulfillmentClientInterface $fbaClient
    ) {}

    public function ship(AbstractOrder $order, BuyerInterface $buyer): string
    {
        return $this->fbaClient->createFulfillmentAndGetTracking($order, $buyer);
    }
}
