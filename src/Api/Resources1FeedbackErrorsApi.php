<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFeedbackErrors};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Resources1FeedbackErrorsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFeedbackErrors {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFeedbackErrors $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resources/1/feedback-errors',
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
            responses: [200 => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFeedbackErrors::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
