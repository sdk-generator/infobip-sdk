<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguRequest,
    N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponsecfcdd2f1db2fc37a
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoChingu1MessagesApi extends InfobipSDK
{
    public static function post(
        N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguRequest $body,
        ?Connector $connector = null,
    ): N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponsecfcdd2f1db2fc37a {
        /** @var N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponsecfcdd2f1db2fc37a $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/kakao-chingu/1/messages',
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
            responses: [200 => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cResponseEnvelopeMessageResponsecfcdd2f1db2fc37a::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
