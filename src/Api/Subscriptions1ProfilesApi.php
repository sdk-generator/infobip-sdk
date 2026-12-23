<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, Profile2, Profile3, Profile4, Profile5, ProfilePage};
use \InfobipSDK\Headers\CreateProfileResponse201Headers;
use \InfobipSDK\Query\PageSizeQuery290ab6a8;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Subscriptions1ProfilesApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery290ab6a8 $query = null,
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
            responses: [200 => ProfilePage::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateProfileResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        Profile4 $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Profile2 {
        /** @var Profile2 $result */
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
            responses: [201 => Profile2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): Profile2 {
        /** @var Profile2 $result */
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
            responses: [200 => Profile2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): Profile5 {
        /** @var Profile5 $result */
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
            responses: [200 => Profile5::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByProfileId(
        string $profileId,
        Profile3 $body,
        ?Connector $connector = null,
    ): Profile2 {
        /** @var Profile2 $result */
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
            responses: [200 => Profile2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
