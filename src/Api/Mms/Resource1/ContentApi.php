<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Mms\Resource1;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\Mms\Resource1\Content\Post\UploadBinaryResult;
use \InfobipSDK\Headers\Mms\Resource1\Content\Post;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentApi extends InfobipSDK
{
    public static function post(
        string|StreamInterface $body,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): UploadBinaryResult {
        /** @var UploadBinaryResult $result */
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
            responses: [200 => UploadBinaryResult::class, 400 => stdClass::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
