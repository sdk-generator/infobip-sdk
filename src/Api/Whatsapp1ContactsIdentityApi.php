<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityConfirmation,
    Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityInfo, ApiException
};
use \InfobipSDK\Path\SenderUserIdentifierPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1ContactsIdentityApi extends InfobipSDK
{
    public static function deleteBySenderAndUserIdentifier(
        SenderUserIdentifierPath $path,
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
        SenderUserIdentifierPath $path,
        ?Connector $connector = null,
    ): Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityInfo {
        /** @var Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityInfo $result */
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
            responses: [200 => Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityInfo::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderAndUserIdentifier(
        SenderUserIdentifierPath $path,
        Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityConfirmation $body,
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
