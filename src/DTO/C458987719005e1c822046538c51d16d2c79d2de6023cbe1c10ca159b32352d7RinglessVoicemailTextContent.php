<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailContentType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailTextContent extends DTO
{
    #[Required]
    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailContentType $type;

    public string $language;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Length(min: 1, max: 1400)]
    public string $text;

    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailVoice $voice;
}
