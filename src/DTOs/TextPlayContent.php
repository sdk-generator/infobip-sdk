<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PublicPlayContentType, TextPlayContentLanguage};
use \SDKRuntime\Models\DTO;

final class TextPlayContent extends DTO
{
    public PublicPlayContentType $type;

    public TextPlayContentLanguage $language;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    public string $text;
}
