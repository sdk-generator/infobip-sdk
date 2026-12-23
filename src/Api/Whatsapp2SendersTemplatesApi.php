<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, AuthenticationTemplateApiResponse, AuthenticationTemplatePublicApiRequest,
    DefaultMarketingTemplateApiResponse, DefaultMarketingTemplatePublicApiRequest, DefaultTemplateApiResponse,
    DefaultTemplatePublicApiRequest, TemplateEditRequest, TemplatesResponse2
};
use \InfobipSDK\Path\{IdSenderPath1041a888, IdSenderPath1815d127};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class Whatsapp2SendersTemplatesApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?Connector $connector = null,
    ): TemplatesResponse2 {
        /** @var TemplatesResponse2 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/2/senders/{sender}/templates',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => TemplatesResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        string $sender,
        AuthenticationTemplatePublicApiRequest|DefaultMarketingTemplatePublicApiRequest|DefaultTemplatePublicApiRequest $body,
        ?Connector $connector = null,
    ): AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse {
        /** @var AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/2/senders/{sender}/templates',
            path: new UriParams(['sender' => $sender]),
            body: $body,
            contentType: 'application/json',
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
            responses: [201 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderAndId(
        IdSenderPath1815d127 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/whatsapp/2/senders/{sender}/templates/{id}',
            path: $path,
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
            responses: [204 => null, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndId(
        IdSenderPath1041a888 $path,
        ?Connector $connector = null,
    ): AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse {
        /** @var AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/2/senders/{sender}/templates/{id}',
            path: $path,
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderAndId(
        IdSenderPath1041a888 $path,
        TemplateEditRequest $body,
        ?Connector $connector = null,
    ): AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse {
        /** @var AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/whatsapp/2/senders/{sender}/templates/{id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
