<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatusCodeResponse, TemplateApiResponse, TemplateResultPage};
use \InfobipSDK\Path\Ccaas\Resource1\Templates\ByTemplateId;
use \InfobipSDK\Query\Ccaas\Resource1\Templates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TemplatesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): TemplateResultPage {
        /** @var TemplateResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/templates',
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
            responses: [200 => TemplateResultPage::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByTemplateId(
        ByTemplateId $path,
        ?Connector $connector = null,
    ): TemplateApiResponse {
        /** @var TemplateApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/templates/{templateId}',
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
            responses: [200 => TemplateApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
