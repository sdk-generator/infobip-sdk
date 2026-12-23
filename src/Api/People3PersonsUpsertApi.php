<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertRequestDocsSchema,
    UpsertPersonsFullResponse207, UpsertPersonsPartialResponse207
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class People3PersonsUpsertApi extends InfobipSDK
{
    public static function patch(
        N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertRequestDocsSchema $body,
        ?Connector $connector = null,
    ): UpsertPersonsPartialResponse207 {
        /** @var UpsertPersonsPartialResponse207 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/3/persons/upsert',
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
            responses: [207 => UpsertPersonsPartialResponse207::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertRequestDocsSchema $body,
        ?Connector $connector = null,
    ): UpsertPersonsFullResponse207 {
        /** @var UpsertPersonsFullResponse207 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/people/3/persons/upsert',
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
            responses: [207 => UpsertPersonsFullResponse207::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
