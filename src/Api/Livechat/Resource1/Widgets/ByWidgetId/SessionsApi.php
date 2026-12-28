<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Livechat\Resource1\Widgets\ByWidgetId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\Path\Livechat\Resource1\Widgets\ByWidgetId\Sessions\BySessionId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SessionsApi extends InfobipSDK
{
    public static function deleteByWidgetIdAndSessionId(
        BySessionId $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/livechat/1/widgets/{widgetId}/sessions/{sessionId}',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
