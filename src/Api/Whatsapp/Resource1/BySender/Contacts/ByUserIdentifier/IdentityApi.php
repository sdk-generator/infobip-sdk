<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, IdentityConfirmation, IdentityInfo};
use \InfobipSDK\Path\Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier\Identity;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdentityApi extends InfobipSDK
{
    public static function deleteBySenderAndUserIdentifier(
        Identity $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/whatsapp/1/{sender}/contacts/{userIdentifier}/identity',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndUserIdentifier(
        Identity $path,
        ?Connector $connector = null,
    ): IdentityInfo {
        /** @var IdentityInfo $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/{sender}/contacts/{userIdentifier}/identity',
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
            responses: [200 => IdentityInfo::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderAndUserIdentifier(
        Identity $path,
        IdentityConfirmation $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/whatsapp/1/{sender}/contacts/{userIdentifier}/identity',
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
            responses: [204 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 409 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
