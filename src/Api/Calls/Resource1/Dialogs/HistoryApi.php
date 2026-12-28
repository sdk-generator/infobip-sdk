<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Dialogs;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DialogLogPage, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\Dialogs\History\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HistoryApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): DialogLogPage {
        /** @var DialogLogPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/dialogs/history',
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
            responses: [200 => DialogLogPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
