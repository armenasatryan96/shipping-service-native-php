<?php

declare(strict_types=1);

namespace Tests\Shipping;

use App\Shipping\Fba\MockFbaOutboundApi;
use PHPUnit\Framework\TestCase;
use SpApi\Model\fulfillment\outbound\v2020_07_01\Address;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderItem;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderRequest;

final class MockFbaOutboundApiTest extends TestCase
{
    public function testTrackingDetailsAreGeneratedFromLastCreatedOrder(): void
    {
        $api = new MockFbaOutboundApi();
        $request = new CreateFulfillmentOrderRequest([
            'marketplace_id'              => 'TEST-MARKETPLACE',
            'seller_fulfillment_order_id' => 'VALIGARA-99',
            'displayable_order_id'        => '99',
            'displayable_order_date'      => new \DateTimeImmutable('2024-01-01T00:00:00Z'),
            'displayable_order_comment'   => 'Test order',
            'shipping_speed_category'     => 'Standard',
            'destination_address'         => new Address([
                'name'          => 'Test Buyer',
                'address_line1' => 'Test street',
                'city'          => 'Moscow',
                'postal_code'   => '101000',
                'country_code'  => 'RU',
                'phone'         => '+1000000',
            ]),
            'items'                       => [
                new CreateFulfillmentOrderItem([
                    'seller_sku'                       => 'SKU-1',
                    'seller_fulfillment_order_item_id' => 'VALIGARA-99-ITEM-1',
                    'quantity'                        => 1,
                ]),
            ],
        ]);

        $api->createFulfillmentOrder($request);
        $response = $api->getPackageTrackingDetails(1);

        $this->assertSame('VALIGARA-99', $api->getLastSellerFulfillmentOrderId());

        $payload = $response->getPayload();
        $this->assertNotNull($payload);
        $this->assertSame(1, $payload->getPackageNumber());
        $this->assertSame('MOCK-VALIGARA-99-1', $payload->getTrackingNumber());
    }
}

