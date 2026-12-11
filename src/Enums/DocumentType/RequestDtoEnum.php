<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\DocumentType;

/**
 * Document type that will be used to check for a match against a mobile phone number.
 * Currently, used and mandatory only in Colombia.
 *
 * Used by:
 * - c4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae.NinCheckRequestDto.DocumentType
 */
enum RequestDtoEnum: string
{
    case CC = 'CC';
    case CE = 'CE';
    case NIT = 'NIT';
}
