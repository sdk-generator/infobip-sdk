<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError,
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse33a5c06345d04260,
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Viber2MessagesApi extends InfobipSDK
{
    public static function post(
        N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberRequest $body,
        ?Connector $connector = null,
    ): N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse33a5c06345d04260 {
        /** @var N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse33a5c06345d04260 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/viber/2/messages',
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
            responses: [200 => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ResponseEnvelopeMessageResponse33a5c06345d04260::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
