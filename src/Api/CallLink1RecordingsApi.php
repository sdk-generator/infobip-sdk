<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707RecordingPage,
    E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException,
    N73e6f414ccb2e1e41274c061b50cf5765f69b642a3e0cca54b0248eb3baf086dRecordingResponse
};
use \InfobipSDK\Query\{GetCallLinkRecordingsQuery, LocationQuery1fbb72af};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallLink1RecordingsApi extends InfobipSDK
{
    public static function get(
        ?GetCallLinkRecordingsQuery $query = null,
        ?Connector $connector = null,
    ): D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707RecordingPage {
        /** @var D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707RecordingPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/call-link/1/recordings',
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
            responses: [200 => D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707RecordingPage::class, 400 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?LocationQuery1fbb72af $query = null,
        ?Connector $connector = null,
    ): N73e6f414ccb2e1e41274c061b50cf5765f69b642a3e0cca54b0248eb3baf086dRecordingResponse {
        /** @var N73e6f414ccb2e1e41274c061b50cf5765f69b642a3e0cca54b0248eb3baf086dRecordingResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/call-link/1/recordings/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N73e6f414ccb2e1e41274c061b50cf5765f69b642a3e0cca54b0248eb3baf086dRecordingResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
