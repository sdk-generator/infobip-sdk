# Infobip SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/infobip-sdk.svg)](https://packagist.org/packages/sdk-generator/infobip-sdk)

**Send SMS, MMS, WhatsApp and email messages and manage voice calls with typed PHP.**

The 1,001 operations in the saved OpenAPI document cover messaging channels, 2FA, number management, conversations, people and events.

> Unofficial. Not affiliated with, endorsed by or supported by Infobip. See [NOTICE.md](NOTICE.md).

## Install

Version `0.7.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/infobip-sdk:^0.7.0"
```

## Quick start

List 2FA applications. Use the HTTPS base URL for your own Infobip account, including the scheme. Set `INFOBIP_BASE_URL` and `INFOBIP_API_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \InfobipSDK\Api\N2fa\Resource2\ApplicationsApi;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$url = getenv('INFOBIP_BASE_URL') ?: throw new RuntimeException('Set INFOBIP_BASE_URL.');
$key = getenv('INFOBIP_API_KEY') ?: throw new RuntimeException('Set INFOBIP_API_KEY.');
$connector = new Connector(
    $url,
    http_errors: true,
    security: new Security(['APIKeyHeader' => ApiKey::header('Authorization', 'App ' . $key)]),
);

$applications = ApplicationsApi::get(connector: $connector);
echo count($applications), " applications\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 1,001 calls and their signatures.

## Upgrading from 0.6.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/infobip-sdk/blob/v0.6.0/README.md) covers the earlier release.

- Import resources from `InfobipSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\InfobipSDK\InfobipSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

The [working hours example](docs/OPERATIONS.md#working-hours) shows how to edit one day and send the complete week.

## Conversation metadata

With a configured `$connector`, pass conversation metadata as an object. An empty object fails validation before the request is sent.

```php
use \InfobipSDK\Api\Ccaas\Resource1\Conversations\ByConversationId\MetadataApi;
use \InfobipSDK\Enums\StatusCode;

$response = MetadataApi::patchByConversationId(
    '123',
    (object) ['department' => 'support'],
    connector: $connector,
);

$updated = $response->statusCode === StatusCode::SUCCESS;
```

PATCH and PUT return [StatusCodeResponse](src/DTOs/StatusCodeResponse.php). See the [generated operations](src/Api) for current signatures and the [file upload test](Tests/CallsFilesMigrationTest.php) for connector setup.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

1,001 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `ccaas` | 126 |
| `calls` | 113 |
| `whatsapp` | 67 |
| `people` | 64 |
| `email` | 52 |
| `number-registration` | 43 |
| `numbers` | 31 |
| `knowledge-base` | 28 |
| `rcs` | 27 |
| `voice` | 24 |
| `subscriptions` | 22 |
| `call-link` | 20 |

…and 56 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- Infobip also publishes official libraries; this one is generated and unofficial.
- The [working hours section](docs/OPERATIONS.md#working-hours) explains the correction in the local contract.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.infobip.com/docs/api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
