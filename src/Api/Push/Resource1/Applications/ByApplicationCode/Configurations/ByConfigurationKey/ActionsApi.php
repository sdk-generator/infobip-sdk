<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ActionRequest, ActionsResponse, ApiException, WhatsappApiException};
use \InfobipSDK\DTOs\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get\ActionResponse;
use \InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions;
use \InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\ByActionKey;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ActionsApi extends InfobipSDK
{
    public static function getByApplicationCodeAndConfigurationKey(
        Actions $path,
        ?Connector $connector = null,
    ): ActionsResponse {
        /** @var ActionsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions',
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
            responses: [200 => ActionsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByApplicationCodeAndConfigurationKey(
        Actions $path,
        ActionRequest $body,
        ?Connector $connector = null,
    ): ActionResponse {
        /** @var ActionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions',
            path: $path,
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
            responses: [200 => ActionResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApplicationCodeAndConfigurationKeyAndActionKey(
        ByActionKey $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions/{actionKey}',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
