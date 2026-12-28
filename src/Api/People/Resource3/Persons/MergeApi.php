<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource3\Persons;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MergeRequestDocsSchema};
use \InfobipSDK\DTOs\People\Resource3\Persons\Merge\Post\Response207;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MergeApi extends InfobipSDK
{
    public static function post(
        MergeRequestDocsSchema $body,
        ?Connector $connector = null,
    ): Response207 {
        /** @var Response207 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/3/persons/merge',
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
            responses: [207 => Response207::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
