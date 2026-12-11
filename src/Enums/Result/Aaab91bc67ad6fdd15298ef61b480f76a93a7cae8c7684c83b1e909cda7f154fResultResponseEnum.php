<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Result;

/**
 * Advanced silent mobile verification request result.
 *
 * Used by:
 * - aaab91bc67ad6fdd15298ef61b480f76a93a7cae8c7684c83b1e909cda7f154f.ResultResponse.Result
 */
enum Aaab91bc67ad6fdd15298ef61b480f76a93a7cae8c7684c83b1e909cda7f154fResultResponseEnum: string
{
    case INVALID = 'INVALID';
    case OTPSMSSENT = 'OTP_SMS_SENT';
    case SIMSWAPCHECKFAILED = 'SIM_SWAP_CHECK_FAILED';
    case SIMSWAPDETECTED = 'SIM_SWAP_DETECTED';
    case UNABLETOVERIFY = 'UNABLE_TO_VERIFY';
    case VALID = 'VALID';
}
