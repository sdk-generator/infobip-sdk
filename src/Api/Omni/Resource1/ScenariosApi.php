<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Omni\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ScenariosResponse, WhatsappApiException};
use \InfobipSDK\DTOs\Omni\Resource1\Scenarios\Get\Scenario;
use \InfobipSDK\DTOs\Omni\Resource1\Scenarios\Post\CreateOrUpdateScenarioRequest;
use \InfobipSDK\Enums\Omni\Resource1\Scenarios\ByScenarioKey\Put\ContentType as PutContentType;
use \InfobipSDK\Enums\Omni\Resource1\Scenarios\Post\ContentType;
use \InfobipSDK\Query\Omni\Resource1\Scenarios\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ScenariosApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): ScenariosResponse {
        $connector = self::connection($connector);
        /** @var ScenariosResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/scenarios',
            query: $query,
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
            responses: [200 => ['application/json' => ScenariosResponse::class, 'application/xml' => ScenariosResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateOrUpdateScenarioRequest $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Scenario {
        $connector = self::connection($connector);
        /** @var Scenario $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/omni/1/scenarios',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [201 => ['application/json' => Scenario::class, 'application/xml' => Scenario::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByScenarioKey(
        string $scenarioKey,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Scenario {
        $connector = self::connection($connector);
        /** @var Scenario $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/scenarios/{scenarioKey}',
            path: new UriParams(['scenarioKey' => $scenarioKey]),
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
            responses: [200 => ['application/json' => Scenario::class, 'application/xml' => Scenario::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 409 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByScenarioKey(
        string $scenarioKey,
        CreateOrUpdateScenarioRequest $body,
        ?PutContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Scenario {
        $connector = self::connection($connector);
        /** @var Scenario $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/omni/1/scenarios/{scenarioKey}',
            path: new UriParams(['scenarioKey' => $scenarioKey]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => Scenario::class, 'application/xml' => Scenario::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 409 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
