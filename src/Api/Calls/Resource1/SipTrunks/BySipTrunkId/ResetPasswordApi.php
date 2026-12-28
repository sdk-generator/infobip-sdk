<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\SipTrunks\BySipTrunkId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, SipTrunkAuthenticatedResetPasswordResponse, SipTrunkRegisteredResetPasswordResponse,
    WhatsappApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class ResetPasswordApi extends InfobipSDK
{
    public static function postBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): SipTrunkAuthenticatedResetPasswordResponse|SipTrunkRegisteredResetPasswordResponse {
        /** @var SipTrunkAuthenticatedResetPasswordResponse|SipTrunkRegisteredResetPasswordResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/reset-password',
            path: new UriParams(['sipTrunkId' => $sipTrunkId]),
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
            responses: [200 => new Discriminator('type', ['AUTHENTICATED' => SipTrunkAuthenticatedResetPasswordResponse::class, 'REGISTERED' => SipTrunkRegisteredResetPasswordResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
