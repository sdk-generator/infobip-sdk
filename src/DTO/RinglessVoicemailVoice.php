<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RinglessVoicemailVoiceGender;
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailVoice extends DTO
{
    public RinglessVoicemailVoiceGender $gender;

    public string $name;
}
