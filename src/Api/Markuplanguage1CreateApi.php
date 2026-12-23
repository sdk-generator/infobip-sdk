<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupRequest,
    Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Markuplanguage1CreateApi extends InfobipSDK
{
    public static function post(
        Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupRequest $body,
        ?Connector $connector = null,
    ): Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupResponse {
        /** @var Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/markuplanguage/1/create',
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
            responses: [201 => Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
