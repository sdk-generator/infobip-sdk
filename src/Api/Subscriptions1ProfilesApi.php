<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fNoIdProfileRequest,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfilePage,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequest,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponse
};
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
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfilePage {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfilePage $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfilePage::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateProfileResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequest $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse $result */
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
            responses: [201 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByProfileId(
        string $profileId,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByProfileId(
        string $profileId,
        N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fNoIdProfileRequest $body,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse $result */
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
