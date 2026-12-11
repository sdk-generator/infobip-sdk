<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of OTP button.
 *
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.AuthenticationButtonApiData.OtpType
 */
enum OtpTypeEnum: string
{
    case COPYCODE = 'COPY_CODE';
    case ONETAP = 'ONE_TAP';
}
