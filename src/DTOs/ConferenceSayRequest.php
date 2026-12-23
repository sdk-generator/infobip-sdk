<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ConferenceSayRequestLanguage;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ConferenceSayRequest extends DTO
{
    #[Required]
    public ConferenceSayRequestLanguage $language;

    #[Format('int32')]
    public int $loopCount;

    public PublicVoicePreferences $preferences;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required]
    public string $text;
}
