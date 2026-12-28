<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource2\Senders\BySender;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, AuthenticationTemplateApiResponse, AuthenticationTemplatePublicApiRequest,
    DefaultMarketingTemplateApiResponse, DefaultMarketingTemplatePublicApiRequest, DefaultTemplateApiResponse,
    DefaultTemplatePublicApiRequest, TemplateEditRequest, WhatsappApiException
};
use \InfobipSDK\DTOs\Whatsapp\Resource2\Senders\BySender\Templates\Get\TemplatesApiResponse;
use \InfobipSDK\Path\Whatsapp\Resource2\Senders\BySender\Templates\ById\{Delete, Get, Patch};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class TemplatesApi extends InfobipSDK
{
    public static function getBySender(
        string $sender,
        ?Connector $connector = null,
    ): TemplatesApiResponse {
        /** @var TemplatesApiResponse $result */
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
            responses: [200 => TemplatesApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            responses: [201 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderAndId(
        Delete $path,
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
            responses: [204 => null, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndId(
        Get $path,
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderAndId(
        Patch $path,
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
