<?php

declare(strict_types=1);

namespace Tests\Shipping;

use App\Entity\AbstractOrder;
use App\Entity\BuyerInterface;
use App\Shipping\Fba\MockFbaOutboundApi;
use App\Shipping\Fba\SpApiFbaFulfillmentClient;
use PHPUnit\Framework\TestCase;

final class SpApiFbaFulfillmentClientTest extends TestCase
{
    public function testCreateFulfillmentAndGetTrackingReturnsTrackingNumber(): void
    {
        $order = $this->createOrder('16400', 'USD', 199.99, 'Expedited');
        $buyer = $this->createBuyer();
        $api = new MockFbaOutboundApi();
        $client = new SpApiFbaFulfillmentClient($api, 'TEST-MARKETPLACE', 'MOCK-');

        $tracking = $client->createFulfillmentAndGetTracking($order, $buyer);

        $this->assertSame('MOCK-MOCK-16400-1', $tracking);
        $this->assertSame('MOCK-16400', $api->getLastSellerFulfillmentOrderId());
    }

    public function testCreateFulfillmentRequestUsesSdkFieldNames(): void
    {
        $order = $this->createOrder('401', 'USD', 39.99, 'Standard');
        $buyer = $this->createBuyer();
        $api = new MockFbaOutboundApi();
        $client = new SpApiFbaFulfillmentClient($api, 'EU_TEST', 'VALIGARA-');

        $client->createFulfillmentAndGetTracking($order, $buyer);

        $request = $api->getLastCreateFulfillmentOrderRequest();
        $this->assertNotNull($request, 'CreateFulfillmentOrderRequest should be stored by the mock');
        $this->assertSame('EU_TEST', $request->getMarketplaceId());
        $this->assertSame('VALIGARA-401', $request->getSellerFulfillmentOrderId());
        $this->assertSame('401', $request->getDisplayableOrderId());
        $this->assertSame('Standard', $request->getShippingSpeedCategory());

        $destination = $request->getDestinationAddress();
        $this->assertSame('Иван Иванов', $destination->getName());
        $this->assertSame('Tverskaya 1', $destination->getAddressLine1());
        $this->assertSame('Moscow', $destination->getCity());
        $this->assertSame('101000', $destination->getPostalCode());
        $this->assertSame('RU', $destination->getCountryCode());
        $this->assertSame('+79990000000', $destination->getPhone());

        $items = $request->getItems();
        $this->assertCount(1, $items);
        $item = $items[0];
        $this->assertSame('DUMMY-SKU', $item->getSellerSku());
        $this->assertSame('VALIGARA-401-ITEM-1', $item->getSellerFulfillmentOrderItemId());
        $this->assertSame(1, $item->getQuantity());
    }

    private function createOrder(string $id, string $currency, float $price, string $shipping): AbstractOrder
    {
        return new class($id, $currency, $price, $shipping) extends AbstractOrder {
        };
    }

    private function createBuyer(): BuyerInterface
    {
        return new class implements BuyerInterface {
            public function getName(): string
            {
                return 'Иван Иванов';
            }

            public function getEmail(): string
            {
                return 'ivan@example.com';
            }

            public function getPhone(): ?string
            {
                return '+79990000000';
            }

            public function getCountryCode(): string
            {
                return 'RU';
            }

            public function getCity(): string
            {
                return 'Moscow';
            }

            public function getPostalCode(): string
            {
                return '101000';
            }

            public function getAddressLine1(): string
            {
                return 'Tverskaya 1';
            }
        };
    }
}

