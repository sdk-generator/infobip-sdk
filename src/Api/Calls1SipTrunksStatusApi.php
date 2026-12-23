<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N6423f137d264daaaab4ca521d6dfeb19cab29b6b25c3d2da0c1c3fb475a5e829SipTrunkStatusRequest,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fExtendedSipTrunkStatusResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkStatusResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1SipTrunksStatusApi extends InfobipSDK
{
    public static function getBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fExtendedSipTrunkStatusResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fExtendedSipTrunkStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/status',
            path: new UriParams(['sipTrunkId' => $sipTrunkId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fExtendedSipTrunkStatusResponse::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySipTrunkId(
        string $sipTrunkId,
        N6423f137d264daaaab4ca521d6dfeb19cab29b6b25c3d2da0c1c3fb475a5e829SipTrunkStatusRequest $body,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkStatusResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkStatusResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/status',
            path: new UriParams(['sipTrunkId' => $sipTrunkId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkStatusResponse::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
