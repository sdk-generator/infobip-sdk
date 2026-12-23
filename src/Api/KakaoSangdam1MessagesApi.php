<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamRequest,
    N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse677070d3662b1c07
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoSangdam1MessagesApi extends InfobipSDK
{
    public static function post(
        N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamRequest $body,
        ?Connector $connector = null,
    ): N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse677070d3662b1c07 {
        /** @var N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse677070d3662b1c07 $result */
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
            responses: [200 => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse677070d3662b1c07::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
