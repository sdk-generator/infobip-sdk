<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PushApiGender;
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailVoice extends DTO
{
    public PushApiGender $gender;

    public string $name;
}
