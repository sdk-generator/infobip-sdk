<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VoiceApiModel extends DTO
{
    #[Required, Length(min: 1, max: 36)]
    public string $gender;

    #[Required, Length(min: 1, max: 36)]
    public string $name;
}
