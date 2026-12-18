# bKash Laravel SDK

Unofficial server-side client for bKash hosted checkout. It connects to a payment bridge you run with Node.js and Redis. The bridge uses the existing bKash server SDK for gateway authentication and payment verification. Run your own bridge with [the setup guide](https://bkash-sdk.tashanto.com/docs/integrations/).

## Install

```sh
composer config repositories.bkash-php vcs https://github.com/iamtashanto/bkash-php.git
composer config repositories.bkash-laravel vcs https://github.com/iamtashanto/bkash-laravel.git
composer require iamtashanto/bkash-laravel:^0.1.0
```

## Try a demo without sandbox

Run the local payment bridge simulator with Node.js and npm.

```sh
npx --yes --package=bkash-server@0.1.3 bkash-demo
```

Use the bridge URL and bearer token printed in your terminal to configure this SDK.
Create a checkout, open the returned local URL and select a simulated outcome.
The demo uses no merchant credentials, Redis or real funds. [Open the demo guide](https://bkash-sdk.tashanto.com/docs/demo/).

## Connect

Set `BKASH_BRIDGE_URL` to the bridge origin or reverse-proxy prefix and `BKASH_BRIDGE_TOKEN` to the bridge's bearer credential. Both belong in server-side configuration.

Laravel discovers the service provider and registers
`IamTaShanto\Bkash\Client`. Type-hint that client in your checkout
controller or application service. The configuration reads the two
environment variables below and uses a 30-second timeout. Override it
with `BKASH_BRIDGE_TIMEOUT` or publish the config with
`php artisan vendor:publish --tag=bkash-config`.

```php
use IamTaShanto\Bkash\Client;

public function __construct(private Client $payments) {}

// In a controller action, after loading the authorized order:
// $checkout = $this->payments->create($order->number, (string) $order->total);
```

## Verify and fulfill

Create checkout from an authenticated merchant order with an amount stored in your database. Pass a BDT decimal string such as `"125.00"`. Save the payment reference returned by create against that order before redirecting. Treat the browser callback as a signal, look up the saved reference, and verify server-to-server. Fulfill only when the verified result has `paid: true` and its reference, order identifier, BDT amount and currency match your record. Use a database transaction or an outbox to make fulfillment idempotent.

A failed request can have an unknown outcome. Avoid retrying create automatically. The bridge's reconcile operation checks a previously saved payment reference. Merchant sandbox and live availability are documented in the [feature status](https://bkash-sdk.tashanto.com/docs/status/).

## License

MIT. Community project maintained by [TA Shanto](https://github.com/iamtashanto).
