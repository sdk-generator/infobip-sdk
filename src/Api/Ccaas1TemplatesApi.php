<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponse,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateResultPage
};
use \InfobipSDK\Path\TemplateIdPath5113ca7d;
use \InfobipSDK\Query\GetTemplatesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Ccaas1TemplatesApi extends InfobipSDK
{
    public static function get(
        ?GetTemplatesQuery $query = null,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateResultPage {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateResultPage $result */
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateResultPage::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByTemplateId(
        TemplateIdPath5113ca7d $path,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponse {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponse $result */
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
