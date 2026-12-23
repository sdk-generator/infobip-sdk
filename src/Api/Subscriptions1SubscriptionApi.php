<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionPage,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponse
};
use \InfobipSDK\Headers\CreateSubscriptionResponse201Headers;
use \InfobipSDK\Path\{
    ChannelPath, ChannelSubscriptionIdPath0ca3ffd8, ChannelSubscriptionIdPathd5544173, ChannelSubscriptionIdPathda5ee96d
};
use \InfobipSDK\Query\GetSubscriptionsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Subscriptions1SubscriptionApi extends InfobipSDK
{
    public static function getByChannel(
        ChannelPath $path,
        ?GetSubscriptionsQuery $query = null,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionPage {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/subscription/{channel}',
            path: $path,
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionPage::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateSubscriptionResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByChannel(
        ChannelPath $path,
        stdClass $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/1/subscription/{channel}',
            path: $path,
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
            responses: [201 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByChannelAndSubscriptionId(
        ChannelSubscriptionIdPathd5544173 $path,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/subscriptions/1/subscription/{channel}/{subscriptionId}',
            path: $path,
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByChannelAndSubscriptionId(
        ChannelSubscriptionIdPathda5ee96d $path,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/1/subscription/{channel}/{subscriptionId}',
            path: $path,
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByChannelAndSubscriptionId(
        ChannelSubscriptionIdPath0ca3ffd8 $path,
        stdClass $body,
        ?Connector $connector = null,
    ): N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse {
        /** @var N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/subscriptions/1/subscription/{channel}/{subscriptionId}',
            path: $path,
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
            responses: [200 => N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySubscriptionResponse::class, 400 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 429 => D20db567f3e57223af6c81b075b50f0bc0d564bb5690e0ef2603138160aca7f3ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
