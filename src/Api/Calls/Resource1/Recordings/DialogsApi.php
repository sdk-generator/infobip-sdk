<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Recordings;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DialogRecordingPage, PublicDialogRecording, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\Recordings\Dialogs\Get;
use \InfobipSDK\Query\Calls\Resource1\Recordings\Dialogs\ByDialogId\{Delete, Get as ByDialogIdGet};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DialogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): DialogRecordingPage {
        /** @var DialogRecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/dialogs',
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
            responses: [200 => DialogRecordingPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByDialogId(
        string $dialogId,
        ?Delete $query = null,
        ?Connector $connector = null,
    ): PublicDialogRecording {
        /** @var PublicDialogRecording $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/recordings/dialogs/{dialogId}',
            path: new UriParams(['dialogId' => $dialogId]),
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
            responses: [200 => PublicDialogRecording::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDialogId(
        string $dialogId,
        ?ByDialogIdGet $query = null,
        ?Connector $connector = null,
    ): PublicDialogRecording {
        /** @var PublicDialogRecording $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/recordings/dialogs/{dialogId}',
            path: new UriParams(['dialogId' => $dialogId]),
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
            responses: [200 => PublicDialogRecording::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
