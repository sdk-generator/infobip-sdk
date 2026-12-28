<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ResourceNumberType: string
{
    case SHORTCODE = 'SHORT_CODE';
    case TENDIGITLONGCODE = 'TEN_DIGIT_LONG_CODE';
    case TOLLFREENUMBER = 'TOLL_FREE_NUMBER';
    case VIRTUALLONGNUMBER = 'VIRTUAL_LONG_NUMBER';
}
