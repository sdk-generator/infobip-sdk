<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The transliteration of your sent message from one script to another. [Transliteration](https://www.infobip.com/docs/sms/language#sms-transliteration) is used to replace characters which are not recognized as part of your defaulted alphabet. `ALL` means that the transliteration process will recognize all supported languages.
 *
 * Used by:
 * - 20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630.TransliterationCode
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.TransliterationCode
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.TransliterationCode
 */
enum TransliterationCodeEnum: string
{
    case ALL = 'ALL';
    case BALTIC = 'BALTIC';
    case BULGARIANCYRILLIC = 'BULGARIAN_CYRILLIC';
    case CENTRALEUROPEAN = 'CENTRAL_EUROPEAN';
    case COLOMBIAN = 'COLOMBIAN';
    case CYRILLIC = 'CYRILLIC';
    case GREEK = 'GREEK';
    case NONE = 'NONE';
    case NONUNICODE = 'NON_UNICODE';
    case PORTUGUESE = 'PORTUGUESE';
    case SERBIANCYRILLIC = 'SERBIAN_CYRILLIC';
    case TURKISH = 'TURKISH';
}
