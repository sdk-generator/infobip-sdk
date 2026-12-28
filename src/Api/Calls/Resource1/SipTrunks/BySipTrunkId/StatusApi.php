<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\SipTrunks\BySipTrunkId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, ExtendedSipTrunkStatusResponse, SipTrunkStatusRequest, SipTrunkStatusResponse, WhatsappApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusApi extends InfobipSDK
{
    public static function getBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): ExtendedSipTrunkStatusResponse {
        /** @var ExtendedSipTrunkStatusResponse $result */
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
            responses: [200 => ExtendedSipTrunkStatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySipTrunkId(
        string $sipTrunkId,
        SipTrunkStatusRequest $body,
        ?Connector $connector = null,
    ): SipTrunkStatusResponse {
        /** @var SipTrunkStatusResponse $result */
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
            responses: [200 => SipTrunkStatusResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
