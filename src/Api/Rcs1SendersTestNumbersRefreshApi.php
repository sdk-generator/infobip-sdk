<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RcsTestNumberRequestAcceptedResponse};
use \InfobipSDK\Path\SenderNameTestNumberPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Rcs1SendersTestNumbersRefreshApi extends InfobipSDK
{
    public static function putBySenderNameAndTestNumber(
        SenderNameTestNumberPath $path,
        ?Connector $connector = null,
    ): RcsTestNumberRequestAcceptedResponse {
        /** @var RcsTestNumberRequestAcceptedResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/rcs/1/senders/{senderName}/test-numbers/{testNumber}/refresh',
            path: $path,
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
            responses: [202 => RcsTestNumberRequestAcceptedResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
