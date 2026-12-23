<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionRequest,
    C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionResponse,
    C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionsResponse,
    N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException
};
use \InfobipSDK\Path\{ActionKeyApplicationCodeConfigurationKeyPath, ApplicationCodeConfigurationKeyPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1ApplicationsConfigurationsActionsApi extends InfobipSDK
{
    public static function getByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionsResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionsResponse $result */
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
        C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionRequest $body,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionResponse $result */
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ActionResponse::class, 400 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
