<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DocumentUploadMetadata, WhatsappApiException};
use \InfobipSDK\DTOs\NumberRegistration\Resource1\Documents\Post\UploadDocumentApiDoc;
use \InfobipSDK\Headers\NumberRegistration\Resource1\Documents\ByDocumentId\Get\Response200;
use \InfobipSDK\Query\NumberRegistration\Resource1\Documents\Post;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DocumentsApi extends InfobipSDK
{
    public static function post(
        UploadDocumentApiDoc|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): DocumentUploadMetadata {
        /** @var DocumentUploadMetadata $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/documents',
            query: $query,
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [201 => DocumentUploadMetadata::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByDocumentId(
        string $documentId,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/documents/{documentId}',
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
            stream: true,
            responses: [200 => ResponseInterface::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
