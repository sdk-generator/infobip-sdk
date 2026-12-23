<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetInboundConfigurationsResponse200;
use \InfobipSDK\DTO\{
    ApiException, N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleMbMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553EmailDomainMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553InstagramDmMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553KakaoSangdamMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553LineOaMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MessengerMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurationResponse,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmsMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553TelegramMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553TikTokBmMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberBmMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberBotMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553WhatsAppMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ZaloFollowerMoConfigurationRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ZaloZnsMoConfigurationRequest
};
use \InfobipSDK\Query\GetInboundConfigurationsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ResourceManagement1InboundMessageConfigurationsApi extends InfobipSDK
{
    public static function get(
        GetInboundConfigurationsQuery $query,
        ?Connector $connector = null,
    ): GetInboundConfigurationsResponse200 {
        /** @var GetInboundConfigurationsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resource-management/1/inbound-message-configurations',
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
            responses: [200 => GetInboundConfigurationsResponse200::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleMbMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553EmailDomainMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553InstagramDmMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553KakaoSangdamMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553LineOaMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MessengerMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmsMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553TelegramMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553TikTokBmMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberBmMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberBotMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553WhatsAppMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ZaloFollowerMoConfigurationRequest|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ZaloZnsMoConfigurationRequest $body,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurationResponse {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resource-management/1/inbound-message-configurations',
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurationResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConfigurationKey(
        string $configurationKey,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/resource-management/1/inbound-message-configurations/{configurationKey}',
            path: new UriParams(['configurationKey' => $configurationKey]),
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
