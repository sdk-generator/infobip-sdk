<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\IpManagement;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, IpDomainResponse};
use \InfobipSDK\Path\Email\Resource1\IpManagement\Domains\ByDomainId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DomainsApi extends InfobipSDK
{
    public static function getByDomainId(
        ByDomainId $path,
        ?Connector $connector = null,
    ): IpDomainResponse {
        /** @var IpDomainResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/ip-management/domains/{domainId}',
            path: $path,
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
            responses: [200 => IpDomainResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
