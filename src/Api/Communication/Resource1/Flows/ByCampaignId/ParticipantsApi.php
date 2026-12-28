<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Communication\Resource1\Flows\ByCampaignId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ExceptionResponse, FlowPersonRequest};
use \InfobipSDK\Query\Communication\Resource1\Flows\ByCampaignId\Participants\{Delete, Post};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ParticipantsApi extends InfobipSDK
{
    public static function deleteByCampaignId(
        int $campaignId,
        ?Delete $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/communication/1/flows/{campaignId}/participants',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [200 => null, 400 => ExceptionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ExceptionResponse::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function postByCampaignId(
        int $campaignId,
        FlowPersonRequest|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/communication/1/flows/{campaignId}/participants',
            path: new UriParams(['campaignId' => $campaignId]),
            query: $query,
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
            responses: [200 => null, 400 => ExceptionResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ExceptionResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
