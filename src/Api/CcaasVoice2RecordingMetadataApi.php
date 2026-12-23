<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, RecordingMetadataApiModel, StatusResponse2};
use \InfobipSDK\Query\GetConversationsRecordingMetadataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2RecordingMetadataApi extends InfobipSDK
{
    public static function get(
        ?GetConversationsRecordingMetadataQuery $query = null,
        ?Connector $connector = null,
    ): RecordingMetadataApiModel {
        /** @var RecordingMetadataApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/recording/metadata',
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
            responses: [200 => RecordingMetadataApiModel::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
