<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    Aa157138bc28697f89db8325cc3d3ce20c0f3c72c30b6831a5435f3f2d211cfeCallsMarkupLanguageRecordingPage, ApiException,
    N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException,
    N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eMarkupLanguageRecordingApiResponse
};
use \InfobipSDK\Query\{DeleteMarkupRecordingQuery, GetMarkupRecordingsQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Markuplanguage1RecordingsApi extends InfobipSDK
{
    public static function delete(
        DeleteMarkupRecordingQuery $query,
        ?Connector $connector = null,
    ): N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eMarkupLanguageRecordingApiResponse {
        /** @var N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eMarkupLanguageRecordingApiResponse $result */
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
            responses: [200 => N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eMarkupLanguageRecordingApiResponse::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function get(
        ?GetMarkupRecordingsQuery $query = null,
        ?Connector $connector = null,
    ): Aa157138bc28697f89db8325cc3d3ce20c0f3c72c30b6831a5435f3f2d211cfeCallsMarkupLanguageRecordingPage {
        /** @var Aa157138bc28697f89db8325cc3d3ce20c0f3c72c30b6831a5435f3f2d211cfeCallsMarkupLanguageRecordingPage $result */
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
            responses: [200 => Aa157138bc28697f89db8325cc3d3ce20c0f3c72c30b6831a5435f3f2d211cfeCallsMarkupLanguageRecordingPage::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
