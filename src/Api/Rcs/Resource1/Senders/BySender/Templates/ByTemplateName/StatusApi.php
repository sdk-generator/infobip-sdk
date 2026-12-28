<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RcsTemplateApiDetailedStatusResponse};
use \InfobipSDK\Path\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName\Status;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusApi extends InfobipSDK
{
    public static function getBySenderAndTemplateName(
        Status $path,
        ?Connector $connector = null,
    ): RcsTemplateApiDetailedStatusResponse {
        /** @var RcsTemplateApiDetailedStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}/status',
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
            responses: [200 => RcsTemplateApiDetailedStatusResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
