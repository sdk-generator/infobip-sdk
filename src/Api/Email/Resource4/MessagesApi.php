<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource4;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, EmailRequest, EmailResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        EmailRequest $body,
        ?Connector $connector = null,
    ): EmailResponse {
        /** @var EmailResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/4/messages',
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
            responses: [200 => EmailResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
