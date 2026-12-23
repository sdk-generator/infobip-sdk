<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OtpType: string
{
    case COPYCODE = 'COPY_CODE';
    case ONETAP = 'ONE_TAP';
}
