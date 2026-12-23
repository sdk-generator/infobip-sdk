<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusRequest,
    A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse, ApiException,
    N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\BulkIdQuery2cd96447;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Tts3BulksStatusApi extends InfobipSDK
{
    public static function get(
        BulkIdQuery2cd96447 $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse {
        $connector = self::connection($connector);
        /** @var A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tts/3/bulks/status',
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
            responses: [200 => ['application/json' => A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse::class, 'application/xml' => A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse::class], 400 => ['application/json' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 'application/xml' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 'application/xml' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        BulkIdQuery2cd96447 $query,
        A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse {
        $connector = self::connection($connector);
        /** @var A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/tts/3/bulks/status',
            query: $query,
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
            responses: [200 => ['application/json' => A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse::class, 'application/xml' => A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse::class], 400 => ['application/json' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 'application/xml' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 'application/xml' => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
