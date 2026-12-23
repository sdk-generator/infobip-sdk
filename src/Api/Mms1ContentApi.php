<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, UploadBinaryResult2};
use \InfobipSDK\Headers\XContentIdXMediaTypeXValidityPeriodMinutesHeaders8fab959f;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Mms1ContentApi extends InfobipSDK
{
    public static function post(
        string|StreamInterface $body,
        XContentIdXMediaTypeXValidityPeriodMinutesHeaders8fab959f $headers = new XContentIdXMediaTypeXValidityPeriodMinutesHeaders8fab959f(),
        ?Connector $connector = null,
    ): UploadBinaryResult2 {
        /** @var UploadBinaryResult2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mms/1/content',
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
            responses: [200 => UploadBinaryResult2::class, 400 => stdClass::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
