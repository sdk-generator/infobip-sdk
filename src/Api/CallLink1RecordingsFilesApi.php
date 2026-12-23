<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException};
use \InfobipSDK\Headers\RangeHeaders2bd063e0;
use \InfobipSDK\Query\LocationQuery1fbb72af;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallLink1RecordingsFilesApi extends InfobipSDK
{
    public static function getByFileId(
        string $fileId,
        ?LocationQuery1fbb72af $query = null,
        RangeHeaders2bd063e0 $headers = new RangeHeaders2bd063e0(),
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/call-link/1/recordings/files/{fileId}',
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
            responses: [200 => ResponseInterface::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
