<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, HiyaPhoneNumberCrossBusinessPage};
use \InfobipSDK\Query\JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableSizeStatusQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NumberReputation1NumbersApi extends InfobipSDK
{
    public static function get(
        ?JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableSizeStatusQuery $query = null,
        ?Connector $connector = null,
    ): HiyaPhoneNumberCrossBusinessPage {
        /** @var HiyaPhoneNumberCrossBusinessPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-reputation/1/numbers',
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
            responses: [200 => HiyaPhoneNumberCrossBusinessPage::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => ApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
