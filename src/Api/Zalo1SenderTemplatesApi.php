<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PageTemplate, TemplateInfo};
use \InfobipSDK\Path\SenderTemplateNamePath9a2830a4;
use \InfobipSDK\Query\GetZaloTemplatesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Zalo1SenderTemplatesApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?GetZaloTemplatesQuery $query = null,
        ?Connector $connector = null,
    ): PageTemplate {
        /** @var PageTemplate $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/zalo/1/sender/{sender}/templates',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => PageTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySenderAndTemplateName(
        SenderTemplateNamePath9a2830a4 $path,
        ?Connector $connector = null,
    ): TemplateInfo {
        /** @var TemplateInfo $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/zalo/1/sender/{sender}/templates/{templateName}',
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
            responses: [200 => TemplateInfo::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
