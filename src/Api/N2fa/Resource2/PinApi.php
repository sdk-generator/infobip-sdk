<?php
declare(strict_types=1);

namespace InfobipSDK\Api\N2fa\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApiException as GetApiException;
use \InfobipSDK\DTOs\N2fa\Resource2\Pin\Post;
use \InfobipSDK\DTOs\N2fa\Resource2\Pin\Post\Response200;
use \InfobipSDK\Enums\N2fa\Resource2\Pin\Post\ContentType;
use \InfobipSDK\Query\N2fa\Resource2\Pin\Post as PinPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class PinApi extends InfobipSDK
{
    public static function post(
        Post|null $body = null,
        ?PinPost $query = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/pin',
            query: $query,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
