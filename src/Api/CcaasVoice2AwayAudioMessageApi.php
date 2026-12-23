<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, AwayAudioMessageApiModel, StatusResponse2};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CcaasVoice2AwayAudioMessageApi extends InfobipSDK
{
    public static function deleteByWorkingHoursConfigId(
        string $workingHoursConfigId,
        ?Connector $connector = null,
    ): StatusResponse2 {
        /** @var StatusResponse2 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/voice/2/away-audio-message/{workingHoursConfigId}',
            path: new UriParams(['workingHoursConfigId' => $workingHoursConfigId]),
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
            responses: [200 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByWorkingHoursConfigId(
        string $workingHoursConfigId,
        ?Connector $connector = null,
    ): AwayAudioMessageApiModel {
        /** @var AwayAudioMessageApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/away-audio-message/{workingHoursConfigId}',
            path: new UriParams(['workingHoursConfigId' => $workingHoursConfigId]),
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
            responses: [200 => AwayAudioMessageApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
