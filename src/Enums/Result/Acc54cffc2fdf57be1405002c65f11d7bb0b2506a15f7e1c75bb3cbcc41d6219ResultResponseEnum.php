<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Result;

/**
 * Silent mobile verification request result.
 *
 * Used by:
 * - acc54cffc2fdf57be1405002c65f11d7bb0b2506a15f7e1c75bb3cbcc41d6219.ResultResponse.Result
 */
enum Acc54cffc2fdf57be1405002c65f11d7bb0b2506a15f7e1c75bb3cbcc41d6219ResultResponseEnum: string
{
    case ERROR = 'ERROR';
    case INVALID = 'INVALID';
    case VALID = 'VALID';
}
