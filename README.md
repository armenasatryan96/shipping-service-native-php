> Create a service class that implements `App\ShippingServiceInterface` and sends
> a command to Amazon FBA (SP-API) to fulfill a seller order using seller inventory,
> returning the tracking number from `ship()`.

Key design goals:

* Clean layered architecture, no frameworks - pure PHP 8.1+.
* Production-style integration with Amazon SP-API FBA endpoints using the official SDK.
* No dependency on real Amazon credentials: local/demo runs use a **mock SP-API client**.
* Easy to swap the mock for a real `FbaOutboundApi` instance in production.

## Structure

* `composer.json` – PSR-4 autoload, dependency on `amzn/selling-partner-api-sdk`.
* `src/App/ShippingServiceInterface.php` – contract required by the assignment.
* `src/App/Entity/*` – minimal `AbstractOrder` + `BuyerInterface` abstractions.
* `src/App/Data/JsonOrder.php`, `JsonBuyer.php` - adapters that map provided JSON fixtures to domain models.
* `src/App/Shipping/Fba/FbaFulfillmentClientInterface.php` - boundary to FBA.
* `src/App/Shipping/Fba/SpApiFbaFulfillmentClient.php` - production-style implementation using SP-API models.
* `src/App/Shipping/Fba/MockFbaOutboundApi.php` - mock of `FbaOutboundApi` used for local runs.
* `src/App/Shipping/Fba/AmazonFbaShippingService.php` - implementation of `ShippingServiceInterface`.
* `mock/order.json`, `mock/buyer.json` - the two JSON files that came with the test.
* `public/index.php` - tiny front controller to manually run the flow and see the result.

### Data flow

1. `public/index.php` loads `mock/order.json` and `mock/buyer.json`.
2. `JsonOrder` / `JsonBuyer` map the raw arrays to domain abstractions (`AbstractOrder`, `BuyerInterface`).
3. `AmazonFbaShippingService::ship()` delegates to `FbaFulfillmentClientInterface`.
4. `SpApiFbaFulfillmentClient`:
   * Builds `CreateFulfillmentOrderRequest` from order + buyer data.
   * Calls `$api->createFulfillmentOrder(...)`.
   * Calls `$api->getPackageTrackingDetails(...)` and extracts the tracking number.
5. For the test/demo, we inject `MockFbaOutboundApi` which:
   * Accepts the request.
   * Returns a deterministic `GetPackageTrackingDetailsResponse` with a fake tracking number.
6. `index.php` outputs JSON with `order_id` and `tracking_number`.

To switch from mock to real SP-API client only need to change the wiring:

```php
use SpApi\Configuration;
use SpApi\Api\fulfillmentOutbound\v2020_07_01\FbaOutboundApi;
use GuzzleHttp\Client as HttpClient;

// Build SP-API configuration (credentials, LWA, AWS keys, etc.).
$config = Configuration::forIAMUser(
    // ...
);

$httpClient = new HttpClient();
$realApi   = new FbaOutboundApi($httpClient, $config);

$fbaClient = new SpApiFbaFulfillmentClient($realApi);
$shippingService = new AmazonFbaShippingService($fbaClient);
```

The application code (`ShippingServiceInterface` and its usage) does not change.

## How to run locally

```bash
composer install

php -S localhost:8000 -t public
```

Then open:

* `http://localhost:8000/` — health-check (returns `✅ OK`).
* `http://localhost:8000/fulfill-order` — fulfill order endpoint (POST). When using the built-in server test it with:

  ```bash
  curl -X POST http://localhost:8000/fulfill-order
  ```

See JSON similar to:

```json
{
  "order_id": "******",
  "tracking_number": "**********"
}
```

The tracking number is generated inside `MockFbaOutboundApi` and has the same shape we would expect from a real FBA response.

### How to run tests

```bash
composer install

php vendor/bin/phpunit
```
