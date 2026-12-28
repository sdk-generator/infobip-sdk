<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Account;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AccountConfigurationRequest, ApiException, StatusCodeResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConfigurationApi extends InfobipSDK
{
    public static function put(
        AccountConfigurationRequest $body,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/account/configuration',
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
