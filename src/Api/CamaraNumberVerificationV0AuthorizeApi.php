<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{AuthorizeNumberVerifyResponse400, AuthorizeNumberVerifyResponse500};
use \InfobipSDK\Headers\AuthorizeNumberVerifyResponse302Headers;
use \InfobipSDK\Query\AuthorizeNumberVerifyQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV0AuthorizeApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AuthorizeNumberVerifyResponse302Headers::fromResponse() HTTP 302
     */
    public static function get(
        AuthorizeNumberVerifyQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): stdClass|null {
        /** @var stdClass|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/camara/number-verification/v0/authorize',
            query: $query,
            auth: [],
            responses: [302 => stdClass::class, 400 => AuthorizeNumberVerifyResponse400::class, 401 => stdClass::class, 500 => AuthorizeNumberVerifyResponse500::class, '2XX' => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
        return $result;
    }
}
