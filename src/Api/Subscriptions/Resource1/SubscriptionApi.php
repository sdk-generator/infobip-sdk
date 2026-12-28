<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SubscriptionPage, WhatsappApiException};
use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post\IdOnlySubscriptionResponse;
use \InfobipSDK\Headers\Subscriptions\Resource1\Subscription\ByChannel\Post\Response201;
use \InfobipSDK\Path\Subscriptions\Resource1\Subscription\ByChannel;
use \InfobipSDK\Query\Subscriptions\Resource1\Subscription\ByChannel\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubscriptionApi extends InfobipSDK
{
    public static function getByChannel(
        ByChannel $path,
        ?Get $query = null,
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
            responses: [200 => SubscriptionPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByChannel(
        ByChannel $path,
        stdClass $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): IdOnlySubscriptionResponse {
        /** @var IdOnlySubscriptionResponse $result */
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
            responses: [201 => IdOnlySubscriptionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
