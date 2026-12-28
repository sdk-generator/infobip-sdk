<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SecurityPage, WhatsappApiException};
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get\IdOnlySecurityResponse;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post\SecurityRequest;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Security\ByAuthId\Put\NoIdSecurityRequest;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Security\Get\SecurityResponse;
use \InfobipSDK\Headers\Subscriptions\Resource1\Security\Post\Response201;
use \InfobipSDK\Query\Subscriptions\Resource1\Security\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SecurityApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): SecurityPage {
        /** @var SecurityPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/security',
            query: $query,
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
            responses: [200 => SecurityPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function post(
        SecurityRequest $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): IdOnlySecurityResponse {
        /** @var IdOnlySecurityResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/1/security',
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
            responses: [201 => IdOnlySecurityResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByAuthId(
        string $authId,
        ?Connector $connector = null,
    ): IdOnlySecurityResponse {
        /** @var IdOnlySecurityResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/subscriptions/1/security/{authId}',
            path: new UriParams(['authId' => $authId]),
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
            responses: [200 => IdOnlySecurityResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAuthId(
        string $authId,
        ?Connector $connector = null,
    ): SecurityResponse {
        /** @var SecurityResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/security/{authId}',
            path: new UriParams(['authId' => $authId]),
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
            responses: [200 => SecurityResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAuthId(
        string $authId,
        NoIdSecurityRequest $body,
        ?Connector $connector = null,
    ): IdOnlySecurityResponse {
        /** @var IdOnlySecurityResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/subscriptions/1/security/{authId}',
            path: new UriParams(['authId' => $authId]),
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
            responses: [200 => IdOnlySecurityResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
