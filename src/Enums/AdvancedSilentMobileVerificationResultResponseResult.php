<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AdvancedSilentMobileVerificationResultResponseResult: string
{
    case INVALID = 'INVALID';
    case OTPSMSSENT = 'OTP_SMS_SENT';
    case SIMSWAPCHECKFAILED = 'SIM_SWAP_CHECK_FAILED';
    case SIMSWAPDETECTED = 'SIM_SWAP_DETECTED';
    case UNABLETOVERIFY = 'UNABLE_TO_VERIFY';
    case VALID = 'VALID';
}
