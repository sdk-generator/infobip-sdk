<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkServiceAddressPage,
    N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress,
    N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddressRequest
};
use \InfobipSDK\Query\PageSizeQuery1c6360ed;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1SipTrunksServiceAddressesApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery1c6360ed $query = null,
        ?Connector $connector = null,
    ): F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkServiceAddressPage {
        /** @var F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkServiceAddressPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/service-addresses',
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
            responses: [200 => F0c12807aec90d20a332deb5d4c4ff89651a8119eb6a5fa7e1d6e803f3c0e71bSipTrunkServiceAddressPage::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddressRequest $body,
        ?Connector $connector = null,
    ): N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress {
        /** @var N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks/service-addresses',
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
            responses: [201 => N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        ?Connector $connector = null,
    ): N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress {
        /** @var N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}',
            path: new UriParams(['sipTrunkServiceAddressId' => $sipTrunkServiceAddressId]),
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
            responses: [200 => N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        ?Connector $connector = null,
    ): N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress {
        /** @var N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}',
            path: new UriParams(['sipTrunkServiceAddressId' => $sipTrunkServiceAddressId]),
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
            responses: [200 => N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddressRequest $body,
        ?Connector $connector = null,
    ): N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress {
        /** @var N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}',
            path: new UriParams(['sipTrunkServiceAddressId' => $sipTrunkServiceAddressId]),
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
            responses: [200 => N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddress::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
