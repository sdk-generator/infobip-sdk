<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Messenger\Resource1\Pages\ByPageId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\PageMarketingSubscriptionResponseArray;
use \InfobipSDK\DTOs\{ApiError, PagedMarketingSubscriptionsResponse};
use \InfobipSDK\Path\Messenger\Resource1\Pages\ByPageId\Subscriptions\ByNotificationMessagesToken;
use \InfobipSDK\Query\Messenger\Resource1\Pages\ByPageId\Subscriptions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends InfobipSDK
{
    public static function getByPageId(
        string $pageId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): PagedMarketingSubscriptionsResponse|PageMarketingSubscriptionResponseArray {
        /** @var PagedMarketingSubscriptionsResponse|PageMarketingSubscriptionResponseArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/messenger/1/pages/{pageId}/subscriptions',
            path: new UriParams(['pageId' => $pageId]),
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
            responses: [200 => ['object' => PagedMarketingSubscriptionsResponse::class, 'array' => PageMarketingSubscriptionResponseArray::class], 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => null, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByPageIdAndNotificationMessagesToken(
        ByNotificationMessagesToken $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/messenger/1/pages/{pageId}/subscriptions/{notificationMessagesToken}',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
