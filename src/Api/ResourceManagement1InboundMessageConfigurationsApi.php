<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\GetInboundConfigurationsResponse200;
use \InfobipSDK\DTOs\{
    ApiException, AppleMbMoConfigurationRequest, EmailDomainMoConfigurationRequest, InstagramDmMoConfigurationRequest,
    KakaoSangdamMoConfigurationRequest, LineOaMoConfigurationRequest, MessengerMoConfigurationRequest,
    MmsMoConfigurationRequest, MoConfigurationResponse, OpenChannelMoConfigurationRequest, RcsMoConfigurationRequest,
    SmsMoConfigurationRequest, TelegramMoConfigurationRequest, TikTokBmMoConfigurationRequest,
    ViberBmMoConfigurationRequest, ViberBotMoConfigurationRequest, WhatsAppMoConfigurationRequest,
    ZaloFollowerMoConfigurationRequest, ZaloZnsMoConfigurationRequest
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
        AppleMbMoConfigurationRequest|EmailDomainMoConfigurationRequest|InstagramDmMoConfigurationRequest|KakaoSangdamMoConfigurationRequest|LineOaMoConfigurationRequest|MessengerMoConfigurationRequest|MmsMoConfigurationRequest|OpenChannelMoConfigurationRequest|RcsMoConfigurationRequest|SmsMoConfigurationRequest|TelegramMoConfigurationRequest|TikTokBmMoConfigurationRequest|ViberBmMoConfigurationRequest|ViberBotMoConfigurationRequest|WhatsAppMoConfigurationRequest|ZaloFollowerMoConfigurationRequest|ZaloZnsMoConfigurationRequest $body,
        ?Connector $connector = null,
    ): MoConfigurationResponse {
        /** @var MoConfigurationResponse $result */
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
            responses: [200 => MoConfigurationResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
