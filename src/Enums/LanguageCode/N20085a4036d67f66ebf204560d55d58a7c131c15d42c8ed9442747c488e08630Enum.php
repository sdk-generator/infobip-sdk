<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\LanguageCode;

/**
 * [Language code](https://www.infobip.com/docs/sms/language#national-language-identifier) for the correct character set. `AUTODETECT` lets the platform select the character set based on message content only for supported languages.
 *
 * Used by:
 * - 20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630.LanguageCode
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.LanguageCode
 */
enum N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Enum: string
{
    case AUTODETECT = 'AUTODETECT';
    case ES = 'ES';
    case NONE = 'NONE';
    case PT = 'PT';
    case TR = 'TR';
}
