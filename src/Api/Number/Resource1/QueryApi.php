<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Number\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, NcQueryRequest, NcResponse, WhatsappApiException};
use \InfobipSDK\Enums\Number\Resource1\Query\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class QueryApi extends InfobipSDK
{
    public static function post(
        NcQueryRequest|null $body = null,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): NcResponse {
        $connector = self::connection($connector);
        /** @var NcResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number/1/query',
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
            responses: [200 => ['application/json' => NcResponse::class, 'application/xml' => NcResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
