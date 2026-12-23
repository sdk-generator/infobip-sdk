<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiRequest,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse
};
use \InfobipSDK\Query\GetConversationsWaitingStrategiesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CcaasVoice2WaitingStrategiesApi extends InfobipSDK
{
    public static function get(
        ?GetConversationsWaitingStrategiesQuery $query = null,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/waiting-strategies',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiRequest $body,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/voice/2/waiting-strategies',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/voice/2/waiting-strategies/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/waiting-strategies/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiRequest $body,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/voice/2/waiting-strategies/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
