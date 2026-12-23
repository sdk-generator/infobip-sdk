<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CopyCodeButtonApiDataOtpType: string
{
    case COPYCODE = 'COPY_CODE';
    case ONETAP = 'ONE_TAP';
}
