<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateQueueApiRequest,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueResultPage,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2UpdateQueueApiRequest
};
use \InfobipSDK\Query\GetQueuesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas1QueuesApi extends InfobipSDK
{
    public static function get(
        ?GetQueuesQuery $query = null,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueResultPage {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/queues',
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueResultPage::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateQueueApiRequest $body,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/queues',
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByQueueId(
        string $queueId,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/queues/{queueId}',
            path: new UriParams(['queueId' => $queueId]),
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

    public static function putByQueueId(
        string $queueId,
        E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2UpdateQueueApiRequest $body,
        ?Connector $connector = null,
    ): E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel {
        /** @var E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/queues/{queueId}',
            path: new UriParams(['queueId' => $queueId]),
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
            responses: [200 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel::class, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
