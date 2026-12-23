<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaRequest,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsee08b2f2a5ad1f1ab
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LineOa1MessagesApi extends InfobipSDK
{
    public static function post(
        N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaRequest $body,
        ?Connector $connector = null,
    ): N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsee08b2f2a5ad1f1ab {
        /** @var N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsee08b2f2a5ad1f1ab $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/line-oa/1/messages',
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
            responses: [200 => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsee08b2f2a5ad1f1ab::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
