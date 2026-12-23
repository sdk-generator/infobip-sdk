<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiErrorResponse, ApiException, UploadBinaryResult};
use \InfobipSDK\Headers\XContentIdXMediaTypeXValidityPeriodMinutesHeaders96f6cf64;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1ContentApi extends InfobipSDK
{
    public static function post(
        string|StreamInterface|null $body = null,
        XContentIdXMediaTypeXValidityPeriodMinutesHeaders96f6cf64 $headers = new XContentIdXMediaTypeXValidityPeriodMinutesHeaders96f6cf64(),
        ?Connector $connector = null,
    ): UploadBinaryResult {
        /** @var UploadBinaryResult $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/1/content',
            headers: $headers,
            body: $body,
            contentType: 'application/octet-stream',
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
            responses: [200 => UploadBinaryResult::class, 400 => ApiErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
