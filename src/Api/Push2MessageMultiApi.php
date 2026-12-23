<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestMulti,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushResponse,
    N676955110d1a0dfd70a111f0d54754844fb76cec84585649da79c94c1af5f6bcApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push2MessageMultiApi extends InfobipSDK
{
    public static function post(
        Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestMulti $body,
        ?Connector $connector = null,
    ): Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushResponse {
        /** @var Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/push/2/message/multi',
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushResponse::class, 400 => N676955110d1a0dfd70a111f0d54754844fb76cec84585649da79c94c1af5f6bcApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
