<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequest;
use \InfobipSDK\DTO\{
    ApiException, B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse
};
use \InfobipSDK\Enums\SendCustomEventsContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class People3EventsApi extends InfobipSDK
{
    public static function post(
        B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequest|null $body = null,
        ?SendCustomEventsContentType $contentType = null,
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
            responses: [202 => null, 400 => ['application/json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse::class, 'application/json-patch+json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse::class, 'text/json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse::class, 'application/*+json' => B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
