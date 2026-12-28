<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KakaoSangdam\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, KakaoSangdamRequest};
use \InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post\ResponseEnvelopeMessageResponseMessageResponseDetails;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        KakaoSangdamRequest $body,
        ?Connector $connector = null,
    ): ResponseEnvelopeMessageResponseMessageResponseDetails {
        /** @var ResponseEnvelopeMessageResponseMessageResponseDetails $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/kakao-sangdam/1/messages',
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
            responses: [200 => ResponseEnvelopeMessageResponseMessageResponseDetails::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
