<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TransliterationCode;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TextContent extends DTO
{
    public SmsLanguage $language;

    #[Length(min: 1)]
    public string $text;

    public TransliterationCode $transliteration;
}
