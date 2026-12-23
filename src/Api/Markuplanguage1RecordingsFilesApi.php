<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException};
use \InfobipSDK\Headers\RangeHeaders2bd063e0;
use \InfobipSDK\Query\LocationQuery1d98cd9a;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Markuplanguage1RecordingsFilesApi extends InfobipSDK
{
    public static function getByFileId(
        string $fileId,
        ?LocationQuery1d98cd9a $query = null,
        RangeHeaders2bd063e0 $headers = new RangeHeaders2bd063e0(),
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/markuplanguage/1/recordings/files/{fileId}',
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
            responses: [200 => ResponseInterface::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
