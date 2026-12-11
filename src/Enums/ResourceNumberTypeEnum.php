<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of numbers.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.ResourceNumberType
 */
enum ResourceNumberTypeEnum: string
{
    case SHORTCODE = 'SHORT_CODE';
    case TENDIGITLONGCODE = 'TEN_DIGIT_LONG_CODE';
    case TOLLFREENUMBER = 'TOLL_FREE_NUMBER';
    case VIRTUALLONGNUMBER = 'VIRTUAL_LONG_NUMBER';
}
