<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, VoiceChannelSetup, VoiceSetup, WhatsappChannelSetup};
use \InfobipSDK\Query\{DeleteVoiceSetupOnNumberQuery, GetVoiceSetupOnNumberQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers2NumbersVoiceApi extends InfobipSDK
{
    public static function deleteByNumberKey(
        string $numberKey,
        ?DeleteVoiceSetupOnNumberQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/numbers/2/numbers/{numberKey}/voice',
            path: new UriParams(['numberKey' => $numberKey]),
            query: $query,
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByNumberKey(
        string $numberKey,
        ?GetVoiceSetupOnNumberQuery $query = null,
        ?Connector $connector = null,
    ): VoiceSetup {
        /** @var VoiceSetup $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/voice',
            path: new UriParams(['numberKey' => $numberKey]),
            query: $query,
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
            responses: [200 => VoiceSetup::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNumberKey(
        string $numberKey,
        VoiceChannelSetup|WhatsappChannelSetup $body,
        ?Connector $connector = null,
    ): VoiceSetup|null {
        /** @var VoiceSetup|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/numbers/2/numbers/{numberKey}/voice',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => VoiceSetup::class, 201 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function putByNumberKey(
        string $numberKey,
        VoiceChannelSetup|WhatsappChannelSetup $body,
        ?Connector $connector = null,
    ): VoiceSetup {
        /** @var VoiceSetup $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/numbers/2/numbers/{numberKey}/voice',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => VoiceSetup::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
