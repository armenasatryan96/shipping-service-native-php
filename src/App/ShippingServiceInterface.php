<?php

namespace App;

use App\Entity\AbstractOrder;
use App\Entity\BuyerInterface;

interface ShippingServiceInterface
{
    /**
     * Ships the given order using Amazon FBA and returns tracking number.
     */
    public function ship(AbstractOrder $order, BuyerInterface $buyer): string;
}
