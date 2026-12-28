<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    AlphaResourceFilter, ApiException, AppleResourceFilter, IbResourcesResponse, NumberResourceFilter,
    OpenChannelResourceFilter, RcsResourceFilter, ViberResourceFilter
};
use \InfobipSDK\Query\Resources\Resource1\Resources\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ResourcesApi extends InfobipSDK
{
    public static function post(
        AlphaResourceFilter|AppleResourceFilter|NumberResourceFilter|OpenChannelResourceFilter|RcsResourceFilter|ViberResourceFilter|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): IbResourcesResponse {
        /** @var IbResourcesResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/resources',
            query: $query,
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
            responses: [200 => IbResourcesResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
