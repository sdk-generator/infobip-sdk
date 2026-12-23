<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseCampaign,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \InfobipSDK\Headers\{CreateCampaignResponse201Headers, UpdateCampaignResponse200Headers, XResourceRequestIdHeaders};
use \InfobipSDK\Query\GetCampaignsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1CampaignsApi extends InfobipSDK
{
    public static function get(
        ?GetCampaignsQuery $query = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseCampaign {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseCampaign $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/campaigns',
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
            responses: [200 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageResponseCampaign::class, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateCampaignResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign $body,
        XResourceRequestIdHeaders $headers = new XResourceRequestIdHeaders(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/campaigns',
            headers: $headers,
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
            responses: [201 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/number-registration/1/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [204 => null, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [200 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UpdateCampaignResponse200Headers::fromResponse() HTTP 200
     */
    public static function putByCampaignId(
        string $campaignId,
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/number-registration/1/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [200 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign::class, 'TOLL_FREE_NUMBER' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign::class]), 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
