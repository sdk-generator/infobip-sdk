<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class CaptureSayInstruction extends DTO
{
    public string $language;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required, Length(min: 1)]
    public string $text;

    public VoicePreferences $voicePreferences;
}
