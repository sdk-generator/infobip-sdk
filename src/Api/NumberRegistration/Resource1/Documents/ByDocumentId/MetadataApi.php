<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Documents\ByDocumentId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DocumentUploadMetadata};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MetadataApi extends InfobipSDK
{
    public static function getByDocumentId(
        string $documentId,
        ?Connector $connector = null,
    ): DocumentUploadMetadata {
        /** @var DocumentUploadMetadata $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/documents/{documentId}/metadata',
            path: new UriParams(['documentId' => $documentId]),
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
            responses: [200 => DocumentUploadMetadata::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
