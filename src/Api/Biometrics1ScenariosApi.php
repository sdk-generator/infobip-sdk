<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ScenarioResponse};
use \InfobipSDK\Query\GetBiometricsScenariosQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Biometrics1ScenariosApi extends InfobipSDK
{
    public static function get(
        ?GetBiometricsScenariosQuery $query = null,
        ?Connector $connector = null,
    ): ScenarioResponse {
        /** @var ScenarioResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/biometrics/1/scenarios',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ScenarioResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
