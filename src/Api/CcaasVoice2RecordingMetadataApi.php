<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866RecordingMetadataApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse
};
use \InfobipSDK\Query\GetConversationsRecordingMetadataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2RecordingMetadataApi extends InfobipSDK
{
    public static function get(
        ?GetConversationsRecordingMetadataQuery $query = null,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866RecordingMetadataApiModel {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866RecordingMetadataApiModel $result */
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
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866RecordingMetadataApiModel::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
