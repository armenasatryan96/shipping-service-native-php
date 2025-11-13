<?php

namespace App\Shipping\Fba;

use App\Entity\AbstractOrder;
use App\Entity\BuyerInterface;

interface FbaFulfillmentClientInterface
{
    /**
     * Creates FBA fulfillment order and returns tracking number.
     */
    public function createFulfillmentAndGetTracking(AbstractOrder $order, BuyerInterface $buyer): string;
}
