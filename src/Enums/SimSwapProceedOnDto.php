<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SimSwapProceedOnDto: string
{
    case ANYERROR = 'ANY_ERROR';
    case NOCOVERAGE = 'NO_COVERAGE';
    case UNKNOWN = 'UNKNOWN';
}
