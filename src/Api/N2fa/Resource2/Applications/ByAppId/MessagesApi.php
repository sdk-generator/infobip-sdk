<?php
declare(strict_types=1);

namespace InfobipSDK\Api\N2fa\Resource2\Applications\ByAppId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\N2fa\Resource2\Applications\ByAppId\Messages\Get\MessageArray;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Post;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Get\Response200 as GetResponse200;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put\Response200 as PutResponse200;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Post\Response200;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApiException as GetApiException;
use \InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put\ContentType as PutContentType;
use \InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Messages\Post\ContentType;
use \InfobipSDK\Path\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class MessagesApi extends InfobipSDK
{
    public static function getByAppId(
        string $appId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): MessageArray {
        $connector = self::connection($connector);
        /** @var MessageArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications/{appId}/messages',
            path: new UriParams(['appId' => $appId]),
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
            responses: [200 => ['application/json' => MessageArray::class, 'application/xml' => MessageArray::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAppId(
        string $appId,
        Post|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/applications/{appId}/messages',
            path: new UriParams(['appId' => $appId]),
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAppIdAndMsgId(
        ByMsgId $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        $connector = self::connection($connector);
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications/{appId}/messages/{msgId}',
            path: $path,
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
            responses: [200 => ['application/json' => GetResponse200::class, 'application/xml' => GetResponse200::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAppIdAndMsgId(
        ByMsgId $path,
        Put|null $body = null,
        ?PutContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PutResponse200 {
        $connector = self::connection($connector);
        /** @var PutResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/2fa/2/applications/{appId}/messages/{msgId}',
            path: $path,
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
            responses: [200 => ['application/json' => PutResponse200::class, 'application/xml' => PutResponse200::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
