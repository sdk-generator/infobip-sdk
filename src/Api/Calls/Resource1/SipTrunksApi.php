<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, AuthenticatedSipTrunkRequest, AuthenticatedSipTrunkResponse, AuthenticatedSipTrunkUpdateRequest,
    CreateAuthenticatedSipTrunkResponse, CreateProviderSipTrunkResponse, CreateRegisteredSipTrunkResponse,
    CreateStaticSipTrunkResponse, ProviderSipTrunkRequest, ProviderSipTrunkResponse, ProviderSipTrunkUpdateRequest,
    RegisteredSipTrunkRequest, RegisteredSipTrunkResponse, RegisteredSipTrunkUpdateRequest, SipTrunkPage,
    StaticSipTrunkRequest, StaticSipTrunkResponse, StaticSipTrunkUpdateRequest, WhatsappApiException
};
use \InfobipSDK\Query\Calls\Resource1\SipTrunks\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class SipTrunksApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): SipTrunkPage {
        /** @var SipTrunkPage $result */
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
            responses: [200 => SipTrunkPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        AuthenticatedSipTrunkRequest|ProviderSipTrunkRequest|RegisteredSipTrunkRequest|StaticSipTrunkRequest $body,
        ?Connector $connector = null,
    ): CreateAuthenticatedSipTrunkResponse|CreateProviderSipTrunkResponse|CreateRegisteredSipTrunkResponse|CreateStaticSipTrunkResponse {
        /** @var CreateAuthenticatedSipTrunkResponse|CreateProviderSipTrunkResponse|CreateRegisteredSipTrunkResponse|CreateStaticSipTrunkResponse $result */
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => CreateAuthenticatedSipTrunkResponse::class, 'PROVIDER' => CreateProviderSipTrunkResponse::class, 'REGISTERED' => CreateRegisteredSipTrunkResponse::class, 'STATIC' => CreateStaticSipTrunkResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse {
        /** @var AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse $result */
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => AuthenticatedSipTrunkResponse::class, 'PROVIDER' => ProviderSipTrunkResponse::class, 'REGISTERED' => RegisteredSipTrunkResponse::class, 'STATIC' => StaticSipTrunkResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse {
        /** @var AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse $result */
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
            responses: [200 => new Discriminator('type', ['AUTHENTICATED' => AuthenticatedSipTrunkResponse::class, 'PROVIDER' => ProviderSipTrunkResponse::class, 'REGISTERED' => RegisteredSipTrunkResponse::class, 'STATIC' => StaticSipTrunkResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySipTrunkId(
        string $sipTrunkId,
        AuthenticatedSipTrunkUpdateRequest|ProviderSipTrunkUpdateRequest|RegisteredSipTrunkUpdateRequest|StaticSipTrunkUpdateRequest $body,
        ?Connector $connector = null,
    ): AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse {
        /** @var AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse $result */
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
            responses: [202 => new Discriminator('type', ['AUTHENTICATED' => AuthenticatedSipTrunkResponse::class, 'PROVIDER' => ProviderSipTrunkResponse::class, 'REGISTERED' => RegisteredSipTrunkResponse::class, 'STATIC' => StaticSipTrunkResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
