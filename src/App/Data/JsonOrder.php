<?php

namespace App\Data;

use App\Entity\AbstractOrder;

/**
 * Simple order implementation that is hydrated from the provided JSON fixture.
 */
class JsonOrder extends AbstractOrder
{
    private array $raw;

    public static function fromArray(array $data): self
    {
        $currency = $data['currency'] ?? 'USD';
        $total = (float)($data['final_price'] ?? $data['calculated_price'] ?? 0.0);
        $service = $data['shiping_name'] ?? 'Standard';

        $order = new self(
            (string)($data['order_id'] ?? $data['order_unique'] ?? 'TEST-ORDER'),
            $currency,
            $total,
            $service
        );
        $order->raw = $data;

        return $order;
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
