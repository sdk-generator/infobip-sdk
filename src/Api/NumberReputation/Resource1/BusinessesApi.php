<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberReputation\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, HiyaBusinessPage, PublicBusiness, PublicCreateBusinessRequest, PublicCreateBusinessResponse,
    WhatsappApiException
};
use \InfobipSDK\Query\NumberReputation\Resource1\Businesses\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BusinessesApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): HiyaBusinessPage {
        /** @var HiyaBusinessPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-reputation/1/businesses',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => HiyaBusinessPage::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        PublicCreateBusinessRequest $body,
        ?Connector $connector = null,
    ): PublicCreateBusinessResponse {
        /** @var PublicCreateBusinessResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-reputation/1/businesses',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => PublicCreateBusinessResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByBusinessId(
        string $businessId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/number-reputation/1/businesses/{businessId}',
            path: new UriParams(['businessId' => $businessId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        );
    }

    public static function getByBusinessId(
        string $businessId,
        ?Connector $connector = null,
    ): PublicBusiness {
        /** @var PublicBusiness $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-reputation/1/businesses/{businessId}',
            path: new UriParams(['businessId' => $businessId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => PublicBusiness::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBusinessId(
        string $businessId,
        PublicCreateBusinessRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/number-reputation/1/businesses/{businessId}',
            path: new UriParams(['businessId' => $businessId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [202 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        );
    }
}
