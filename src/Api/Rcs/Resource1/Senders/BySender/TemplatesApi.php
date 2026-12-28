<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders\BySender;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\RcsTemplateListItemArray;
use \InfobipSDK\DTOs\{
    ApiError, CreateRcsTemplateRequest, RcsTemplate, RcsTemplateCardContent, RcsTemplateCarouselContent,
    RcsTemplateTextContent, RcsTemplateTextWithPdfContent
};
use \InfobipSDK\Path\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;
use \InfobipSDK\Query\Rcs\Resource1\Senders\BySender\Templates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TemplatesApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?Get $query = null,
        ?Connector $connector = null,
    ): RcsTemplateListItemArray {
        /** @var RcsTemplateListItemArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/{sender}/templates',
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
            responses: [200 => RcsTemplateListItemArray::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        string $sender,
        CreateRcsTemplateRequest $body,
        ?Connector $connector = null,
    ): RcsTemplate {
        /** @var RcsTemplate $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/1/senders/{sender}/templates',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => RcsTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderAndTemplateName(
        ByTemplateName $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}',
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
            responses: [200 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndTemplateName(
        ByTemplateName $path,
        ?Connector $connector = null,
    ): RcsTemplate {
        /** @var RcsTemplate $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}',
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
            responses: [200 => RcsTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySenderAndTemplateName(
        ByTemplateName $path,
        RcsTemplateCardContent|RcsTemplateCarouselContent|RcsTemplateTextContent|RcsTemplateTextWithPdfContent $body,
        ?Connector $connector = null,
    ): RcsTemplate {
        /** @var RcsTemplate $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}',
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
            responses: [200 => RcsTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderAndTemplateName(
        ByTemplateName $path,
        RcsTemplateCardContent|RcsTemplateCarouselContent|RcsTemplateTextContent|RcsTemplateTextWithPdfContent $body,
        ?Connector $connector = null,
    ): RcsTemplate {
        /** @var RcsTemplate $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}',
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
            responses: [200 => RcsTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
