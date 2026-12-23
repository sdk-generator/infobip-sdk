<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplateEditPublicApiRequest,
    F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplatesApiResponse,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplatePublicApiRequest,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplatePublicApiRequest,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplatePublicApiRequest,
    N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException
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
    ): F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplatesApiResponse {
        /** @var F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplatesApiResponse $result */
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
            responses: [200 => F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplatesApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postBySender(
        string $sender,
        F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplatePublicApiRequest|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplatePublicApiRequest|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplatePublicApiRequest $body,
        ?Connector $connector = null,
    ): F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse {
        /** @var F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse $result */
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
            responses: [201 => new Discriminator('category', ['AUTHENTICATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse::class, 'MARKETING' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse::class, 'UTILITY' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse::class]), 400 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            responses: [204 => null, 400 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndId(
        IdSenderPath1041a888 $path,
        ?Connector $connector = null,
    ): F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse {
        /** @var F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse $result */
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse::class, 'MARKETING' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse::class, 'UTILITY' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse::class]), 400 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchBySenderAndId(
        IdSenderPath1041a888 $path,
        F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplateEditPublicApiRequest $body,
        ?Connector $connector = null,
    ): F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse {
        /** @var F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse $result */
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
            responses: [200 => new Discriminator('category', ['AUTHENTICATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateApiResponse::class, 'MARKETING' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultMarketingTemplateApiResponse::class, 'UTILITY' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateApiResponse::class]), 400 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8ea2c7a3b5efbaf9015a5275da389c3449f0ab4f7dfbf8f3f925836e68df04d6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
