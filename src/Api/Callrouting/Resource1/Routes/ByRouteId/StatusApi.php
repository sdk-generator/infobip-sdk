<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Callrouting\Resource1\Routes\ByRouteId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ApiException, RouteResponse, RouteStatusRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusApi extends InfobipSDK
{
    public static function postByRouteId(
        string $routeId,
        RouteStatusRequest $body,
        ?Connector $connector = null,
    ): RouteResponse {
        /** @var RouteResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/callrouting/1/routes/{routeId}/status',
            path: new UriParams(['routeId' => $routeId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => RouteResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiError::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
