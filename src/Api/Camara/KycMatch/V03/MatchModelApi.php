<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Camara\KycMatch\V03;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{CamaraKycMatchRequestDto, CamaraKycMatchResponseDto, PlatformErrorResponse};
use \InfobipSDK\DTOs\Camara\KycMatch\V03\MatchModel\Post\{Response400, Response404, Response422, Response500};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MatchModelApi extends InfobipSDK
{
    public static function post(
        CamaraKycMatchRequestDto $body,
        ?Connector $connector = null,
    ): CamaraKycMatchResponseDto {
        /** @var CamaraKycMatchResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/kyc-match/v0.3/match',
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
            responses: [200 => CamaraKycMatchResponseDto::class, 400 => Response400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
