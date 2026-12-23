<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Models\ValidationException;
use \SDKRuntime\Request\UriParams;

final class Ccaas1ConversationsMetadataApi extends InfobipSDK
{
    public static function deleteByConversationId(
        string $conversationId,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/conversations/{conversationId}/metadata',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConversationId(
        string $conversationId,
        ?Connector $connector = null,
    ): string {
        /** @var string $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/conversations/{conversationId}/metadata',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => 'string', 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByConversationId(
        string $conversationId,
        stdClass $body,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse {
        if ((array) $body === []) {
            throw new ValidationException(self::class, 'body', 'minProperties');
        }
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/1/conversations/{conversationId}/metadata',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByConversationId(
        string $conversationId,
        stdClass $body,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse {
        if ((array) $body === []) {
            throw new ValidationException(self::class, 'body', 'minProperties');
        }
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/conversations/{conversationId}/metadata',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
