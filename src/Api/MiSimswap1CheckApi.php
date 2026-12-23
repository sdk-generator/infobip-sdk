<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSimSwapCheckRequestDto, CheckSimSwapResponse200,
    CheckSimSwapResponse400, CheckSimSwapResponse422, CheckSimSwapResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiSimswap1CheckApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSimSwapCheckRequestDto $body,
        ?Connector $connector = null,
    ): CheckSimSwapResponse200 {
        /** @var CheckSimSwapResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/simswap/1/check',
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
            responses: [200 => CheckSimSwapResponse200::class, 400 => CheckSimSwapResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => CheckSimSwapResponse422::class, 500 => CheckSimSwapResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
