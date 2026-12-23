<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfDocumentIdentifier,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfUploadDocumentApiDoc
};
use \InfobipSDK\Headers\{DownloadDocumentResponse200Headers, UploadDocumentResponse201Headers};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Resources1DocumentsApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UploadDocumentResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfUploadDocumentApiDoc|null $body = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfDocumentIdentifier {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfDocumentIdentifier $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/documents',
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [201 => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfDocumentIdentifier::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByDocumentId(
        string $documentId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/resources/1/documents/{documentId}',
            path: new UriParams(['documentId' => $documentId]),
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
            responses: [204 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DownloadDocumentResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByDocumentId(
        string $documentId,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resources/1/documents/{documentId}',
            path: new UriParams(['documentId' => $documentId]),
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
            responses: [200 => ResponseInterface::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
