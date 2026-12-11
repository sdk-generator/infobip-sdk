<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * If specified, proceed to the SMV verify in case:
 * - SIM swap check fails
 * - There is no SIM swap coverage
 * - Result of the SIM swap check was unknown
 *
 * Used by:
 * - c4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae.SimSwapProceedOnDto
 */
enum SimSwapProceedOnDtoEnum: string
{
    case ANYERROR = 'ANY_ERROR';
    case NOCOVERAGE = 'NO_COVERAGE';
    case UNKNOWN = 'UNKNOWN';
}
