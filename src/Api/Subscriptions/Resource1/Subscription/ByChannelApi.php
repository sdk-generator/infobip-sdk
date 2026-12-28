<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Subscriptions\Resource1\Subscription;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Get\SubscriptionResponse;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post\IdOnlySubscriptionResponse;
use \InfobipSDK\Path\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByChannelApi extends InfobipSDK
{
    public static function deleteByChannelAndSubscriptionId(
        BySubscriptionId $path,
        ?Connector $connector = null,
    ): IdOnlySubscriptionResponse {
        /** @var IdOnlySubscriptionResponse $result */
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
            responses: [200 => IdOnlySubscriptionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByChannelAndSubscriptionId(
        BySubscriptionId $path,
        ?Connector $connector = null,
    ): SubscriptionResponse {
        /** @var SubscriptionResponse $result */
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
            responses: [200 => SubscriptionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByChannelAndSubscriptionId(
        BySubscriptionId $path,
        stdClass $body,
        ?Connector $connector = null,
    ): IdOnlySubscriptionResponse {
        /** @var IdOnlySubscriptionResponse $result */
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
            responses: [200 => IdOnlySubscriptionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
