<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Gender of the customer.
 *
 * Used by:
 * - c4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae.CamaraKycMatchRequestDto.Gender
 */
enum GenderEnum: string
{
    case FEMALE = 'FEMALE';
    case MALE = 'MALE';
    case OTHER = 'OTHER';
}
