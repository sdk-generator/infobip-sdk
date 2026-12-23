<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866VoiceApiModel extends DTO
{
    #[Required, Length(min: 1, max: 36)]
    public string $gender;

    #[Required, Length(min: 1, max: 36)]
    public string $name;
}
