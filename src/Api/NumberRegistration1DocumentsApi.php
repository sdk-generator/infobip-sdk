<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDocumentUploadMetadata,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUploadDocumentApiDoc,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \InfobipSDK\Headers\DownloadDocumentContentResponse200Headers;
use \InfobipSDK\Query\UploadDocumentMetadataQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1DocumentsApi extends InfobipSDK
{
    public static function post(
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUploadDocumentApiDoc|null $body = null,
        ?UploadDocumentMetadataQuery $query = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDocumentUploadMetadata {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDocumentUploadMetadata $result */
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
            responses: [201 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDocumentUploadMetadata::class, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DownloadDocumentContentResponse200Headers::fromResponse() HTTP 200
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
