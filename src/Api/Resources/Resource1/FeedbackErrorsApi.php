<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, FeedbackErrors};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FeedbackErrorsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): FeedbackErrors {
        /** @var FeedbackErrors $result */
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
            responses: [200 => FeedbackErrors::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
