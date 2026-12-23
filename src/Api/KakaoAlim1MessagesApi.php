<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, KakaoAlimRequest, ResponseEnvelopeMessageResponseMessageResponseDetails4};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoAlim1MessagesApi extends InfobipSDK
{
    public static function post(
        KakaoAlimRequest $body,
        ?Connector $connector = null,
    ): ResponseEnvelopeMessageResponseMessageResponseDetails4 {
        /** @var ResponseEnvelopeMessageResponseMessageResponseDetails4 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/kakao-alim/1/messages',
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
            responses: [200 => ResponseEnvelopeMessageResponseMessageResponseDetails4::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
