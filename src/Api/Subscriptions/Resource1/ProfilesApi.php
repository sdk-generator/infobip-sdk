<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ProfilePage, WhatsappApiException};
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\ByProfileId\Put\NoIdProfileRequest;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get\ProfileResponse;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post\{IdOnlyProfileResponse, ProfileRequest};
use \InfobipSDK\Headers\Subscriptions\Resource1\Profiles\Post\Response201;
use \InfobipSDK\Query\Subscriptions\Resource1\Profiles\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProfilesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ProfilePage {
        /** @var ProfilePage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/profiles',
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
            responses: [200 => ProfilePage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function post(
        ProfileRequest $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): IdOnlyProfileResponse {
        /** @var IdOnlyProfileResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/1/profiles',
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
            responses: [201 => IdOnlyProfileResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): IdOnlyProfileResponse {
        /** @var IdOnlyProfileResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/subscriptions/1/profiles/{profileId}',
            path: new UriParams(['profileId' => $profileId]),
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
            responses: [200 => IdOnlyProfileResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): ProfileResponse {
        /** @var ProfileResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/profiles/{profileId}',
            path: new UriParams(['profileId' => $profileId]),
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
            responses: [200 => ProfileResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByProfileId(
        string $profileId,
        NoIdProfileRequest $body,
        ?Connector $connector = null,
    ): IdOnlyProfileResponse {
        /** @var IdOnlyProfileResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/subscriptions/1/profiles/{profileId}',
            path: new UriParams(['profileId' => $profileId]),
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
            responses: [200 => IdOnlyProfileResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
