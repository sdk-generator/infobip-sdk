<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateRequest,
    N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateResponse,
    N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbModifiedTemplateResponse
};
use \InfobipSDK\Query\GetBrandMessageTemplatesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KakaoBrandMessages1TemplatesApi extends InfobipSDK
{
    public static function get(
        ?GetBrandMessageTemplatesQuery $query = null,
        ?Connector $connector = null,
    ): N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbModifiedTemplateResponse {
        /** @var N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbModifiedTemplateResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-brand-messages/1/templates',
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
            responses: [200 => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbModifiedTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateRequest $body,
        ?Connector $connector = null,
    ): N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateResponse {
        /** @var N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/kakao-brand-messages/1/templates',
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
            responses: [200 => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByTemplateCode(
        string $templateCode,
        N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbCreateTemplateRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/kakao-brand-messages/1/templates/{templateCode}',
            path: new UriParams(['templateCode' => $templateCode]),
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
