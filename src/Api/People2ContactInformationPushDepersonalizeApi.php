<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PushApiErrorResponse};
use \InfobipSDK\Headers\AppCodeHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class People2ContactInformationPushDepersonalizeApi extends InfobipSDK
{
    public static function postByPushRegId(
        string $pushRegId,
        AppCodeHeaders $headers = new AppCodeHeaders(),
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/people/2/contactInformation/push/{pushRegId}/depersonalize',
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
            responses: [200 => null, 400 => PushApiErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
