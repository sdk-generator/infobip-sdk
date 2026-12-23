<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\UpdateRoutingBody;
use \InfobipSDK\DTOs\{ApiException, RoutingRulesResultPage, StatusCodeResponse};
use \InfobipSDK\Query\GetRoutingQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Ccaas1RoutingApi extends InfobipSDK
{
    public static function delete(
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/routing',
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
            responses: [200 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?GetRoutingQuery $query = null,
        ?Connector $connector = null,
    ): RoutingRulesResultPage {
        /** @var RoutingRulesResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/routing',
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
            responses: [200 => RoutingRulesResultPage::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpdateRoutingBody $body,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/routing',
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
