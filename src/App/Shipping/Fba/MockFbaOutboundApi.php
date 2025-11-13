<?php

namespace App\Shipping\Fba;

use SpApi\Api\fulfillment\outbound\v2020_07_01\FbaOutboundApi;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderRequest;
use SpApi\Model\fulfillment\outbound\v2020_07_01\CreateFulfillmentOrderResponse;
use SpApi\Model\fulfillment\outbound\v2020_07_01\GetPackageTrackingDetailsResponse;
use SpApi\Model\fulfillment\outbound\v2020_07_01\PackageTrackingDetails;

/**
 * Simple mock of FbaOutboundApi used for local/demo runs of the assignment.
 * It mimics the signatures of the SDK client, but never calls Amazon.
 */
class MockFbaOutboundApi extends FbaOutboundApi
{
    private ?string $lastSellerFulfillmentOrderId = null;
    private ?CreateFulfillmentOrderRequest $lastRequest = null;

    public function __construct()
    {
        // Intentionally bypassing parent construction since we do not perform HTTP calls.
    }

    public function createFulfillmentOrder(
        CreateFulfillmentOrderRequest $body,
        ?string $restrictedDataToken = null
    ): CreateFulfillmentOrderResponse {
        $this->lastRequest = $body;
        $this->lastSellerFulfillmentOrderId = $body->getSellerFulfillmentOrderId();

        return new CreateFulfillmentOrderResponse();
    }

    public function getPackageTrackingDetails(
        ?int $package_number = null,
        ?string $amazon_fulfillment_tracking_number = null,
        ?string $restrictedDataToken = null
    ): GetPackageTrackingDetailsResponse {
        $sellerFulfillmentOrderId = $this->lastSellerFulfillmentOrderId ?? $amazon_fulfillment_tracking_number ?? 'UNKNOWN';
        $packageNumber = $package_number ?? 1;

        $result = new PackageTrackingDetails([
            'package_number'  => $packageNumber,
            'tracking_number' => sprintf('MOCK-%s-%d', $sellerFulfillmentOrderId, $packageNumber),
        ]);

        return new GetPackageTrackingDetailsResponse([
            'payload' => $result,
        ]);
    }

    public function getLastSellerFulfillmentOrderId(): ?string
    {
        return $this->lastSellerFulfillmentOrderId;
    }

    public function getLastCreateFulfillmentOrderRequest(): ?CreateFulfillmentOrderRequest
    {
        return $this->lastRequest;
    }
}
