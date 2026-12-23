<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateTriggerApiRequest,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abPatchTriggerApiRequest,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResultPage,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateTriggerApiRequest
};
use \InfobipSDK\Query\GetConversationFormTriggersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas2ConversationFormsTriggersApi extends InfobipSDK
{
    public static function get(
        ?GetConversationFormTriggersQuery $query = null,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResultPage {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/triggers',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResultPage::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateTriggerApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/2/conversation-forms/triggers',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            uri: '/ccaas/2/conversation-forms/triggers/{id}',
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
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/triggers/{id}',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abPatchTriggerApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/2/conversation-forms/triggers/{id}',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateTriggerApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/2/conversation-forms/triggers/{id}',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
