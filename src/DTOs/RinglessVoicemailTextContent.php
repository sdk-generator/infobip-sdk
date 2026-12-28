<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RinglessVoicemailContentType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailTextContent extends DTO
{
    #[Required]
    public RinglessVoicemailContentType $type;

    public string $language;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required, Length(min: 1, max: 1400)]
    public string $text;

    public RinglessVoicemailVoice $voice;
}
