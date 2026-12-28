<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Recordings;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PublicRecordingFile, WhatsappApiException};
use \InfobipSDK\Headers\Calls\Resource1\Recordings\Files\ByFileId\Get as ByFileIdGet;
use \InfobipSDK\Query\Calls\Resource1\Recordings\Files\ByFileId\{Delete, Get};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FilesApi extends InfobipSDK
{
    public static function deleteByFileId(
        string $fileId,
        ?Delete $query = null,
        ?Connector $connector = null,
    ): PublicRecordingFile {
        /** @var PublicRecordingFile $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/recordings/files/{fileId}',
            path: new UriParams(['fileId' => $fileId]),
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => PublicRecordingFile::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByFileId(
        string $fileId,
        ?Get $query = null,
        ByFileIdGet $headers = new ByFileIdGet(),
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/files/{fileId}',
            path: new UriParams(['fileId' => $fileId]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            stream: true,
            responses: [200 => ResponseInterface::class, 206 => ResponseInterface::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 416 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
