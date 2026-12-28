<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Campaigns;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\NumberRegistration\Resource1\Campaigns\Priorities\Get\Priority;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PrioritiesApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Priority {
        /** @var Priority $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/campaigns/priorities',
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
            responses: [200 => Priority::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
