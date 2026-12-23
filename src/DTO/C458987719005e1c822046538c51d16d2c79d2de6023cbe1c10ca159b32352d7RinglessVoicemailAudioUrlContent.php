<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailAudioUrlContent extends DTO
{
    #[Required]
    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailContentType $type;

    #[Length(min: 1)]
    public string $audioUrl;
}
