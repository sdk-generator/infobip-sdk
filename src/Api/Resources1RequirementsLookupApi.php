<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaRequirementSpecsRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberRequirementSpecsRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsRequirementSpecsRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRequirementSpecs
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Resources1RequirementsLookupApi extends InfobipSDK
{
    public static function post(
        C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaRequirementSpecsRequestApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberRequirementSpecsRequestApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsRequirementSpecsRequestApiDoc $body,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRequirementSpecs {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRequirementSpecs $result */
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
            responses: [200 => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRequirementSpecs::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
