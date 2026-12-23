<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AlphaCoverageKey,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleCoverageKey,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberCoverageKey,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelCoverageKey,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsCoverageKey,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberCoverageKey
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Resources1CoverageLookupApi extends InfobipSDK
{
    public static function post(
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AlphaCoverageKey|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleCoverageKey|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberCoverageKey|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelCoverageKey|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsCoverageKey|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberCoverageKey $body,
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
