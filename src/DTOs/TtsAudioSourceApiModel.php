<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class TtsAudioSourceApiModel extends DTO
{
    public bool $isLanguageSelectedManually;

    #[Required, Length(min: 1, max: 36)]
    public string $language;

    #[Required, Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required, Length(min: 0, max: 1400)]
    public string $text;

    #[Required]
    public VoiceApiModel $voice;
}
