<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotApiModel,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPage,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse
};
use \InfobipSDK\Query\LimitOrderByPageQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas1BotsApi extends InfobipSDK
{
    public static function get(
        ?LimitOrderByPageQuery $query = null,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPage {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/bots',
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPage::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotApiModel $body,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/bots',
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByBotId(
        string $botId,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/1/bots/{botId}',
            path: new UriParams(['botId' => $botId]),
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBotId(
        string $botId,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/bots/{botId}',
            path: new UriParams(['botId' => $botId]),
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBotId(
        string $botId,
        N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotApiModel $body,
        ?Connector $connector = null,
    ): N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot {
        /** @var N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/1/bots/{botId}',
            path: new UriParams(['botId' => $botId]),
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
            responses: [200 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Bot::class, 400 => N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
