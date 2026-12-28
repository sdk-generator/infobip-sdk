<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\SipTrunks\BySipTrunkId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, TxtRecordRequest, TxtRecordResponse, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecords\Delete;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TxtRecordsApi extends InfobipSDK
{
    public static function deleteBySipTrunkId(
        string $sipTrunkId,
        Delete $query,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/txt-records',
            path: new UriParams(['sipTrunkId' => $sipTrunkId]),
            query: $query,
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
            responses: [204 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): TxtRecordResponse {
        /** @var TxtRecordResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/txt-records',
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
            responses: [200 => TxtRecordResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySipTrunkId(
        string $sipTrunkId,
        TxtRecordRequest $body,
        ?Connector $connector = null,
    ): TxtRecordResponse {
        /** @var TxtRecordResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/txt-records',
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
            responses: [201 => TxtRecordResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySipTrunkId(
        string $sipTrunkId,
        TxtRecordRequest $body,
        ?Connector $connector = null,
    ): TxtRecordResponse {
        /** @var TxtRecordResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/txt-records',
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
            responses: [200 => TxtRecordResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
