<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\SipTrunks;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, PublicSipTrunkServiceAddress, PublicSipTrunkServiceAddressRequest, SipTrunkServiceAddressPage,
    WhatsappApiException
};
use \InfobipSDK\Query\Calls\Resource1\SipTrunks\ServiceAddresses\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ServiceAddressesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): SipTrunkServiceAddressPage {
        /** @var SipTrunkServiceAddressPage $result */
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
            responses: [200 => SipTrunkServiceAddressPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        PublicSipTrunkServiceAddressRequest $body,
        ?Connector $connector = null,
    ): PublicSipTrunkServiceAddress {
        /** @var PublicSipTrunkServiceAddress $result */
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
            responses: [201 => PublicSipTrunkServiceAddress::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        ?Connector $connector = null,
    ): PublicSipTrunkServiceAddress {
        /** @var PublicSipTrunkServiceAddress $result */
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
            responses: [200 => PublicSipTrunkServiceAddress::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        ?Connector $connector = null,
    ): PublicSipTrunkServiceAddress {
        /** @var PublicSipTrunkServiceAddress $result */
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
            responses: [200 => PublicSipTrunkServiceAddress::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySipTrunkServiceAddressId(
        string $sipTrunkServiceAddressId,
        PublicSipTrunkServiceAddressRequest $body,
        ?Connector $connector = null,
    ): PublicSipTrunkServiceAddress {
        /** @var PublicSipTrunkServiceAddress $result */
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
            responses: [200 => PublicSipTrunkServiceAddress::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
