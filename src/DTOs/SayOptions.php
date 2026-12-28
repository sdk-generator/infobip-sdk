<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class SayOptions extends DTO
{
    public string $language;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    public VoiceOptions $voice;
}
