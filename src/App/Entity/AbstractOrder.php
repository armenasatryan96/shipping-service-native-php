<?php

namespace App\Entity;

/**
 * Minimal order abstraction for the demo.
 * In a real project this would be a Doctrine entity or rich domain model.
 */
abstract class AbstractOrder
{
    public function __construct(
        protected string $id,
        protected string $currency,
        protected float $totalPrice,
        protected string $shippingServiceLevel
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getTotalPrice(): float
    {
        return $this->totalPrice;
    }

    public function getShippingServiceLevel(): string
    {
        return $this->shippingServiceLevel;
    }
}
