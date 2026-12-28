<?php
declare(strict_types=1);

namespace InfobipSDK\Api\N2fa\Resource2\Applications\ByAppId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Verifications\Get\Response200;
use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApiException as GetApiException;
use \InfobipSDK\Query\N2fa\Resource2\Applications\ByAppId\Verifications\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class VerificationsApi extends InfobipSDK
{
    public static function getByAppId(
        string $appId,
        Get $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Response200 {
        $connector = self::connection($connector);
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications/{appId}/verifications',
            path: new UriParams(['appId' => $appId]),
            query: $query,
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
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => Response200::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
