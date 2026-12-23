<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ExternalTenDlcCampaign, PageResponseCampaign, TenDlcCampaign, TollFreeCampaign};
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
    ): PageResponseCampaign {
        /** @var PageResponseCampaign $result */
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
            responses: [200 => PageResponseCampaign::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateCampaignResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $body,
        XResourceRequestIdHeaders $headers = new XResourceRequestIdHeaders(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign {
        /** @var ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $result */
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
            responses: [201 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => ExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => TenDlcCampaign::class, 'TOLL_FREE_NUMBER' => TollFreeCampaign::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
            responses: [204 => null, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign {
        /** @var ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $result */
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
            responses: [200 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => ExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => TenDlcCampaign::class, 'TOLL_FREE_NUMBER' => TollFreeCampaign::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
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
        ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign {
        /** @var ExternalTenDlcCampaign|TenDlcCampaign|TollFreeCampaign $result */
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
            responses: [200 => new Discriminator('type', ['EXTERNAL_TEN_DIGIT_LONG_CODE' => ExternalTenDlcCampaign::class, 'TEN_DIGIT_LONG_CODE' => TenDlcCampaign::class, 'TOLL_FREE_NUMBER' => TollFreeCampaign::class]), 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
