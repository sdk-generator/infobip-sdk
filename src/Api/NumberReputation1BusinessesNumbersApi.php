<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, HiyaPhoneNumberPage, PublicRegisterPhoneNumbersRequest};
use \InfobipSDK\Query\{
    DeletePhoneNumbersQuery,
    JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableSizeStatusQuery
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberReputation1BusinessesNumbersApi extends InfobipSDK
{
    public static function deleteByBusinessId(
        string $businessId,
        ?DeletePhoneNumbersQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/number-reputation/1/businesses/{businessId}/numbers',
            path: new UriParams(['businessId' => $businessId]),
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [202 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => ApiException::class],
            connector: self::connection($connector),
        );
    }

    public static function getByBusinessId(
        string $businessId,
        ?JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableSizeStatusQuery $query = null,
        ?Connector $connector = null,
    ): HiyaPhoneNumberPage {
        /** @var HiyaPhoneNumberPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-reputation/1/businesses/{businessId}/numbers',
            path: new UriParams(['businessId' => $businessId]),
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => HiyaPhoneNumberPage::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => ApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByBusinessId(
        string $businessId,
        PublicRegisterPhoneNumbersRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/number-reputation/1/businesses/{businessId}/numbers',
            path: new UriParams(['businessId' => $businessId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [202 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => ApiException::class],
            connector: self::connection($connector),
        );
    }
}
