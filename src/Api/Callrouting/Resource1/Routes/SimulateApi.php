<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Callrouting\Resource1\Routes;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ApiException, RouteResponse, RouteSimulatorRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SimulateApi extends InfobipSDK
{
    public static function post(
        RouteSimulatorRequest $body,
        ?Connector $connector = null,
    ): RouteResponse {
        /** @var RouteResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/callrouting/1/routes/simulate',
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
            responses: [200 => RouteResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiError::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
