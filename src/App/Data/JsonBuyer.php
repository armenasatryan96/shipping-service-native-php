<?php

namespace App\Data;

use App\Entity\BuyerInterface;

class JsonBuyer implements BuyerInterface
{
    private array $raw;

    public function __construct(array $data)
    {
        $this->raw = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    public function getName(): string
    {
        return (string)($this->raw['shop_username'] ?? $this->raw['buyer_name'] ?? 'Test Buyer');
    }

    public function getEmail(): string
    {
        return (string)($this->raw['email'] ?? 'buyer@example.com');
    }

    public function getPhone(): ?string
    {
        return $this->raw['phone'] ?? null;
    }

    public function getCountryCode(): string
    {
        return (string)($this->raw['country_code'] ?? 'US');
    }

    public function getCity(): string
    {
        return (string)($this->raw['data']['city'] ?? $this->raw['city'] ?? 'Seattle');
    }

    public function getPostalCode(): string
    {
        return (string)($this->raw['data']['zip'] ?? $this->raw['zip'] ?? '98121');
    }

    public function getAddressLine1(): string
    {
        return (string)($this->raw['address'] ?? '2201 WESTLAKE AVE');
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
