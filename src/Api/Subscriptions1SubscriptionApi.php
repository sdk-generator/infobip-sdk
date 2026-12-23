<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, Subscription, Subscription2, SubscriptionPage};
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
    ): SubscriptionPage {
        /** @var SubscriptionPage $result */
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
            responses: [200 => SubscriptionPage::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
    ): Subscription {
        /** @var Subscription $result */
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
            responses: [201 => Subscription::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByChannelAndSubscriptionId(
        ChannelSubscriptionIdPathd5544173 $path,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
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
            responses: [200 => Subscription::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByChannelAndSubscriptionId(
        ChannelSubscriptionIdPathda5ee96d $path,
        ?Connector $connector = null,
    ): Subscription2 {
        /** @var Subscription2 $result */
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
            responses: [200 => Subscription2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByChannelAndSubscriptionId(
        ChannelSubscriptionIdPath0ca3ffd8 $path,
        stdClass $body,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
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
            responses: [200 => Subscription::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
