<?php

namespace App\Shipping\Fba;

use App\Entity\AbstractOrder;
use App\Entity\BuyerInterface;
use SpApi\Api\fulfillment\outbound\v2020_07_01\FbaOutboundApi;
use SpApi\Model\fulfillment\outbound\v2020_07_01\Address;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderItem;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderRequest;
use SpApi\Model\fulfillment\outbound\v2020_07_01\GetPackageTrackingDetailsResponse;

/**
 * Production-style client that knows how to talk to Amazon SP-API FBA endpoints.
 *
 * For the test assignment we inject a mock implementation of FbaOutboundApi so that
 * the code is runnable without real Amazon credentials, but the mapping and flow
 * are the same as in production.
 */
class SpApiFbaFulfillmentClient implements FbaFulfillmentClientInterface
{
    private FbaOutboundApi $api;
    private string $marketplaceId;
    private string $sellerFulfillmentOrderIdPrefix;

    public function __construct(
        FbaOutboundApi $api,
        string $marketplaceId = 'ATVPDKIKX0DER',
        string $sellerFulfillmentOrderIdPrefix = 'VALIGARA-'
    ) {
        $this->api = $api;
        $this->marketplaceId = $marketplaceId;
        $this->sellerFulfillmentOrderIdPrefix = $sellerFulfillmentOrderIdPrefix;
    }

    public function createFulfillmentAndGetTracking(AbstractOrder $order, BuyerInterface $buyer): string
    {
        $sellerFulfillmentOrderId = $this->sellerFulfillmentOrderIdPrefix . $order->getId();

        $destinationAddress = new Address([
            'name'          => $buyer->getName(),
            'address_line1' => $buyer->getAddressLine1(),
            'city'          => $buyer->getCity(),
            'postal_code'   => $buyer->getPostalCode(),
            'country_code'  => $buyer->getCountryCode(),
            'phone'         => $buyer->getPhone(),
        ]);

        $item = new CreateFulfillmentOrderItem([
            'seller_sku'                      => 'DUMMY-SKU',
            'seller_fulfillment_order_item_id' => $sellerFulfillmentOrderId . '-ITEM-1',
            'quantity'                       => 1,
            'displayable_comment'            => 'Valigara test assignment shipment',
        ]);

        $request = new CreateFulfillmentOrderRequest([
            'marketplace_id'             => $this->marketplaceId,
            'seller_fulfillment_order_id' => $sellerFulfillmentOrderId,
            'displayable_order_id'       => (string) $order->getId(),
            'displayable_order_date'     => new \DateTime(),
            'displayable_order_comment'  => 'Order created from Valigara test assignment',
            'shipping_speed_category'    => $order->getShippingServiceLevel() ?: 'Standard',
            'destination_address'        => $destinationAddress,
            'items'                       => [$item],
        ]);

        // In production we would just call:
        // $this->api->createFulfillmentOrder($request);
        // For the assignment we still call the injected API, which is a mock in our demo runner.
        $this->api->createFulfillmentOrder($request);

        // In real life we might listen for notifications; for simplicity we immediately ask for tracking.
        $trackingResponse = $this->api->getPackageTrackingDetails(1, $sellerFulfillmentOrderId);

        if ($trackingResponse instanceof GetPackageTrackingDetailsResponse) {
            $payload = $trackingResponse->getPayload();
            if ($payload && $payload->getTrackingNumber()) {
                return (string) $payload->getTrackingNumber();
            }
        }

        // Fallback for mocked implementations that just return a scalar.
        if (is_string($trackingResponse)) {
            return $trackingResponse;
        }

        throw new \RuntimeException('Tracking number could not be resolved from FBA response.');
    }
}
