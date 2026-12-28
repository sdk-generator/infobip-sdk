<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TransliterationCode;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsTextMessageContent extends DTO
{
    public SmsLanguage $language;

    #[Required, Length(min: 1)]
    public string $text;

    public TransliterationCode $transliteration;
}
