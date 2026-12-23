<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateFieldApiRequest,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldResultPageApiResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldApiRequest
};
use \InfobipSDK\Query\GetConversationFormFieldsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas2ConversationFormsFieldsApi extends InfobipSDK
{
    public static function get(
        ?GetConversationFormFieldsQuery $query = null,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldResultPageApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldResultPageApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/fields',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldResultPageApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateFieldApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/2/conversation-forms/fields',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/2/conversation-forms/fields/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/fields/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/2/conversation-forms/fields/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
