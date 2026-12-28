<?php
declare(strict_types=1);

namespace InfobipSDK\Api\MessagesApi\Resource1\Messages;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, MessagesApiRequest, ValidationBadResponse, ValidationOkResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ValidateApi extends InfobipSDK
{
    public static function post(
        MessagesApiRequest|null $body = null,
        ?Connector $connector = null,
    ): ValidationOkResponse {
        /** @var ValidationOkResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/messages-api/1/messages/validate',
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
            responses: [200 => ValidationOkResponse::class, 400 => ValidationBadResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
