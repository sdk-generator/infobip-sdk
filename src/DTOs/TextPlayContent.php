<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PublicPlayContentType, TextPlayContentLanguage};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TextPlayContent extends DTO
{
    public PublicPlayContentType $type;

    #[Required]
    public TextPlayContentLanguage $language;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    #[Required]
    public string $text;
}
