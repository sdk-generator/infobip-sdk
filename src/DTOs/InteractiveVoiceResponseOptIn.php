<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class InteractiveVoiceResponseOptIn extends DTO
{
    #[Length(min: 20, max: 1024)]
    public string $callToAction;
}
