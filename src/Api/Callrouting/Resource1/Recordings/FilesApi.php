<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Callrouting\Resource1\Recordings;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, RecordingNotFoundException, RecordingServiceException};
use \InfobipSDK\Headers\Callrouting\Resource1\Recordings\Files\ByFileId\Get as ByFileIdGet;
use \InfobipSDK\Query\Callrouting\Resource1\Recordings\Files\ByFileId\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FilesApi extends InfobipSDK
{
    public static function getByFileId(
        string $fileId,
        ?Get $query = null,
        ByFileIdGet $headers = new ByFileIdGet(),
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/callrouting/1/recordings/files/{fileId}',
            path: new UriParams(['fileId' => $fileId]),
            query: $query,
            headers: $headers,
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
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => RecordingServiceException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => RecordingNotFoundException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
