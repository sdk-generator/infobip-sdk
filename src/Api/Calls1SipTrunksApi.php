<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkPage,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuthenticatedSipTrunkRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuthenticatedSipTrunkUpdateRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ProviderSipTrunkRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ProviderSipTrunkUpdateRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RegisteredSipTrunkRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RegisteredSipTrunkUpdateRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611StaticSipTrunkRequest,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611StaticSipTrunkUpdateRequest,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateProviderSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateRegisteredSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateStaticSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse
};
use \InfobipSDK\Query\GetSipTrunksQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class Calls1SipTrunksApi extends InfobipSDK
{
    public static function get(
        ?GetSipTrunksQuery $query = null,
        ?Connector $connector = null,
    ): F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkPage {
        /** @var F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks',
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
            responses: [200 => F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkPage::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuthenticatedSipTrunkRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ProviderSipTrunkRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RegisteredSipTrunkRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611StaticSipTrunkRequest $body,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateStaticSipTrunkResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateStaticSipTrunkResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks',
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponse::class, 'PROVIDER' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateProviderSipTrunkResponse::class, 'REGISTERED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateRegisteredSipTrunkResponse::class, 'STATIC' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateStaticSipTrunkResponse::class]), 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/sip-trunks/{sipTrunkId}',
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse::class, 'PROVIDER' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse::class, 'REGISTERED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse::class, 'STATIC' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/{sipTrunkId}',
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
            responses: [200 => new Discriminator('type', ['AUTHENTICATED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse::class, 'PROVIDER' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse::class, 'REGISTERED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse::class, 'STATIC' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySipTrunkId(
        string $sipTrunkId,
        N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuthenticatedSipTrunkUpdateRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ProviderSipTrunkUpdateRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RegisteredSipTrunkUpdateRequest|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611StaticSipTrunkUpdateRequest $body,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/sip-trunks/{sipTrunkId}',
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fAuthenticatedSipTrunkResponse::class, 'PROVIDER' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fProviderSipTrunkResponse::class, 'REGISTERED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fRegisteredSipTrunkResponse::class, 'STATIC' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fStaticSipTrunkResponse::class]), 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
