<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource4;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SendMimeRequestSchema};
use \InfobipSDK\DTOs\Email\Resource3\Send\Post\SendResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MimeApi extends InfobipSDK
{
    public static function post(
        SendMimeRequestSchema|null $body = null,
        ?Connector $connector = null,
    ): SendResponse {
        /** @var SendResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/4/mime',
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
            responses: [200 => SendResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
