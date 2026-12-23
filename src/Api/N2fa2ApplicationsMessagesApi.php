<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{Get2faMessageTemplatesResponse200, Get2faMessageTemplatesResponse2002};
use \InfobipSDK\DTOs\{ApiException, ApiException4};
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Post;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Get\{
    Response200 as Response2003, Response2002 as Response20022
};
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put\{
    Response200 as Response2004, Response2002 as Response20023
};
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Post\{Response200, Response2002};
use \InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Messages\PostContentType;
use \InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\PutContentType;
use \InfobipSDK\Path\AppIdMsgIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class N2fa2ApplicationsMessagesApi extends InfobipSDK
{
    public static function getByAppId(
        string $appId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Get2faMessageTemplatesResponse200|Get2faMessageTemplatesResponse2002 {
        $connector = self::connection($connector);
        /** @var Get2faMessageTemplatesResponse200|Get2faMessageTemplatesResponse2002 $result */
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
            responses: [200 => ['application/json' => Get2faMessageTemplatesResponse200::class, 'application/xml' => Get2faMessageTemplatesResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAppId(
        string $appId,
        Post|null $body = null,
        ?PostContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200|Response2002 {
        $connector = self::connection($connector);
        /** @var Response200|Response2002 $result */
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAppIdAndMsgId(
        AppIdMsgIdPath $path,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2003|Response20022 {
        $connector = self::connection($connector);
        /** @var Response2003|Response20022 $result */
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
            responses: [200 => ['application/json' => Response2003::class, 'application/xml' => Response20022::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAppIdAndMsgId(
        AppIdMsgIdPath $path,
        Put|null $body = null,
        ?PutContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response2004|Response20023 {
        $connector = self::connection($connector);
        /** @var Response2004|Response20023 $result */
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
            responses: [200 => ['application/json' => Response2004::class, 'application/xml' => Response20023::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
