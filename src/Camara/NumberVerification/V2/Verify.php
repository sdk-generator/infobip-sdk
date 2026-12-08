<?php

declare(strict_types=1);

namespace InfobipSDK\Camara\NumberVerification\V2;

final class Verify extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** POST /camara/number-verification/v2/verify [operationId: verify-number-v2] */
    /**
     * Number Verification
     *
     * Use this method to verify possession of the end-user's mobile phone number with the phone SIM card.
     */
    public static function post(\InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae\NumberVerifyV2RequestDto $body, ?\InfobipSDK\Headers\Camara\NumberVerification\V2\Verify\Post $headers = null): \InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae\NumberVerifyResponseDto
    {
        return self::client()->resource(\InfobipSDK\Resources\Camara\NumberVerification\V2\Verify::class)->post($body, $headers);
    }
}
