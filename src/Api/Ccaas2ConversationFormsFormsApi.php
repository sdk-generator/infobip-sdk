<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateFormApiRequest,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPage,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse,
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFormApiRequest
};
use \InfobipSDK\Query\GetConversationFormsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas2ConversationFormsFormsApi extends InfobipSDK
{
    public static function get(
        ?GetConversationFormsQuery $query = null,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPage {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/forms',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPage::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateFormApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/2/conversation-forms/forms',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            uri: '/ccaas/2/conversation-forms/forms/{id}',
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
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversation-forms/forms/{id}',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFormApiRequest $body,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/2/conversation-forms/forms/{id}',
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
