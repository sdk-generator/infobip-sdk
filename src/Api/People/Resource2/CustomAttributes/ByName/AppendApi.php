<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\CustomAttributes\ByName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{NullableMixeds, ValueMap};
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\People\Resource2\Companies\Get\ApiException as GetApiException;
use \InfobipSDK\Query\People\Resource2\CustomAttributes\ByName\Append\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AppendApi extends InfobipSDK
{
    public static function postByName(
        string $name,
        ValueMap|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): NullableMixeds {
        /** @var NullableMixeds $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/customAttributes/{name}/append',
            path: new UriParams(['name' => $name]),
            query: $query,
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => NullableMixeds::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => GetApiException::class, 'application/xml' => GetApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
