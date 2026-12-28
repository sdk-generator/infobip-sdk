<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1\Requests\ById;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RequirementSpecs};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RequirementsApi extends InfobipSDK
{
    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): RequirementSpecs {
        /** @var RequirementSpecs $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resources/1/requests/{id}/requirements',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => RequirementSpecs::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
