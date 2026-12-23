<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VoiceOptions extends DTO
{
    public string $gender;

    public string $name;
}
