<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Language3;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ConferenceSayRequest extends DTO
{
    #[Required]
    public Language3 $language;

    #[Format('int32')]
    public int $loopCount;

    public PublicVoicePreferences $preferences;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required]
    public string $text;
}
