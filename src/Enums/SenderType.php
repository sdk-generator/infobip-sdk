<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SenderType: string
{
    case ALPHANUMERIC = 'ALPHANUMERIC';
    case SHORTCODE = 'SHORT_CODE';
    case TOLLFREENUMBER = 'TOLL_FREE_NUMBER';
    case VIRTUALLONGNUMBER = 'VIRTUAL_LONG_NUMBER';
}
