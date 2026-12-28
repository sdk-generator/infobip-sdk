<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\ContactInformation;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PushApiErrorResponse, PushApiInstance};
use \InfobipSDK\Headers\People\Resource2\ContactInformation\Push\ByPushRegId\{Get, Patch};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PushApi extends InfobipSDK
{
    public static function getByPushRegId(
        string $pushRegId,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): PushApiInstance {
        /** @var PushApiInstance $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/people/2/contactInformation/push/{pushRegId}',
            path: new UriParams(['pushRegId' => $pushRegId]),
            headers: $headers,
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
            responses: [200 => PushApiInstance::class, 400 => PushApiErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByPushRegId(
        string $pushRegId,
        PushApiInstance $body,
        Patch $headers = new Patch(),
        ?Connector $connector = null,
    ): PushApiInstance {
        /** @var PushApiInstance $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/2/contactInformation/push/{pushRegId}',
            path: new UriParams(['pushRegId' => $pushRegId]),
            headers: $headers,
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
            responses: [200 => PushApiInstance::class, 400 => PushApiErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
