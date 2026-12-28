<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource3;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\EventBatchResourceRequest;
use \InfobipSDK\DTOs\{ApiException, ProblemDetailsResponse};
use \InfobipSDK\Enums\People\Resource3\Events\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EventsApi extends InfobipSDK
{
    public static function post(
        EventBatchResourceRequest|null $body = null,
        ?ContentType $contentType = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/people/3/events',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [202 => null, 400 => ['application/json' => ProblemDetailsResponse::class, 'application/json-patch+json' => ProblemDetailsResponse::class, 'text/json' => ProblemDetailsResponse::class, 'application/*+json' => ProblemDetailsResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
