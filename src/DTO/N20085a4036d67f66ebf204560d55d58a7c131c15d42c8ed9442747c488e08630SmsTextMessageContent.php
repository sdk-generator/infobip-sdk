<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsTextMessageContent extends DTO
{
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsLanguage $language;

    #[Length(min: 1)]
    public string $text;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode $transliteration;
}
