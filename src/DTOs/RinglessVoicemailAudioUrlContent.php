<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RinglessVoicemailContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailAudioUrlContent extends DTO
{
    #[Required]
    public RinglessVoicemailContentType $type;

    #[Required, Length(min: 1)]
    public string $audioUrl;
}
