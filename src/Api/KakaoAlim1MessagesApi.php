<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimRequest,
    N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ResponseEnvelopeMessageResponsee1f71496dc9b1ad9
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoAlim1MessagesApi extends InfobipSDK
{
    public static function post(
        N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimRequest $body,
        ?Connector $connector = null,
    ): N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ResponseEnvelopeMessageResponsee1f71496dc9b1ad9 {
        /** @var N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ResponseEnvelopeMessageResponsee1f71496dc9b1ad9 $result */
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
            responses: [200 => N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ResponseEnvelopeMessageResponsee1f71496dc9b1ad9::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
