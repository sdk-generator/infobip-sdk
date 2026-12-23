<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetMessengerMarketingSubscriptionsResponse200List;
use \InfobipSDK\DTOs\{ApiError, PagedMarketingSubscriptionsResponse};
use \InfobipSDK\Path\NotificationMessagesTokenPageIdPath;
use \InfobipSDK\Query\GetMessengerMarketingSubscriptionsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Messenger1PagesSubscriptionsApi extends InfobipSDK
{
    public static function getByPageId(
        string $pageId,
        ?GetMessengerMarketingSubscriptionsQuery $query = null,
        ?Connector $connector = null,
    ): PagedMarketingSubscriptionsResponse|GetMessengerMarketingSubscriptionsResponse200List {
        /** @var PagedMarketingSubscriptionsResponse|GetMessengerMarketingSubscriptionsResponse200List $result */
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
            responses: [200 => ['object' => PagedMarketingSubscriptionsResponse::class, 'array' => GetMessengerMarketingSubscriptionsResponse200List::class], 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => null, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByPageIdAndNotificationMessagesToken(
        NotificationMessagesTokenPageIdPath $path,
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
