<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Push\Resource2\Message;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PushRequestMulti, PushResponse, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MultiApi extends InfobipSDK
{
    public static function post(
        PushRequestMulti $body,
        ?Connector $connector = null,
    ): PushResponse {
        /** @var PushResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/push/2/message/multi',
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
            responses: [200 => PushResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
