<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    AlphaCoverageKey, ApiException, AppleCoverageKey, NumberCoverageKey, OpenChannelCoverageKey, RcsCoverageKey,
    ViberCoverageKey
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CoverageLookupApi extends InfobipSDK
{
    public static function post(
        AlphaCoverageKey|AppleCoverageKey|NumberCoverageKey|OpenChannelCoverageKey|RcsCoverageKey|ViberCoverageKey $body,
        ?Connector $connector = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/coverage-lookup',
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
            responses: [200 => stdClass::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
