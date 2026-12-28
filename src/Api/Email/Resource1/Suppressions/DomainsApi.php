<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\Suppressions;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, DomainInfoPageResponse};
use \InfobipSDK\Query\Email\Resource1\Suppressions\Domains\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DomainsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): DomainInfoPageResponse {
        /** @var DomainInfoPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/suppressions/domains',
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
            responses: [200 => DomainInfoPageResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
