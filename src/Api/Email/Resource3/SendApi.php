<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource3;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SendRequestSchema};
use \InfobipSDK\DTOs\Email\Resource3\Send\Post\SendResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SendApi extends InfobipSDK
{
    public static function post(
        SendRequestSchema|null $body = null,
        ?Connector $connector = null,
    ): SendResponse {
        /** @var SendResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/3/send',
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [200 => SendResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
