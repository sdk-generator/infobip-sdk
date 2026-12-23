<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException,
    N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02OmniAdvancedRequest,
    N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Omni1AdvancedApi extends InfobipSDK
{
    public static function post(
        N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02OmniAdvancedRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse {
        $connector = self::connection($connector);
        /** @var N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/omni/1/advanced',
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
            responses: [200 => ['application/json' => N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse::class, 'application/xml' => N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
