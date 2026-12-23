<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CallsMarkupLanguageRecordingPage, MarkupLanguageRecordingApiResponse};
use \InfobipSDK\Query\{DeleteMarkupRecordingQuery, GetMarkupRecordingsQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Markuplanguage1RecordingsApi extends InfobipSDK
{
    public static function delete(
        DeleteMarkupRecordingQuery $query,
        ?Connector $connector = null,
    ): MarkupLanguageRecordingApiResponse {
        /** @var MarkupLanguageRecordingApiResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/markuplanguage/1/recordings',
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
            responses: [200 => MarkupLanguageRecordingApiResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?GetMarkupRecordingsQuery $query = null,
        ?Connector $connector = null,
    ): CallsMarkupLanguageRecordingPage {
        /** @var CallsMarkupLanguageRecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/markuplanguage/1/recordings',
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
            responses: [200 => CallsMarkupLanguageRecordingPage::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
