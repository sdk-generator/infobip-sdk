<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Language3, PublicPlayContentType};
use \SDKRuntime\Models\DTO;

final class TextPlayContent extends DTO
{
    public PublicPlayContentType $type;

    public Language3 $language;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    public string $text;
}
