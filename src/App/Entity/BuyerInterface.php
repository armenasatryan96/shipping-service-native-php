<?php

namespace App\Entity;

interface BuyerInterface
{
    public function getName(): string;

    public function getEmail(): string;

    public function getPhone(): ?string;

    public function getCountryCode(): string;

    public function getCity(): string;

    public function getPostalCode(): string;

    public function getAddressLine1(): string;
}
