<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ActionRequest, ActionResponse2, ActionsResponse, ApiException};
use \InfobipSDK\Path\{ActionKeyApplicationCodeConfigurationKeyPath, ApplicationCodeConfigurationKeyPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1ApplicationsConfigurationsActionsApi extends InfobipSDK
{
    public static function getByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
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
            responses: [200 => ActionsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
        ActionRequest $body,
        ?Connector $connector = null,
    ): ActionResponse2 {
        /** @var ActionResponse2 $result */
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
            responses: [200 => ActionResponse2::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApplicationCodeAndConfigurationKeyAndActionKey(
        ActionKeyApplicationCodeConfigurationKeyPath $path,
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
