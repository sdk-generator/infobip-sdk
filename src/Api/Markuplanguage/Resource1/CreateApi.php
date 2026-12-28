<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Markuplanguage\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MarkupRequest, MarkupResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CreateApi extends InfobipSDK
{
    public static function post(
        MarkupRequest $body,
        ?Connector $connector = null,
    ): MarkupResponse {
        /** @var MarkupResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/markuplanguage/1/create',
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
            responses: [201 => MarkupResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
