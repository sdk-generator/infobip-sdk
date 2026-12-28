<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\Persons;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MatchRequest, MatchResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MatchModelApi extends InfobipSDK
{
    public static function post(
        MatchRequest $body,
        ?Connector $connector = null,
    ): MatchResponse {
        /** @var MatchResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/persons/match',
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
            responses: [200 => MatchResponse::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => stdClass::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
