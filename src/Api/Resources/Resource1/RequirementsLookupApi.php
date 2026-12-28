<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RequirementSpecs};
use \InfobipSDK\DTOs\Resources\Resource1\RequirementsLookup\Post\{
    AlphaRequirementSpecsRequestApiDoc, NumberRequirementSpecsRequestApiDoc, RcsRequirementSpecsRequestApiDoc
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RequirementsLookupApi extends InfobipSDK
{
    public static function post(
        AlphaRequirementSpecsRequestApiDoc|NumberRequirementSpecsRequestApiDoc|RcsRequirementSpecsRequestApiDoc $body,
        ?Connector $connector = null,
    ): RequirementSpecs {
        /** @var RequirementSpecs $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/requirements-lookup',
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => RequirementSpecs::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
